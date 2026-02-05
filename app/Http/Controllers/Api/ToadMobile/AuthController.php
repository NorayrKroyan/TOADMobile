<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;
use App\Models\FakeDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'pin'   => 'required|string|size:4',
        ]);

        $driver = FakeDriver::where('phone', $data['phone'])
            ->where('is_active', true)
            ->first();

        if (!$driver || !Hash::check($data['pin'], $driver->pin_hash)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $driver->forceFill(['last_login_at' => now()])->save();

        $token = $driver->createToken('toadmobile')->plainTextToken;

        return response()->json([
            'token' => $token,
            'driver' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'phone' => $driver->phone,
            ],
        ]);
    }

    public function me(Request $request)
    {
        $driver = $request->user();
        return response()->json([
            'driver' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'phone' => $driver->phone,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['ok' => true]);
    }
}
