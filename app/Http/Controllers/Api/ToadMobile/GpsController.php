<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;
use App\Models\GpsTrack;
use Illuminate\Http\Request;

class GpsController extends Controller
{
    /**
     * Ingest a GPS track point for the currently authenticated driver.
     *
     * Functionality:
     * - Uses the authenticated driver from the Sanctum token.
     * - Accepts either:
     *      1) a flat JSON payload
     *      2) a wrapped payload under "payload"
     * - Validates coordinates and optional telemetry values.
     * - Stores both normalized columns and the original raw payload.
     *
     * Accepted request formats:
     *
     * Flat:
     * {
     *   "fix_at": "2026-02-08T00:57:50Z",
     *   "lat": 40.1772,
     *   "lon": 44.5035,
     *   "speed": 15,
     *   "direction": 110,
     *   "battery": 66.9,
     *   "elevation": 979.1
     * }
     *
     * Wrapped:
     * {
     *   "payload": {
     *     "fix_at": "2026-02-08T00:57:50Z",
     *     "lat": 40.1772,
     *     "lon": 44.5035
     *   }
     * }
     *
     * Notes:
     * - lat and lon are required.
     * - raw JSON is persisted in the "raw" column for troubleshooting,
     *   auditing, or future expansion.
     */
    public function ingest(Request $request)
    {
        $driver = $request->user();

        // Support both payload structures:
        // 1) request body itself
        // 2) request body nested under "payload"
        $payload = $request->input('payload', $request->all());

        $data = validator($payload, [
            'fix_at'     => 'nullable|date',
            'lat'        => 'required|numeric',
            'lon'        => 'required|numeric',
            'speed'      => 'nullable|numeric',
            'direction'  => 'nullable|numeric',
            'battery'    => 'nullable|numeric',
            'elevation'  => 'nullable|numeric',
        ])->validate();

        $track = GpsTrack::create([
            'fake_driver_id' => $driver->id,
            'fix_at' => isset($data['fix_at']) ? now()->parse($data['fix_at']) : null,
            'lat' => $data['lat'],
            'lon' => $data['lon'],
            'speed' => $data['speed'] ?? null,
            'direction' => $data['direction'] ?? null,
            'battery' => $data['battery'] ?? null,
            'elevation' => $data['elevation'] ?? null,
            'raw' => $payload,
        ]);

        return response()->json(['ok' => true, 'id' => $track->id], 201);
    }
}
