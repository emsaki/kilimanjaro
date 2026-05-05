<?php

use App\Http\Controllers\Api\DataTableController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'subscription'])->group(function () {
    Route::get('/datatables/events', [DataTableController::class, 'events']);
    Route::get('/datatables/bookings', [DataTableController::class, 'bookings']);
    Route::get('/datatables/subscriptions', [DataTableController::class, 'subscriptions']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/datatables/companies', [DataTableController::class, 'companies']);
    Route::get('/datatables/plans', [DataTableController::class, 'plans']);
});
