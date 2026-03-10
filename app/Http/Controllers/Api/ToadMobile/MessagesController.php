<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;
use App\Models\MobileMessage;
use App\Models\MobileMessageAcknowledgement;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    /**
     * List messages visible to the authenticated driver.
     *
     * Functionality:
     * - Returns active messages only.
     * - Honors scheduling windows:
     *      starts_at must be null or <= now
     *      expires_at must be null or >= now
     * - Includes:
     *      1) broadcast messages
     *      2) targeted messages assigned to the current driver
     * - Limits the result set to the latest 100 messages.
     * - Also computes whether each message has been acknowledged
     *   by the current driver.
     *
     * Response example:
     * {
     *   "messages": [
     *     {
     *       "id": 1,
     *       "title": "Safety Reminder",
     *       "body": "Wear PPE at all times while on site.",
     *       "severity": "warning",
     *       "broadcast": true,
     *       "starts_at": null,
     *       "expires_at": null,
     *       "created_at": "2026-02-05T23:25:07+00:00",
     *       "acknowledged": true
     *     }
     *   ]
     * }
     */
    public function index(Request $request)
    {
        $driver = $request->user();
        $now = now();

        $messages = MobileMessage::query()
            ->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })
            ->where(function ($q) use ($driver) {
                $q->where('broadcast', true)
                    ->orWhereHas('recipients', fn ($r) => $r->where('fake_driver_id', $driver->id));
            })
            ->latest()
            ->limit(100)
            ->get();

        // Build a quick lookup list of message IDs already acknowledged by this driver.
        $ackedIds = MobileMessageAcknowledgement::where('fake_driver_id', $driver->id)
            ->whereIn('mobile_message_id', $messages->pluck('id'))
            ->pluck('mobile_message_id')
            ->all();

        return response()->json([
            'messages' => $messages->map(fn ($m) => [
                'id' => $m->id,
                'title' => $m->title,
                'body' => $m->body,
                'severity' => $m->severity,
                'broadcast' => $m->broadcast,
                'starts_at' => optional($m->starts_at)->toIso8601String(),
                'expires_at' => optional($m->expires_at)->toIso8601String(),
                'created_at' => $m->created_at->toIso8601String(),
                'acknowledged' => in_array($m->id, $ackedIds, true),
            ]),
        ]);
    }

    /**
     * Acknowledge a message as the authenticated driver.
     *
     * Functionality:
     * - Validates optional acknowledgement metadata.
     * - Confirms the message is visible to this driver:
     *      - either broadcast
     *      - or specifically assigned to them
     * - Stores or updates a single acknowledgement row per
     *   (mobile_message_id, fake_driver_id)
     * - Returns a compact acknowledgement payload
     *
     * Important:
     * - updateOrCreate ensures idempotent behavior.
     * - Re-acknowledging the same message updates the same row.
     * - Optional telemetry can be captured at acknowledgement time.
     */
    public function acknowledge(Request $request, int $messageId)
    {
        $driver = $request->user();

        $data = $request->validate([
            'ack_at'     => 'nullable|date',
            'lat'        => 'nullable|numeric',
            'lon'        => 'nullable|numeric',
            'speed'      => 'nullable|numeric',
            'direction'  => 'nullable|numeric',
            'battery'    => 'nullable|numeric',
            'elevation'  => 'nullable|numeric',
            'meta'       => 'nullable|array',
        ]);

        $msg = MobileMessage::whereKey($messageId)
            ->where('is_active', true)
            ->where(function ($q) use ($driver) {
                $q->where('broadcast', true)
                    ->orWhereHas('recipients', fn ($r) => $r->where('fake_driver_id', $driver->id));
            })
            ->first();

        if (!$msg) {
            return response()->json(['message' => 'Message not found'], 404);
        }

        $ack = MobileMessageAcknowledgement::updateOrCreate(
            [
                'mobile_message_id' => $msg->id,
                'fake_driver_id' => $driver->id,
            ],
            [
                'ack_at' => isset($data['ack_at']) ? now()->parse($data['ack_at']) : now(),
                'lat' => $data['lat'] ?? null,
                'lon' => $data['lon'] ?? null,
                'speed' => $data['speed'] ?? null,
                'direction' => $data['direction'] ?? null,
                'battery' => $data['battery'] ?? null,
                'elevation' => $data['elevation'] ?? null,
                'meta' => $data['meta'] ?? null,
            ]
        );

        return response()->json([
            'ok' => true,
            'ack' => [
                'id' => $ack->id,
                'message_id' => $msg->id,
                'driver_id' => $driver->id,
                'ack_at' => optional($ack->ack_at)->toIso8601String(),
            ],
        ]);
    }
}
