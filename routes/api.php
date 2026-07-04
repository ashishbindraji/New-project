<?php

use App\Http\Controllers\OfficeHourController;
use App\Http\Controllers\OfficeHourEventController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::apiResource('office-hours', OfficeHourController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/office-hours/{office_hour}/events', [OfficeHourEventController::class, 'index'])->name('office-hours.events.index');
    Route::post('/office-hours/{office_hour}/events', [OfficeHourEventController::class, 'store'])->name('office-hours.events.store');
    Route::put('/events/{event}', [OfficeHourEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [OfficeHourEventController::class, 'destroy'])->name('events.destroy');
});
