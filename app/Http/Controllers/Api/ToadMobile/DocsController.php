<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;

class DocsController extends Controller
{
    public function index()
    {
        return response()->json([
            'base_url' => url('/api'),
            'auth' => [
                'type' => 'Bearer token (Sanctum)',
                'header' => 'Authorization: Bearer <token>',
            ],
            'endpoints' => [
                [
                    'method' => 'POST',
                    'path' => '/toadmobile/login',
                    'body' => ['phone' => '+15550000001', 'pin' => '1234'],
                    'response' => ['token' => '<token>', 'driver' => ['id' => 1, 'name' => '...', 'phone' => '...']],
                ],
                [
                    'method' => 'GET',
                    'path' => '/toadmobile/messages',
                    'auth' => true,
                ],
                [
                    'method' => 'POST',
                    'path' => '/toadmobile/messages/{messageId}/ack',
                    'auth' => true,
                    'body' => [
                        'ack_at' => '2026-02-05T10:10:10Z',
                        'lat' => 40.1772,
                        'lon' => 44.5035,
                        'speed' => 12.4,
                        'direction' => 90,
                        'battery' => 67.2,
                        'elevation' => 980.5,
                        'meta' => ['device' => 'android', 'app_ver' => '1.0.0'],
                    ],
                ],
                [
                    'method' => 'POST',
                    'path' => '/toadmobile/gps',
                    'auth' => true,
                    'body' => [
                        'payload' => [
                            'fix_at' => '2026-02-05T10:15:00Z',
                            'lat' => 40.1772,
                            'lon' => 44.5035,
                            'speed' => 15,
                            'direction' => 110,
                            'battery' => 66.9,
                            'elevation' => 979.1,
                        ],
                    ],
                ],
            ],
        ]);
    }
}
