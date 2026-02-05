<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;
use App\Models\GpsTrack;
use Illuminate\Http\Request;

class GpsController extends Controller
{
    public function ingest(Request $request)
    {
        $driver = $request->user();

        // Accept either { ... } or { "payload": { ... } }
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
