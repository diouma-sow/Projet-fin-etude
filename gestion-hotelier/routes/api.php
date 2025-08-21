<?php
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ChambreController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\AuthController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('clients', ClientController::class);
    Route::apiResource('chambres', ChambreController::class);
    Route::apiResource('reservations', ReservationController::class);
    Route::apiResource('paiements', PaiementController::class);
});
