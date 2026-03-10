<?php

namespace App\Http\Controllers\Api\ToadMobile;

use App\Http\Controllers\Controller;
use App\Models\FakeDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Driver login endpoint.
     *
     * Functionality:
     * - Validates phone and 4-digit PIN input.
     * - Looks up an active fake driver by phone number.
     * - Verifies the submitted PIN against the stored hashed PIN.
     * - Updates last_login_at after successful authentication.
     * - Creates a Laravel Sanctum personal access token for API use.
     * - Returns the token plus a minimal driver payload.
     *
     * Expected request:
     * {
     *   "phone": "+15550000001",
     *   "pin": "1234"
     * }
     *
     * Successful response:
     * {
     *   "token": "...",
     *   "driver": {
     *     "id": 1,
     *     "name": "Test Driver 1",
     *     "phone": "+15550000001"
     *   }
     * }
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'pin'   => 'required|string|size:4',
        ]);

        // Only active drivers are allowed to log in.
        $driver = FakeDriver::where('phone', $data['phone'])
            ->where('is_active', true)
            ->first();

        // Reject if driver was not found or PIN does not match hashed value.
        if (!$driver || !Hash::check($data['pin'], $driver->pin_hash)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Keep audit information about the most recent successful login.
        $driver->forceFill(['last_login_at' => now()])->save();

        // Generate a Sanctum token. This inserts a row into personal_access_tokens.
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

    /**
     * Return the currently authenticated driver.
     *
     * Functionality:
     * - Uses the current bearer token to resolve the authenticated driver.
     * - Returns basic driver identity fields.
     *
     * This endpoint depends on auth:sanctum middleware being applied in routes.
     */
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

    /**
     * Log out the current session/token.
     *
     * Functionality:
     * - Deletes only the current access token.
     * - Other tokens for the same driver remain valid.
     *
     * This is token-level logout, not full account-wide logout.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }
}
