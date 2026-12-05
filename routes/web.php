<?php

use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use App\Models\Shipment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/coverage', function () {
    return view('coverage');
})->name('coverage');

Route::get('/tracking', TrackingController::class)->name('tracking');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalShipments' => Shipment::count(),
        'inTransitCount' => Shipment::whereIn('current_status', ['in_transit', 'out_for_delivery', 'air_freight', 'sea_freight'])->count(),
        'deliveredCount' => Shipment::where('current_status', 'delivered')->count(),
        'pendingCount' => Shipment::whereIn('current_status', ['pending', 'info_received'])->count(),
        'recentShipments' => Shipment::query()->orderByDesc('id')->limit(8)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('admin.')->group(function (): void {
    Route::resource('shipments', ShipmentController::class)->except(['show']);
    Route::post('shipments/{shipment}/histories', [ShipmentController::class, 'storeHistory'])->name('shipments.histories.store');
    Route::delete('shipments/{shipment}/histories/{history}', [ShipmentController::class, 'destroyHistory'])->name('shipments.histories.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
