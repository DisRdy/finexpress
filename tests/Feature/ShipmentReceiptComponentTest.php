<?php

use App\Models\Shipment;
use App\Models\ShipmentHistory;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    if (! Schema::hasTable('shipments')) {
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_wp_post_id')->nullable();
            $table->string('tracking_number', 60)->unique();
            $table->string('tracking_key', 60)->unique();
            $table->string('service_type', 20)->nullable();
            $table->string('shipment_category', 80)->nullable();
            $table->string('sender_code', 10)->nullable();
            $table->string('sender_name')->nullable();
            $table->string('sender_contact_name')->nullable();
            $table->string('sender_phone', 40)->nullable();
            $table->string('sender_email', 150)->nullable();
            $table->text('sender_address')->nullable();
            $table->string('sender_city', 100)->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_contact_person')->nullable();
            $table->string('receiver_phone', 40)->nullable();
            $table->string('receiver_email', 150)->nullable();
            $table->text('receiver_address')->nullable();
            $table->string('receiver_city', 100)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('length_cm', 8, 2)->nullable();
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();
            $table->json('dimensions')->nullable();
            $table->decimal('volume_weight', 8, 2)->nullable();
            $table->decimal('chargeable_weight', 8, 2)->nullable();
            $table->unsignedSmallInteger('pieces')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('package_description')->nullable();
            $table->string('freight_mode', 40)->nullable();
            $table->string('payment_mode', 30)->nullable();
            $table->string('total_freight', 60)->nullable();
            $table->string('carrier_name', 80)->nullable();
            $table->string('agent_name', 80)->nullable();
            $table->string('type_of_shipment', 80)->nullable();
            $table->string('carrier_reference_number', 120)->nullable();
            $table->string('departure_time', 20)->nullable();
            $table->date('pickup_date')->nullable();
            $table->string('pickup_time', 20)->nullable();
            $table->string('courier_name', 80)->nullable();
            $table->string('current_status', 30)->default('accepted');
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('estimated_delivery_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('show_shipper_info')->default(true);
            $table->boolean('show_receiver_info')->default(true);
            $table->boolean('show_shipment_info')->default(true);
            $table->timestamps();
        });
    }

    if (! Schema::hasTable('shipment_histories')) {
        Schema::create('shipment_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('status', 30);
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('proof_url', 500)->nullable();
            $table->dateTime('tracked_at');
            $table->timestamps();
        });
    }
});

test('shipment receipt component renders all fields matching A6 design format', function (): void {
    $shipment = (object) [
        'tracking_number' => 'FN 2000 260001',
        'chargeable_weight' => 12.5,
        'sender_city' => 'Jakarta',
        'origin_code' => 'JKT',
        'receiver_city' => 'Surabaya',
        'destination_code' => 'SUB',
        'sender_name' => 'PT Nusantara Logistik Mandiri',
        'sender_contact_name' => 'Budi Santoso',
        'sender_address' => 'Jl. Jend. Sudirman Kav. 45–46, Graha Niaga Lt. 8, Setiabudi, Jakarta Selatan 12930',
        'sender_phone' => '+62 21 5550 8821',
        'receiver_name' => 'Bapak Hendra Wijaya',
        'receiver_contact_person' => 'Sari Dewi',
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

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);

    expect($html)
        ->toContain('fin-receipt-a6')
        ->toContain('images/receipt-logo.svg')
        ->toContain('SHIPMENT Air waybill')
        ->toContain('FN 2000 260001')
        ->toContain('12.5')
        ->toContain('JAKARTA (JKT)')
        ->toContain('SURABAYA (SUB)')
        ->toContain('PT Nusantara Logistik Mandiri')
        ->toContain('Budi Santoso')
        ->toContain('Bapak Hendra Wijaya')
        ->toContain('Sari Dewi')
        ->toContain('10 Des 2026, 14:30 WITA')
        ->toContain('Parcel / Non-Doc')
        ->toContain('Next Day')
        ->toContain('Industrial Parts')
        ->toContain('2 Koli')
        ->toContain('40×30×25 cm')
        ->toContain('8.4 KG')
        ->toContain('12.5 KG')
        ->not->toContain('WIB')
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('data:image/svg+xml;base64');

    expect($html)->toMatch('/data-receipt-field="sender_address".*data-receipt-field="sender_contact_name">Budi Santoso<.*data-receipt-field="sender_phone"/s')
        ->toMatch('/data-receipt-field="receiver_address".*data-receipt-field="receiver_contact_person">Sari Dewi<.*data-receipt-field="receiver_phone"/s');
});

test('shipment receipt formats missing values as dash and never renders null or undefined', function (): void {
    $shipment = new Shipment([
        'tracking_number' => 'FN 2000 260002',
        'sender_city' => 'Denpasar',
        'receiver_city' => 'null',
        'sender_name' => 'undefined',
        'weight' => 5,
    ]);

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);

    expect($html)
        ->toContain('FN 2000 260002')
        ->toContain('DENPASAR')
        ->toContain('5.0')
        ->toContain('5.0 KG')
        ->not->toContain('DENPASAR ()')
        ->not->toContain('>null<')
        ->not->toContain('>undefined<');
});

test('shipment receipt formats all twelve Indonesian short months in Asia/Makassar WITA', function (): void {
    $expectedMonths = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    foreach ($expectedMonths as $month => $shortMonth) {
        $shipment = (object) [
            'tracking_number' => 'FN 2000 260001',
            'pickup_date' => sprintf('2026-%02d-05', $month),
            'pickup_time' => '09:15',
        ];

        $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);

        expect($html)->toContain("5 {$shortMonth} 2026, 09:15 WITA");
    }
});

test('shipment receipt escapes XSS payloads and does not use innerHTML', function (): void {
    $shipment = (object) [
        'tracking_number' => 'FN 2000 260001',
        'sender_name' => '<script>alert("xss")</script>',
        'sender_address' => '<img src=x onerror=alert(1)>',
        'package_description' => '"><svg onload=alert(2)>',
    ];

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);

    expect($html)
        ->toContain('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;')
        ->toContain('&lt;img src=x onerror=alert(1)&gt;')
        ->not->toContain('<script>alert("xss")</script>')
        ->not->toContain('innerHTML');
});

test('local receipt preview route is disabled outside local environment', function (): void {
    $this->get('/dev/receipt-preview')->assertNotFound();
    $this->get('/dev/receipt-original')->assertNotFound();
});

test('getTrackingUrl builds canonical URL using receipt_tracking_base_url and tracking route', function (): void {
    config()->set('app.receipt_tracking_base_url', 'https://finexpress.co.id/');

    $newShipment = new Shipment([
        'tracking_number' => 'FN 2000 260001',
        'tracking_key' => 'FN2000260001',
    ]);

    $legacyShipment = (object) [
        'tracking_number' => 'FN-2000 063649',
    ];

    expect(getTrackingUrl($newShipment))
        ->toBe('https://finexpress.co.id/tracking?resi=FN2000260001')
        ->and(Shipment::getTrackingUrl($newShipment))->toBe('https://finexpress.co.id/tracking?resi=FN2000260001')
        ->and(getTrackingUrl($legacyShipment))->toBe('https://finexpress.co.id/tracking?resi=FN2000063649');

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $newShipment]);

    expect($html)
        ->toContain('class="receipt-qr-img"')
        ->toContain('data-qr-url="https://finexpress.co.id/tracking?resi=FN2000260001"')
        ->not->toContain('/track/')
        ->not->toContain('2166136261');
});

test('create shipment form disables Generate Resi button with tooltip and renders tracking link placeholder', function (): void {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->get(route('admin.shipments.create'));

    $response->assertOk();
    $response->assertSee('Generate Resi');
    $response->assertSee('Simpan shipment dulu untuk membuat nomor resi');
    $response->assertSee('Link tracking akan tersedia setelah shipment disimpan.');
    $response->assertSee('data-copy-tracking-btn', false);
});

test('edit shipment form renders tracking link, copy button, enabled Generate Resi button, and offscreen receipt template', function (): void {
    config()->set('app.receipt_tracking_base_url', 'https://finexpress.co.id');

    $admin = User::factory()->create();
    $shipment = Shipment::create([
        'tracking_number' => 'FN 2000 260001',
        'tracking_key' => 'FN2000260001',
        'service_type' => 'BEST',
        'sender_name' => 'PT Nusantara',
        'receiver_name' => 'Hendra',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));

    $response->assertOk();
    $response->assertSee('https://finexpress.co.id/tracking?resi=FN2000260001');
    $response->assertSee('data-copy-tracking-btn', false);
    $response->assertSee('data-generate-receipt-btn', false);
    $response->assertSee('data-receipt-preview-wrapper', false);
    $response->assertSee('data-download-receipt-btn', false);
    $response->assertSee('aria-label="Download Resi PNG"', false);
    $response->assertSee('data-preview-copy-btn', false);
    $response->assertSee('aria-label="Salin Link Tracking"', false);
    $response->assertSee('data-share-receipt-btn', false);
    $response->assertSee('aria-label="Copy Share Resi"', false);
    $response->assertSee('data-hide-receipt-btn', false);
    $response->assertSee('aria-label="Sembunyikan Preview Resi"', false);
    $response->assertSee('Download Resi');
    $response->assertSee('Copy Link');
    $response->assertSee('Copy Share');
    $response->assertSee('Hide Resi');
    $response->assertSee('id="offscreen-shipment-receipt"', false);
    $response->assertSee('left: -99999px', false);
    $response->assertSee('fin-receipt-a6', false);
});

test('shipment receipt handles long company name, 250-char address, and special chars with emoji safely', function (): void {
    $longName = str_repeat('PT Logistik Nusantara Jaya ', 3); // > 60 chars
    $longAddress = str_repeat('Jl. Jend. Sudirman Kav. 45-46 Jakarta Selatan ', 6); // > 250 chars
    $specialProduct = 'Peralatan & Mesin "Pro" <v2> \'Bali\' 📦🚚';

    $shipment = (object) [
        'tracking_number' => 'FN 2000 260005',
        'sender_name' => $longName,
        'sender_address' => $longAddress,
        'receiver_name' => "CV Maju & Sukses 'Utama' <Test>",
        'receiver_address' => $longAddress,
        'package_description' => $specialProduct,
    ];

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);

    expect($html)
        ->toContain('class="party-name"')
        ->toContain('class="party-address"')
        ->toContain('class="detail-val sans product-clamp"')
        ->toContain('Peralatan &amp; Mesin &quot;Pro&quot; &lt;v2&gt; &#039;Bali&#039; 📦🚚')
        ->not->toContain('<Test>')
        ->not->toContain('<v2>');
});

test('comments saved via create and edit forms display on public tracking', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 260901',
        'current_status' => 'accepted',
        'notes' => 'Fragile cargo handle with care',
    ])->assertRedirect();

    $shipment = Shipment::query()->first();
    expect($shipment->notes)->toBe('Fragile cargo handle with care');

    $this->get(route('tracking', ['resi' => $shipment->tracking_number]))
        ->assertOk()
        ->assertSee('Fragile cargo handle with care');

    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => $shipment->tracking_number,
        'current_status' => 'in_transit',
        'notes' => 'Updated handling note',
    ])->assertRedirect();

    expect($shipment->fresh()->notes)->toBe('Updated handling note');

    $this->get(route('tracking', ['resi' => $shipment->tracking_number]))
        ->assertOk()
        ->assertSee('Updated handling note');
});

test('create and edit shipment forms render multi-row dimension controls, manual volume weight input, and chargeable weight card', function (): void {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertSee('name="dimensions[0][length_cm]"', false);
    $createResponse->assertSee('name="dimensions[0][width_cm]"', false);
    $createResponse->assertSee('name="dimensions[0][height_cm]"', false);
    $createResponse->assertSee('data-add-dimension-row', false);
    $createResponse->assertSee('data-dimension-row-template', false);
    $createResponse->assertSee('name="volume_weight"', false);
    $createResponse->assertSee('data-chargeable-weight-card', false);
    $createResponse->assertSee('CHARGEABLE WEIGHT');
    $createResponse->assertSee('Berat Akhir / Tagihan Pengiriman');

    $shipment = Shipment::create([
        'tracking_number' => 'FN 2000 260010',
        'tracking_key' => 'FN2000260010',
        'weight' => 8.4,
        'length_cm' => 40,
        'width_cm' => 30,
        'height_cm' => 25,
        'dimensions' => [
            ['length_cm' => 40, 'width_cm' => 30, 'height_cm' => 25],
            ['length_cm' => 50, 'width_cm' => 40, 'height_cm' => 30],
        ],
        'quantity' => 2,
        'volume_weight' => 12.5,
        'chargeable_weight' => 12.5,
        'current_status' => 'accepted',
    ]);

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertSee('name="dimensions[0][length_cm]"', false);
    $editResponse->assertSee('name="dimensions[1][length_cm]"', false);
    $editResponse->assertSee('data-remove-dimension-row', false);
    $editResponse->assertSee('value="12.5"', false);
    $editResponse->assertSee('12.5 KG');
    $editResponse->assertSee('Mengikuti Volume Weight');
    $editResponse->assertSee('40×30×25 cm');
    $editResponse->assertSee('50×40×30 cm');
    $editResponse->assertSee('is-multi', false);
});

test('multi-row dimensions persist cleanly without altering manual volume weight or chargeable weight', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 260902',
        'current_status' => 'accepted',
        'weight' => 8.4,
        'volume_weight' => 12.5,
        'dimensions' => [
            ['length_cm' => 40, 'width_cm' => 30, 'height_cm' => 25],
            ['length_cm' => 50, 'width_cm' => 40, 'height_cm' => 30],
        ],
    ])->assertRedirect();

    $shipment = Shipment::query()->firstOrFail();

    expect($shipment->dimensions)->toBe([
        ['length_cm' => 40, 'width_cm' => 30, 'height_cm' => 25],
        ['length_cm' => 50, 'width_cm' => 40, 'height_cm' => 30],
    ])
        ->and((float) $shipment->length_cm)->toBe(40.0)
        ->and((float) $shipment->width_cm)->toBe(30.0)
        ->and((float) $shipment->height_cm)->toBe(25.0)
        ->and((float) $shipment->volume_weight)->toBe(12.5)
        ->and((float) $shipment->chargeable_weight)->toBe(12.5);

    $receiptHtml = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);
    expect($receiptHtml)
        ->toContain('detail-cell--dimension')
        ->toContain('is-multi')
        ->toContain('<span class="dim-item">40×30×25 cm</span>')
        ->toContain('<span class="dim-item">50×40×30 cm</span>');

    // Six dimensions render all 6 items cleanly for multi-column overflow into side column
    $sixDimensions = [
        ['length_cm' => 10, 'width_cm' => 10, 'height_cm' => 10],
        ['length_cm' => 20, 'width_cm' => 20, 'height_cm' => 20],
        ['length_cm' => 30, 'width_cm' => 30, 'height_cm' => 30],
        ['length_cm' => 40, 'width_cm' => 40, 'height_cm' => 40],
        ['length_cm' => 50, 'width_cm' => 50, 'height_cm' => 50],
        ['length_cm' => 60, 'width_cm' => 60, 'height_cm' => 60],
    ];
    $sixHtml = Blade::render('<x-shipment-receipt :shipment="$shipment" />', [
        'shipment' => (object) ['tracking_number' => 'FN 2000 260011', 'dimensions' => $sixDimensions],
    ]);
    expect($sixHtml)
        ->toContain('<span class="dim-item">10×10×10 cm</span>')
        ->toContain('<span class="dim-item">40×40×40 cm</span>')
        ->toContain('<span class="dim-item">50×50×50 cm</span>')
        ->toContain('<span class="dim-item">60×60×60 cm</span>');

    // Validation rejects invalid dimensions inside dynamic rows
    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => $shipment->tracking_number,
        'current_status' => 'accepted',
        'weight' => 8.4,
        'volume_weight' => 12.5,
        'dimensions' => [
            ['length_cm' => 40, 'width_cm' => 30, 'height_cm' => 25],
            ['length_cm' => 50, 'width_cm' => 0, 'height_cm' => 30],
        ],
    ])->assertSessionHasErrors(['dimensions.1.width_cm']);
});

test('manual volume weight solely determines chargeable weight on form, server, and receipt ignoring actual weight', function (): void {
    $admin = User::factory()->create();

    // Case 1: Actual 8.4, manual Volume 12.5 => Chargeable 12.5 (Mengikuti Volume Weight), even if client submits fake chargeable_weight
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 260903',
        'current_status' => 'accepted',
        'weight' => 8.4,
        'quantity' => 2,
        'length_cm' => 40,
        'width_cm' => 30,
        'height_cm' => 25,
        'volume_weight' => 12.5,
        'chargeable_weight' => 1.0,
    ])->assertRedirect();

    $shipment = Shipment::query()->firstOrFail();

    expect((float) $shipment->length_cm)->toBe(40.0)
        ->and((float) $shipment->width_cm)->toBe(30.0)
        ->and((float) $shipment->height_cm)->toBe(25.0)
        ->and((float) $shipment->volume_weight)->toBe(12.5)
        ->and((float) $shipment->chargeable_weight)->toBe(12.5);

    $receiptHtml = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);
    expect($receiptHtml)
        ->toContain('40×30×25 cm')
        ->toContain('8.4 KG')
        ->toContain('12.5 KG')
        ->toContain('12.5');

    // Case 2: Changing P, L, T, or QTY does not change manual volume_weight
    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => $shipment->tracking_number,
        'current_status' => 'accepted',
        'weight' => 8.4,
        'quantity' => 5,
        'length_cm' => 100,
        'width_cm' => 80,
        'height_cm' => 60,
        'volume_weight' => 12.5,
    ])->assertRedirect();

    $shipment->refresh();
    expect((float) $shipment->volume_weight)->toBe(12.5)
        ->and((float) $shipment->chargeable_weight)->toBe(12.5);

    // Case 3: Actual 20, manual Volume 5 => Chargeable 5.0 (strictly follows Volume Weight, NOT Actual Weight)
    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => $shipment->tracking_number,
        'current_status' => 'accepted',
        'weight' => 20,
        'quantity' => 1,
        'length_cm' => 40,
        'width_cm' => 30,
        'height_cm' => 25,
        'volume_weight' => 5,
        'chargeable_weight' => 999.9,
    ])->assertRedirect();

    $shipment->refresh();
    expect((float) $shipment->volume_weight)->toBe(5.0)
        ->and((float) $shipment->chargeable_weight)->toBe(5.0);

    $editVolumeOnly = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editVolumeOnly->assertOk();
    $editVolumeOnly->assertSee('5.0');
    $editVolumeOnly->assertSee('Mengikuti Volume Weight');
    $editVolumeOnly->assertDontSee('Mengikuti Actual Weight');

    // Case 4: Weight filled (e.g. 3 or 14.3), Volume empty => Chargeable is null (displays "-")
    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => $shipment->tracking_number,
        'current_status' => 'accepted',
        'weight' => 3,
        'volume_weight' => null,
        'length_cm' => 40,
        'width_cm' => 30,
        'height_cm' => 25,
    ])->assertRedirect();

    $shipment->refresh();
    expect($shipment->volume_weight)->toBeNull()
        ->and($shipment->chargeable_weight)->toBeNull();

    $editNoVolume = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editNoVolume->assertOk();
    $editNoVolume->assertSee('data-chargeable-weight-value', false);
    $editNoVolume->assertDontSee('Mengikuti Actual Weight');
});

test('dimension and volume weight validation rejects invalid values and formats partial dimensions as dash', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 260904',
        'current_status' => 'accepted',
        'weight' => 6.2,
        'volume_weight' => -2,
        'length_cm' => 0,
        'width_cm' => -10,
        'height_cm' => 20,
    ])->assertSessionHasErrors(['volume_weight', 'length_cm', 'width_cm']);

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 260905',
        'current_status' => 'accepted',
        'weight' => 6.2,
        'volume_weight' => null,
        'length_cm' => 40,
        'width_cm' => null,
        'height_cm' => 25,
    ])->assertRedirect();

    $shipment = Shipment::query()->firstOrFail();

    expect($shipment->volume_weight)->toBeNull()
        ->and($shipment->chargeable_weight)->toBeNull();

    $html = Blade::render('<x-shipment-receipt :shipment="$shipment" />', ['shipment' => $shipment]);
    expect($html)
        ->toContain('6.2 KG')
        ->toContain('data-receipt-field="chargeable_weight">-<')
        ->toContain('data-receipt-field="dimension">-<')
        ->toContain('data-receipt-field="volume_weight">-<');
});

test('legacy shipment without dimensions or volume weight renders, updates, and retains all receipt actions safely', function (): void {
    $admin = User::factory()->create();

    $legacyShipment = Shipment::create([
        'tracking_number' => 'FN-2000 192168',
        'tracking_key' => 'FN2000192168',
        'weight' => 7.5,
        'current_status' => 'accepted',
    ]);

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $legacyShipment));
    $editResponse->assertOk();
    $editResponse->assertSee('7.5');
    $editResponse->assertDontSee('Mengikuti Actual Weight');
    $editResponse->assertSee('data-generate-receipt-btn', false);
    $editResponse->assertSee('data-download-receipt-btn', false);
    $editResponse->assertSee('data-share-receipt-btn', false);
    $editResponse->assertSee('data-copy-tracking-btn', false);
    $editResponse->assertSee('data-qr-url', false);

    $this->actingAs($admin)->put(route('admin.shipments.update', $legacyShipment), [
        'tracking_number' => $legacyShipment->tracking_number,
        'current_status' => 'in_transit',
        'weight' => 7.5,
    ])->assertRedirect();

    $legacyShipment->refresh();
    expect($legacyShipment->volume_weight)->toBeNull()
        ->and($legacyShipment->chargeable_weight)->toBeNull();

    $html = Blade::render('<x-shipment-receipt :shipment="$legacyShipment" />', ['legacyShipment' => $legacyShipment]);
    expect($html)
        ->toContain('7.5 KG')
        ->toContain('data-receipt-field="chargeable_weight">-<')
        ->toContain('data-receipt-field="dimension">-<')
        ->toContain('data-receipt-field="volume_weight">-<');
});

test('edit shipment view matches create form tabs and updates all shipper, receiver, and shipment fields', function (): void {
    $admin = User::factory()->create();

    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 778899',
        'tracking_key' => 'FN2000778899',
        'service_type' => 'BEST',
        'shipment_category' => 'AIR CARGO',
        'sender_code' => 'FIN',
        'sender_name' => 'PT Pengirim',
        'sender_contact_name' => 'Budi',
        'sender_phone' => '0811111111',
        'sender_email' => 'budi@example.com',
        'sender_address' => 'Jl. Raya Kuta No. 1',
        'sender_city' => 'Denpasar',
        'receiver_name' => 'PT Penerima',
        'receiver_contact_person' => 'Siti',
        'receiver_phone' => '0822222222',
        'receiver_email' => 'siti@example.com',
        'receiver_address' => 'Jl. Sudirman No. 2',
        'receiver_city' => 'Jakarta',
        'courier_name' => 'Andi',
        'freight_mode' => 'Air Freight',
        'carrier_name' => 'Garuda Cargo',
        'carrier_reference_number' => 'GA-9988',
        'type_of_shipment' => 'Package',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $response->assertOk();
    $response->assertSee('Select Saved Shipper');
    $response->assertSee('Select Saved Receiver');
    $response->assertSee('Shipment Categories');
    $response->assertSee('name="shipment_category"', false);
    $response->assertSee('name="sender_code"', false);
    $response->assertSee('name="sender_contact_name"', false);
    $response->assertSee('name="sender_email"', false);
    $response->assertSee('name="receiver_contact_person"', false);
    $response->assertSee('name="receiver_email"', false);
    $response->assertSee('name="courier_name"', false);
    $response->assertSee('name="freight_mode"', false);
    $response->assertSee('name="carrier_name"', false);
    $response->assertSee('name="carrier_reference_number"', false);
    $response->assertSee('Shipment History');
    $response->assertSee('PT Pengirim');
    $response->assertSee('PT Penerima');
    $response->assertSee('<option value="Package">Package</option>', false);
    $response->assertDontSee('<option value="Paket">Paket</option>', false);

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertSee('<option value="Package">Package</option>', false);
    $createResponse->assertDontSee('<option value="Paket">Paket</option>', false);

    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 778899',
        'service_type' => 'LAGAS',
        'shipment_category' => 'SEA CARGO',
        'sender_code' => 'ABC',
        'sender_name' => 'PT Pengirim Baru',
        'sender_contact_name' => 'Agus',
        'sender_phone' => '0833333333',
        'sender_email' => 'agus@example.com',
        'sender_address' => 'Jl. Sunset Road',
        'sender_city' => 'Badung',
        'receiver_name' => 'PT Penerima Baru',
        'receiver_contact_person' => 'Dewi',
        'receiver_phone' => '0844444444',
        'receiver_email' => 'dewi@example.com',
        'receiver_address' => 'Jl. Thamrin No. 9',
        'receiver_city' => 'Surabaya',
        'courier_name' => 'Rudi',
        'freight_mode' => 'Sea Freight',
        'carrier_name' => 'Meratus',
        'carrier_reference_number' => 'MR-5566',
        'type_of_shipment' => 'Special Cargo',
        'current_status' => 'in_transit',
    ])->assertRedirect();

    $shipment->refresh();

    expect($shipment->shipment_category)->toBe('SEA CARGO')
        ->and($shipment->sender_code)->toBe('ABC')
        ->and($shipment->sender_contact_name)->toBe('Agus')
        ->and($shipment->sender_email)->toBe('agus@example.com')
        ->and($shipment->receiver_contact_person)->toBe('Dewi')
        ->and($shipment->receiver_email)->toBe('dewi@example.com')
        ->and($shipment->courier_name)->toBe('Rudi')
        ->and($shipment->freight_mode)->toBe('Sea Freight')
        ->and($shipment->carrier_name)->toBe('Meratus')
        ->and($shipment->carrier_reference_number)->toBe('MR-5566')
        ->and($shipment->type_of_shipment)->toBe('Special Cargo');
});

test('edit shipment saves existing and newly added shipment histories together via Simpan Perubahan', function (): void {
    $admin = User::factory()->create();

    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 554433',
        'tracking_key' => 'FN2000554433',
        'current_status' => 'accepted',
    ]);

    $existingHistory = $shipment->histories()->create([
        'status' => 'accepted',
        'location' => 'Denpasar Hub',
        'description' => 'Package accepted',
        'tracked_at' => '2026-12-15 08:00:00',
    ]);

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertSee('Add More');
    $editResponse->assertSee("name=\"existing_histories[{$existingHistory->id}][status]\"", false);
    $editResponse->assertSee('this.histories.unshift', false);
    $editResponse->assertSee('savedHistoryCount: 1', false);
    $editResponse->assertSee('(savedHistoryCount + histories.length - index)', false);
    $editResponse->assertSeeInOrder(['Shipment History', 'New History #', 'Saved History #1', 'Simpan Perubahan'], false);

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertSee('this.histories.unshift', false);

    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 554433',
        'current_status' => 'in_transit',
        'existing_histories' => [
            $existingHistory->id => [
                'date' => '2026-12-15',
                'time' => '09:30',
                'status' => 'picked_up',
                'remarks' => 'Picked up by courier',
                'address' => 'Kuta Hub',
            ],
        ],
        'histories' => [
            [
                'date' => '2026-12-15',
                'time' => '13:15',
                'status' => 'in_transit',
                'remarks' => 'Departed to Jakarta',
                'address' => 'Ngurah Rai Cargo',
            ],
        ],
    ])->assertRedirect();

    $shipment->refresh();
    $histories = $shipment->histories()->reorder('id')->get();

    expect($histories)->toHaveCount(2)
        ->and($histories[0]->status)->toBe('picked_up')
        ->and($histories[0]->location)->toBe('Kuta Hub')
        ->and($histories[0]->description)->toBe('Picked up by courier')
        ->and($histories[1]->status)->toBe('in_transit')
        ->and($histories[1]->location)->toBe('Ngurah Rai Cargo')
        ->and($histories[1]->description)->toBe('Departed to Jakarta');

    // When 2 saved histories exist, newer saved history gets #2, older gets #1, and Add More continues at +1 (#3)
    $multiHistoryResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment->fresh()));
    $multiHistoryResponse->assertOk();
    $multiHistoryResponse->assertSee('savedHistoryCount: 2', false);
    $multiHistoryResponse->assertSeeInOrder(['Saved History #2', 'Saved History #1'], false);
});

test('all shipment date inputs use Indonesian dd/mm/yyyy format and accept typed dd/mm/yyyy dates', function (): void {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertDontSee('type="date"', false);
    $createResponse->assertSee('initIndonesianDatePicker', false);
    $createResponse->assertSee('altFormat: \'d/m/Y\'', false);

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 151226',
        'current_status' => 'accepted',
        'pickup_date' => '15/12/2026',
        'histories' => [
            [
                'date' => '16/12/2026',
                'time' => '10:00',
                'status' => 'accepted',
                'remarks' => 'Diterima',
            ],
        ],
    ])->assertRedirect();

    /** @var Shipment $shipment */
    $shipment = Shipment::query()->firstOrFail();

    /** @var ShipmentHistory $history */
    $history = ShipmentHistory::query()->where('shipment_id', $shipment->id)->firstOrFail();

    expect($shipment->pickup_date)->not->toBeNull()
        ->and(Carbon::parse($shipment->pickup_date)->format('Y-m-d'))->toBe('2026-12-15')
        ->and(Carbon::parse($history->tracked_at)->format('Y-m-d H:i'))->toBe('2026-12-16 10:00');

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertDontSee('type="date"', false);
    $editResponse->assertSee('initIndonesianDatePicker', false);

    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 151226',
        'current_status' => 'in_transit',
        'pickup_date' => '17/12/2026',
        'existing_histories' => [
            $history->id => [
                'date' => '18/12/2026',
                'time' => '14:30',
                'status' => 'in_transit',
                'remarks' => 'Dalam perjalanan',
            ],
        ],
    ])->assertRedirect();

    $shipment->refresh();
    /** @var ShipmentHistory $updatedHistory */
    $updatedHistory = ShipmentHistory::query()->findOrFail($history->id);

    expect($shipment->pickup_date)->not->toBeNull()
        ->and(Carbon::parse($shipment->pickup_date)->format('Y-m-d'))->toBe('2026-12-17')
        ->and(Carbon::parse($updatedHistory->tracked_at)->format('Y-m-d H:i'))->toBe('2026-12-18 14:30');
});

test('status field is removed from shipment information and public tracking Current Status reads latest shipment history', function (): void {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertDontSee('name="current_status"', false);

    // Creating a shipment with NO shipment history must not display Current Status / ACCEPTED on public tracking
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 887765',
    ])->assertRedirect();

    $emptyHistoryShipment = Shipment::query()->where('tracking_key', 'FN2000887765')->firstOrFail();
    expect($emptyHistoryShipment->current_status)->toBe('');

    $this->get(route('tracking', ['resi' => 'FN-2000 887765']))
        ->assertOk()
        ->assertDontSee('Current Status')
        ->assertDontSee('ACCEPTED');

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 887766',
        'histories' => [
            [
                'date' => '15/12/2026',
                'time' => '09:00',
                'status' => 'accepted',
                'remarks' => 'Accepted at Denpasar',
            ],
            [
                'date' => '15/12/2026',
                'time' => '14:00',
                'status' => 'in_transit',
                'remarks' => 'Departed to Jakarta',
            ],
        ],
    ])->assertRedirect();

    /** @var Shipment $shipment */
    $shipment = Shipment::query()->where('tracking_key', 'FN2000887766')->firstOrFail();
    expect($shipment->current_status)->toBe('in_transit');

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertDontSee('name="current_status"', false);

    $trackingResponse = $this->get(route('tracking', ['resi' => 'FN-2000 887766']));
    $trackingResponse->assertOk();
    $trackingResponse->assertSee('In Transit');

    // Adding a newer Delivered history in edit updates public Current Status automatically
    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 887766',
        'histories' => [
            [
                'date' => '16/12/2026',
                'time' => '10:30',
                'status' => 'delivered',
                'remarks' => 'Received by customer',
            ],
        ],
    ])->assertRedirect();

    expect($shipment->fresh()->current_status)->toBe('delivered');

    $this->get(route('tracking', ['resi' => 'FN-2000 887766']))
        ->assertOk()
        ->assertSee('Delivered');
});

test('shipment information and shipment history use 24-hour time inputs without AM/PM', function (): void {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertSee('initIndonesianTimePicker', false);
    $createResponse->assertSee('time_24hr: true', false);
    $createResponse->assertSee('placeholder="HH:MM"', false);
    $createResponse->assertDontSee('type="time"', false);

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 990011',
        'pickup_date' => '15/12/2026',
        'pickup_time' => '02:30 PM',
        'histories' => [
            [
                'date' => '15/12/2026',
                'time' => '17.45',
                'status' => 'accepted',
                'remarks' => 'Diterima',
            ],
        ],
    ])->assertRedirect();

    /** @var Shipment $shipment */
    $shipment = Shipment::query()->where('tracking_key', 'FN2000990011')->firstOrFail();
    /** @var ShipmentHistory $history */
    $history = $shipment->histories()->firstOrFail();

    expect($shipment->pickup_time)->toBe('14:30')
        ->and(Carbon::parse($history->tracked_at)->format('H:i'))->toBe('17:45');

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertSee('initIndonesianTimePicker', false);
    $editResponse->assertDontSee('type="time"', false);
    $editResponse->assertSee('value="14:30"', false);
    $editResponse->assertSee('value="17:45"', false);
    $editResponse->assertSee('attachAutoSeparatorMask', false);
    $editResponse->assertSee('formatDigitsWithSeparators', false);
});

test('compact numeric pickup date and time inputs like 15122026 and 1249 normalize automatically', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 990022',
        'pickup_date' => '15122026',
        'pickup_time' => '1249',
        'histories' => [
            [
                'date' => '16122026',
                'time' => '0930',
                'status' => 'accepted',
                'remarks' => 'Auto separator test',
            ],
        ],
    ])->assertRedirect();

    /** @var Shipment $shipment */
    $shipment = Shipment::query()->where('tracking_key', 'FN2000990022')->firstOrFail();
    /** @var ShipmentHistory $history */
    $history = $shipment->histories()->firstOrFail();

    expect(Carbon::parse($shipment->pickup_date)->format('Y-m-d'))->toBe('2026-12-15')
        ->and($shipment->pickup_time)->toBe('12:49')
        ->and(Carbon::parse($history->tracked_at)->format('Y-m-d H:i'))->toBe('2026-12-16 09:30');
});

test('shipment history location input avoids address autofill hijack while saving both location and address keys', function (): void {
    $admin = User::factory()->create();

    $createResponse = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createResponse->assertOk();
    $createResponse->assertSee('[location]`', false);
    $createResponse->assertSee('placeholder="Location / Hub"', false);
    $createResponse->assertDontSee('list="history-address-options"', false);
    $createResponse->assertDontSee('Location / Hub address', false);

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 990044',
        'histories' => [
            [
                'date' => '16/12/2026',
                'time' => '15:20',
                'status' => 'in_transit',
                'remarks' => 'Tiba di hub',
                'location' => 'Hub Denpasar',
            ],
        ],
    ])->assertRedirect();

    /** @var Shipment $shipment */
    $shipment = Shipment::query()->where('tracking_key', 'FN2000990044')->firstOrFail();
    /** @var ShipmentHistory $history */
    $history = $shipment->histories()->firstOrFail();

    expect($history->location)->toBe('Hub Denpasar');

    $editResponse = $this->actingAs($admin)->get(route('admin.shipments.edit', $shipment));
    $editResponse->assertOk();
    $editResponse->assertSee("name=\"existing_histories[{$history->id}][location]\"", false);
    $editResponse->assertSee('placeholder="Location / Hub"', false);

    $this->actingAs($admin)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 990044',
        'existing_histories' => [
            $history->id => [
                'date' => '16/12/2026',
                'time' => '15:30',
                'status' => 'out_for_delivery',
                'remarks' => 'Dibawa kurir',
                'location' => 'Hub Surabaya',
            ],
        ],
    ])->assertRedirect();

    expect($history->fresh()->location)->toBe('Hub Surabaya');
});

test('admin layout enables auto-capitalization attribute while public tracking does not', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)->get(route('admin.shipments.create'))
        ->assertOk()
        ->assertSee('data-admin-auto-capitalize="true"', false);

    $this->actingAs($admin)->get(route('admin.shippers.create'))
        ->assertOk()
        ->assertSee('data-admin-auto-capitalize="true"', false);

    $this->get(route('tracking'))
        ->assertOk()
        ->assertDontSee('data-admin-auto-capitalize="true"', false);
});

test('public terms and conditions page renders all sections and appears right after services in navigation', function (): void {
    $response = $this->get(route('terms'));

    $response->assertOk();
    $response->assertSee('FIN Express Terms and Conditions');
    $response->assertSeeInOrder(['Services', 'Terms & Conditions', 'Coverage', 'Tracking', 'Contact']);
    $response->assertSee('Customs, Export, and Import');
    $response->assertSee('Unacceptable Shipments');
    $response->assertSee('Shipping Charges & Billing');
    $response->assertSee('Air: (Length × Width × Height in cm) ÷ 5,000');
    $response->assertSee('Land: (Length × Width × Height in cm) ÷ 4,000');
    $response->assertSee('IDR 1,000,000');
    $response->assertSee('fourteen (14) days');
    $response->assertSee('Warsaw Convention');
    $response->assertSee('Severability');

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee(route('terms'));

    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('admin.shipments.create'))
        ->assertOk()
        ->assertSee('aria-label="Halaman Utama FIN Express"', false)
        ->assertSee('href="'.route('home').'"', false);
});
