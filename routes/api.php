<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ToadMobile\AuthController;
use App\Http\Controllers\Api\ToadMobile\MessagesController;
use App\Http\Controllers\Api\ToadMobile\GpsController;
use App\Http\Controllers\Api\ToadMobile\DocsController;

/*
|--------------------------------------------------------------------------
| ToadMobile API Routes
|--------------------------------------------------------------------------
|
| This route file section defines all HTTP endpoints for the ToadMobile API.
|
| Main functional areas:
| - public documentation page
| - driver authentication
| - authenticated driver profile access
| - logout
| - message listing and acknowledgement
| - GPS ingestion
|
| URL base:
| /api/toadmobile/...
|
| Example full endpoints:
| - GET  /api/toadmobile/docs
| - POST /api/toadmobile/login
| - GET  /api/toadmobile/me
| - POST /api/toadmobile/logout
| - GET  /api/toadmobile/messages
| - POST /api/toadmobile/messages/{messageId}/ack
| - POST /api/toadmobile/gps
|
| Notes:
| - Only /docs and /login are public.
| - All other routes require a valid Sanctum bearer token.
| - Authentication is based on the FakeDriver model, not the default User model.
|
*/

Route::prefix('toadmobile')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Public Routes
    |--------------------------------------------------------------------------
    */

    /**
     * Static API documentation page.
     *
     * Method: GET
     * URL: /api/toadmobile/docs
     *
     * Function:
     * - Serves the HTML documentation file from public/docs/index.html
     * - Useful for testing, integration reference, or exposing simple docs
     *   in browser form
     */
    Route::get('/docs', [DocsController::class, 'index']);

    /**
     * Driver login endpoint.
     *
     * Method: POST
     * URL: /api/toadmobile/login
     *
     * Expected input:
     * {
     *   "phone": "+15550000001",
     *   "pin": "1234"
     * }
     *
     * Function:
     * - validates submitted phone and PIN
     * - finds active fake driver by phone
     * - verifies PIN against hashed value
     * - updates last_login_at
     * - creates Sanctum token
     * - returns bearer token + driver info
     *
     * Public route:
     * - no authentication required
     */
    Route::post('/login', [AuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | Protected Routes
    |--------------------------------------------------------------------------
    |
    | These endpoints require:
    | Authorization: Bearer <sanctum_token>
    |
    | The auth:sanctum middleware resolves the authenticated FakeDriver
    | from the personal_access_tokens table.
    |
    */
    Route::middleware('auth:sanctum')->group(function () {
        /**
         * Get currently authenticated driver.
         *
         * Method: GET
         * URL: /api/toadmobile/me
         *
         * Function:
         * - returns the identity of the current authenticated driver
         * - useful for session validation on app startup
         * - confirms token is valid and still active
         */
        Route::get('/me', [AuthController::class, 'me']);

        /**
         * Logout current authenticated session.
         *
         * Method: POST
         * URL: /api/toadmobile/logout
         *
         * Function:
         * - deletes only the current Sanctum token
         * - logs out the current device/session
         * - does not automatically revoke other tokens of the same driver
         */
        Route::post('/logout', [AuthController::class, 'logout']);

        /**
         * Get messages visible to current driver.
         *
         * Method: GET
         * URL: /api/toadmobile/messages
         *
         * Function:
         * - returns active broadcast messages
         * - returns active targeted messages assigned to current driver
         * - filters by starts_at / expires_at rules
         * - marks whether each message has already been acknowledged
         */
        Route::get('/messages', [MessagesController::class, 'index']);

        /**
         * Acknowledge a specific message.
         *
         * Method: POST
         * URL: /api/toadmobile/messages/{messageId}/ack
         *
         * Route parameter:
         * - {messageId} = ID of message to acknowledge
         *
         * Function:
         * - verifies the current driver is allowed to see that message
         * - inserts or updates acknowledgement record
         * - optionally stores telemetry metadata such as location, speed,
         *   battery, direction, elevation, and meta payload
         *
         * Example:
         * POST /api/toadmobile/messages/2/ack
         */
        Route::post('/messages/{messageId}/ack', [MessagesController::class, 'acknowledge']);

        /**
         * Submit GPS telemetry for current driver.
         *
         * Method: POST
         * URL: /api/toadmobile/gps
         *
         * Function:
         * - accepts GPS and telemetry data from authenticated driver
         * - supports either flat JSON body or nested "payload" structure
         * - stores normalized telemetry fields in gps_tracks
         * - stores original request payload in raw JSON column
         *
         * Typical payload:
         * {
         *   "fix_at": "2026-02-08T00:57:50Z",
         *   "lat": 40.1772,
         *   "lon": 44.5035,
         *   "speed": 15,
         *   "direction": 110,
         *   "battery": 66.9,
         *   "elevation": 979.1
         * }
         */
        Route::post('/gps', [GpsController::class, 'ingest']);
    });
});
