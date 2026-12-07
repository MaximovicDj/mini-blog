<?php

use App\Http\Controllers\AuthenticatedUserController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

Route::get('/user', AuthenticatedUserController::class)->middleware('auth:sanctum')->name('user.show');

Route::middleware(['auth:sanctum', 'verified'])->prefix('backoffice')->group(function (): void {
    Route::get('/user', AuthenticatedUserController::class)->name('backoffice.user.show');
});
