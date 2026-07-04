<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfficeHourController;
use App\Http\Controllers\OfficeHourEventController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('office-hours', OfficeHourController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/office-hours/{office_hour}/events', [OfficeHourEventController::class, 'index'])->name('office-hours.events.index');
    Route::post('/office-hours/{office_hour}/events', [OfficeHourEventController::class, 'store'])->name('office-hours.events.store');
    Route::put('/events/{event}', [OfficeHourEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [OfficeHourEventController::class, 'destroy'])->name('events.destroy');
    Route::post('/office-hours/{office_hour}/events/reorder', [OfficeHourEventController::class, 'reorder'])->name('office-hours.events.reorder');
});

require __DIR__.'/auth.php';
