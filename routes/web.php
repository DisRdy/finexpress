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

Route::get('/terms-and-conditions', function () {
    return view('terms-conditions');
})->name('terms');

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
        route('terms'),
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
    $normalizedDateFrom = (string) Shipment::normalizeIndonesianDate($dateFrom);
    $normalizedDateTo = (string) Shipment::normalizeIndonesianDate($dateTo);

    $recentShipments = Shipment::query()
        ->with('histories')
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
            $query->whereRaw(Shipment::effectiveStatusSqlExpression('shipments').' = ?', [$status]);
        })
        ->when($normalizedDateFrom !== '' && $normalizedDateTo !== '', function ($query) use ($normalizedDateFrom, $normalizedDateTo): void {
            $query->whereDate('created_at', '>=', $normalizedDateFrom)->whereDate('created_at', '<=', $normalizedDateTo);
        })
        ->when($normalizedDateFrom !== '' && $normalizedDateTo === '', function ($query) use ($normalizedDateFrom): void {
            $query->whereDate('created_at', $normalizedDateFrom);
        })
        ->when($normalizedDateFrom === '' && $normalizedDateTo !== '', function ($query) use ($normalizedDateTo): void {
            $query->whereDate('created_at', $normalizedDateTo);
        })
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    $statusCounts = Shipment::dashboardStatusCounts();

    return view('dashboard', [
        'totalShipments' => $statusCounts['total'],
        'inTransitCount' => $statusCounts['in_transit'],
        'deliveredCount' => $statusCounts['delivered'],
        'pendingCount' => $statusCounts['pending'],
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

if (app()->environment('local')) {
    Route::get('/dev/receipt-preview', function () {
        $shipment = (object) [
            'tracking_number' => 'FN 2000 260001',
            'chargeable_weight' => 12.5,
            'sender_city' => 'Jakarta',
            'origin_code' => 'JKT',
            'receiver_city' => 'Surabaya',
            'destination_code' => 'SUB',
            'sender_name' => 'PT Nusantara Logistik Mandiri',
            'sender_address' => 'Jl. Jend. Sudirman Kav. 45–46, Graha Niaga Lt. 8, Setiabudi, Jakarta Selatan 12930',
            'sender_phone' => '+62 21 5550 8821',
            'receiver_name' => 'Bapak Hendra Wijaya',
            'receiver_address' => 'Jl. Raya Darmo Permai Selatan No. 118, Dukuhpakis, Kota Surabaya, Jawa Timur 60226',
            'receiver_phone' => '+62 812 3490 7715',
            'pickup_date' => '2026-12-10',
            'pickup_time' => '14:30',
            'type_of_shipment' => 'Parcel / Non-Doc',
            'service_type' => 'Next Day',
            'package_description' => 'Industrial Parts',
            'quantity' => 2,
            'dimension' => '40×30×25 cm',
            'actual_weight' => 8.4,
            'volume_weight' => 12.5,
        ];

        return view('dev.receipt-preview', ['shipment' => $shipment]);
    })->name('dev.receipt-preview');

    Route::get('/dev/receipt-original', function () {
        $path = base_path('docs/design/fin_express_shipping_receipt_a6.html');
        abort_unless(file_exists($path), 404);

        return response()->file($path, ['Content-Type' => 'text/html; charset=UTF-8']);
    })->name('dev.receipt-original');
}
