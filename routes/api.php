<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Auth (using sanctum)
    Route::post('/auth/token', [\App\Http\Controllers\Api\V1\AuthController::class, 'store']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('chatbots', \App\Http\Controllers\Api\V1\ChatbotController::class);
    });

    // Public Chat Widget Endpoint (requires api_key parameter/header)
    Route::post('/chat', [\App\Http\Controllers\Api\V1\ChatController::class, 'handle']);
});
