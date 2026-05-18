<?php

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentEventController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ShipmentController::class, 'dashboard'])->name('dashboard');

    Route::resource('shipments', ShipmentController::class);

    Route::patch('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
        ->name('shipments.updateStatus');

    Route::post('/shipments/{shipment}/events', [ShipmentEventController::class, 'store'])
        ->name('shipments.events.store');
    Route::delete('/shipments/{shipment}/events/{event}', [ShipmentEventController::class, 'destroy'])
        ->name('shipments.events.destroy');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

Route::get('/track', [TrackingController::class, 'index'])->name('track.index');
Route::get('/track/{tracking_number}', [TrackingController::class, 'show'])->name('track.show');

require __DIR__.'/auth.php';
