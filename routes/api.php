<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TourismApiController;

Route::prefix('v1')->group(function () {
    // Public Endpoints
    Route::get('/destinations', [TourismApiController::class, 'destinations']);
    Route::get('/destinations/{slug}', [TourismApiController::class, 'destinationDetail']);

    // Authenticated Endpoints (Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/tickets/validate', [TourismApiController::class, 'validateTicket']);
    });
});
