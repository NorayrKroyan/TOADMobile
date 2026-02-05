<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ToadMobile\AuthController;
use App\Http\Controllers\Api\ToadMobile\MessagesController;
use App\Http\Controllers\Api\ToadMobile\GpsController;
use App\Http\Controllers\Api\ToadMobile\DocsController;


Route::prefix('toadmobile')->group(function () {
    Route::get('/docs', [DocsController::class, 'index']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/messages', [MessagesController::class, 'index']);
        Route::post('/messages/{messageId}/ack', [MessagesController::class, 'acknowledge']);

        Route::post('/gps', [GpsController::class, 'ingest']);
    });
});
