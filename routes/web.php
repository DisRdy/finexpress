<?php

use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\ReceiverController;
use App\Http\Controllers\Admin\ShipmentCategoryController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ShipperController;
use App\Http\Controllers\Admin\TrackingCategoryController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use App\Models\Shipment;
use Illuminate\Http\Request;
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

Route::get('/sitemap.xml', function () {
    $urls = [
        route('home'),
        route('services'),
        route('coverage'),
        route('tracking'),
        route('contact'),
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $url) {
        $xml .= '<url><loc>'.e($url).'</loc><changefreq>weekly</changefreq></url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::get('/dashboard', function (Request $request) {
    $search = trim((string) $request->query('search', ''));
    $status = trim((string) $request->query('status', ''));
    $category = trim((string) $request->query('category', ''));
    $dateFrom = trim((string) $request->query('date_from', ''));
    $dateTo = trim((string) $request->query('date_to', ''));

    $recentShipments = Shipment::query()
        ->when($search !== '', function ($query) use ($search): void {
            $key = Shipment::normalizeTrackingKey($search);
            $query->where(function ($q) use ($search, $key): void {
                $q->where('tracking_key', 'like', "%{$key}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhere('receiver_name', 'like', "%{$search}%")
                    ->orWhere('receiver_city', 'like', "%{$search}%");
            });
        })
        ->when($category !== '', function ($query) use ($category): void {
            $query->where('service_type', $category);
        })
        ->when($status !== '', function ($query) use ($status): void {
            $query->where('current_status', $status);
        })
        ->when($dateFrom !== '' && $dateTo !== '', function ($query) use ($dateFrom, $dateTo): void {
            $query->whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo);
        })
        ->when($dateFrom !== '' && $dateTo === '', function ($query) use ($dateFrom): void {
            $query->whereDate('created_at', $dateFrom);
        })
        ->when($dateFrom === '' && $dateTo !== '', function ($query) use ($dateTo): void {
            $query->whereDate('created_at', $dateTo);
        })
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return view('dashboard', [
        'totalShipments' => Shipment::count(),
        'inTransitCount' => Shipment::whereIn('current_status', ['in_transit', 'out_for_delivery', 'air_freight', 'sea_freight'])->count(),
        'deliveredCount' => Shipment::where('current_status', 'delivered')->count(),
        'pendingCount' => Shipment::whereIn('current_status', ['pending', 'info_received', 'accepted'])->count(),
        'recentShipments' => $recentShipments,
        'search' => $search,
        'status' => $status,
        'category' => $category,
        'dateFrom' => $dateFrom,
        'dateTo' => $dateTo,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('admin.')->group(function (): void {
    Route::resource('shipments', ShipmentController::class);
    Route::resource('shipment-categories', ShipmentCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('tracking-categories', TrackingCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('shippers/search', [ShipperController::class, 'search'])->name('shippers.search');
    Route::resource('shippers', ShipperController::class)->except(['show']);
    Route::get('receivers/search', [ReceiverController::class, 'search'])->name('receivers.search');
    Route::resource('receivers', ReceiverController::class)->except(['show']);
    Route::resource('vendors', VendorController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('couriers', CourierController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('shipments/{shipment}/histories', [ShipmentController::class, 'storeHistory'])->name('shipments.histories.store');
    Route::put('shipments/{shipment}/histories/{history}', [ShipmentController::class, 'updateHistory'])->name('shipments.histories.update');
    Route::delete('shipments/{shipment}/histories/{history}', [ShipmentController::class, 'destroyHistory'])->name('shipments.histories.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
