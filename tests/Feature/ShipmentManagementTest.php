<?php

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    if (!Schema::hasTable('shipments')) {
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_wp_post_id')->nullable();
            $table->string('tracking_number', 60)->unique();
            $table->string('tracking_key', 60)->unique();
            $table->string('service_type', 20)->nullable();
            $table->string('shipment_category', 80)->nullable();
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

    if (!Schema::hasTable('shipment_histories')) {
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

test('authenticated user can create a shipment with history', function (): void {
    $this->travelTo(now()->setDate(2026, 12, 11)->setTime(10, 0));
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 998877',
        'service_type' => 'BEST',
        'current_status' => 'accepted',
        'sender_name' => 'PT Bali Express',
        'receiver_name' => 'John Doe',
        'sender_city' => 'Denpasar',
        'receiver_city' => 'Jakarta',
        'show_shipper_info' => '1',
        'show_receiver_info' => '1',
        'show_shipment_info' => '1',
        'histories' => [
            [
                'date' => '2026-12-07',
                'time' => '10:30',
                'status' => 'accepted',
                'remarks' => 'Package accepted at Denpasar Hub',
                'address' => 'Denpasar',
            ],
        ],
    ]);

    $shipment = Shipment::where('tracking_key', 'FN2000998877')->first();
    expect($shipment)->not->toBeNull();
    expect($shipment->tracking_number)->toBe('FN-2000 998877');
    expect($shipment->histories)->toHaveCount(1);
    $response->assertRedirect(route('admin.shipments.edit', $shipment));
});

test('duplicate tracking number is rejected when updating shipment', function (): void {
    $user = User::factory()->create();

    Shipment::create([
        'tracking_number' => 'FN-2000 12345',
        'tracking_key' => 'FN200012345',
        'current_status' => 'accepted',
    ]);

    $otherShipment = Shipment::create([
        'tracking_number' => 'FN-2000 54321',
        'tracking_key' => 'FN200054321',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($user)->put(route('admin.shipments.update', $otherShipment), [
        'tracking_number' => 'FN-2000 12345',
        'current_status' => 'accepted',
    ]);

    $response->assertSessionHasErrors('tracking_number');
});

test('required fields are validated when creating shipment', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.shipments.store'), []);

    $response->assertSessionHasErrors(['tracking_number']);
});

test('authenticated user can add shipment history', function (): void {
    $user = User::factory()->create();
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 55555',
        'tracking_key' => 'FN200055555',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($user)->post(route('admin.shipments.histories.store', $shipment), [
        'status' => 'in_transit',
        'location' => 'Surabaya Hub',
        'description' => 'In transit to Jakarta',
        'tracked_at' => '2026-12-07 14:00:00',
    ]);

    $response->assertRedirect();
    expect($shipment->fresh()->current_status)->toBe('in_transit');
    expect($shipment->histories()->count())->toBe(1);
});

test('authenticated user can edit and update a shipment', function (): void {
    $user = User::factory()->create();
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 77777',
        'tracking_key' => 'FN200077777',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($user)->put(route('admin.shipments.update', $shipment), [
        'tracking_number' => 'FN-2000 77777',
        'service_type' => 'ANTRE',
        'current_status' => 'delivered',
        'receiver_city' => 'Bandung',
    ]);

    $response->assertRedirect();
    expect($shipment->fresh()->current_status)->toBe('delivered');
    expect($shipment->fresh()->receiver_city)->toBe('Bandung');
});

test('authenticated user can delete a shipment', function (): void {
    $user = User::factory()->create();
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 88888',
        'tracking_key' => 'FN200088888',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($user)->delete(route('admin.shipments.destroy', $shipment));

    $response->assertRedirect(route('admin.shipments.index'));
    expect(Shipment::find($shipment->id))->toBeNull();
});

test('authenticated user can search shipments by tracking number', function (): void {
    $user = User::factory()->create();
    Shipment::create([
        'tracking_number' => 'FN-2000 11111',
        'tracking_key' => 'FN200011111',
        'current_status' => 'accepted',
    ]);
    Shipment::create([
        'tracking_number' => 'FN-2000 99999',
        'tracking_key' => 'FN200099999',
        'current_status' => 'delivered',
    ]);

    $response = $this->actingAs($user)->get(route('admin.shipments.index', ['search' => '11111']));

    $response->assertOk();
    $response->assertSee('FN-2000 11111');
    $response->assertDontSee('FN-2000 99999');
});

test('authenticated user can view shipment detail page', function (): void {
    $user = User::factory()->create();
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 22222',
        'tracking_key' => 'FN200022222',
        'sender_name' => 'Bali Sender',
        'receiver_name' => 'Jakarta Receiver',
        'current_status' => 'in_transit',
    ]);

    $response = $this->actingAs($user)->get(route('admin.shipments.show', $shipment));

    $response->assertOk();
    $response->assertSee('FN-2000 22222');
    $response->assertSee('Bali Sender');
    $response->assertSee('Jakarta Receiver');
});

test('public tracking hides sender, courier, type of shipment, mode, and qty/weight fields while showing core route and receiver', function (): void {
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 33333',
        'tracking_key' => 'FN200033333',
        'sender_name' => 'Hidden Shipper',
        'receiver_name' => 'Visible Receiver',
        'courier_name' => 'Secret Courier',
        'type_of_shipment' => 'Secret Type',
        'freight_mode' => 'Secret Mode',
        'quantity' => 7,
        'weight' => 12.5,
        'package_description' => 'Document',
        'current_status' => 'in_transit',
        'show_shipper_info' => false,
        'show_receiver_info' => true,
        'show_shipment_info' => true,
    ]);

    $response = $this->get(route('tracking', ['resi' => 'FN-2000 33333']));

    $response->assertOk();
    $response->assertSee('FN-2000 33333');
    $response->assertSee('Visible Receiver');
    $response->assertSee('Document');
    $response->assertDontSee('Hidden Shipper');
    $response->assertDontSee('Secret Courier');
    $response->assertDontSee('Secret Type');
    $response->assertDontSee('Secret Mode');
    $response->assertDontSee('QTY &amp; Weight', false);
    $response->assertDontSee('Type of Shipment');
});

test('public tracking shows not found message for invalid tracking number', function (): void {
    $response = $this->get(route('tracking', ['resi' => 'FN-NOT-FOUND']));

    $response->assertOk();
    $response->assertSee('Not Found');
});

test('normalized tracking_key prevents duplicate resi with different spacing or casing on update', function (): void {
    $user = User::factory()->create();

    Shipment::create([
        'tracking_number' => 'FN-2000 12345',
        'tracking_key' => 'FN200012345',
        'current_status' => 'accepted',
    ]);

    $otherShipment = Shipment::create([
        'tracking_number' => 'FN-2000 54321',
        'tracking_key' => 'FN200054321',
        'current_status' => 'accepted',
    ]);

    $response = $this->actingAs($user)->put(route('admin.shipments.update', $otherShipment), [
        'tracking_number' => 'fn200012345',
        'current_status' => 'accepted',
    ]);

    $response->assertSessionHasErrors('tracking_key');
});

test('public tracking search is case-insensitive and space-insensitive', function (): void {
    Shipment::create([
        'tracking_number' => 'FN-2000 44444',
        'tracking_key' => 'FN200044444',
        'current_status' => 'returned',
    ]);

    $response = $this->get(route('tracking', ['resi' => 'fn200044444']));

    $response->assertOk();
    $response->assertSee('FN-2000 44444');
});

test('public tracking handles empty search gracefully', function (): void {
    $response = $this->get(route('tracking'));

    $response->assertOk();
    $response->assertSee('Enter Tracking Number');
    $response->assertDontSee('Not Found');
});

test('public tracking displays receiver name and address without leaking phone email or sender address', function (): void {
    Shipment::create([
        'tracking_number' => 'FN-2000 66666',
        'tracking_key' => 'FN200066666',
        'sender_name' => 'PT Rahasia',
        'sender_phone' => '081999888777',
        'sender_email' => 'secret-sender@example.com',
        'sender_address' => 'Jl. Rahasia No. 99',
        'receiver_name' => 'Budi Santoso',
        'receiver_contact_person' => 'Siti Aminah',
        'receiver_phone' => '081222333444',
        'receiver_email' => 'secret-receiver@example.com',
        'receiver_address' => 'Jl. Pribadi No. 10',
        'current_status' => 'in_transit',
        'show_shipper_info' => true,
        'show_receiver_info' => true,
    ]);

    $response = $this->get(route('tracking', ['resi' => 'FN-2000 66666']));

    $response->assertOk();
    $response->assertSee('Budi Santoso');
    $response->assertSee('Siti Aminah');
    $response->assertSee('Jl. Pribadi No. 10');
    $response->assertSee('font-bold text-fin-charcoal break-words">Budi Santoso', false);
    $response->assertSee('font-normal text-slate-600 leading-relaxed break-words">Jl. Pribadi No. 10', false);
    $response->assertDontSee('081999888777');
    $response->assertDontSee('secret-sender@example.com');
    $response->assertDontSee('Jl. Rahasia No. 99');
    $response->assertDontSee('081222333444');
    $response->assertDontSee('secret-receiver@example.com');
});

test('public tracking displays histories in descending chronological order', function (): void {
    $shipment = Shipment::create([
        'tracking_number' => 'FN-2000 10101',
        'tracking_key' => 'FN200010101',
        'service_type' => 'WORLDWIDE',
        'current_status' => 'in_transit',
    ]);

    $shipment->histories()->create([
        'status' => 'accepted',
        'location' => 'Denpasar',
        'tracked_at' => '2026-12-06 09:00:00',
    ]);
    $shipment->histories()->create([
        'status' => 'in_transit',
        'location' => 'Jakarta',
        'tracked_at' => '2026-12-07 11:00:00',
    ]);

    $response = $this->get(route('tracking', ['resi' => 'FN-2000 10101']));

    $response->assertOk();
    $response->assertSeeInOrder(['Jakarta', 'Denpasar']);
});

test('dashboard cards synchronize with latest shipment histories and sum to total shipments', function (): void {
    if (!Schema::hasTable('shipment_categories')) {
        Schema::create('shipment_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    $user = User::factory()->create();

    // 1. Stale current_status = 'delivered', but latest history is 'trucking' (should count under Dalam Perjalanan)
    $truckingShipment = Shipment::create([
        'tracking_number' => 'FN-2000 30001',
        'tracking_key' => 'FN200030001',
        'current_status' => 'delivered',
    ]);
    $truckingShipment->histories()->create([
        'status' => 'trucking',
        'tracked_at' => '2026-12-10 10:00:00',
    ]);

    // 2. Stale current_status = 'in_transit', but latest history is 'delivered' (should count under Terkirim)
    $deliveredShipment = Shipment::create([
        'tracking_number' => 'FN-2000 30002',
        'tracking_key' => 'FN200030002',
        'current_status' => 'in_transit',
    ]);
    $deliveredShipment->histories()->create([
        'status' => 'delivered',
        'tracked_at' => '2026-12-10 12:00:00',
    ]);

    // 3. 'processed' with history (should count under Dalam Perjalanan)
    $processedShipment = Shipment::create([
        'tracking_number' => 'FN-2000 30003',
        'tracking_key' => 'FN200030003',
        'current_status' => 'processed',
    ]);
    $processedShipment->histories()->create([
        'status' => 'processed',
        'tracked_at' => '2026-12-10 13:00:00',
    ]);

    // 4. 'expired' and empty status without history (should count under Pending / Lainnya so total = 2 + 1 + 2 = 5)
    Shipment::create([
        'tracking_number' => 'FN-2000 30004',
        'tracking_key' => 'FN200030004',
        'current_status' => 'expired',
    ]);
    Shipment::create([
        'tracking_number' => 'FN-2000 30005',
        'tracking_key' => 'FN200030005',
        'current_status' => '',
    ]);

    $counts = Shipment::dashboardStatusCounts();

    expect($counts['total'])->toBe(5)
        ->and($counts['in_transit'])->toBe(2)
        ->and($counts['delivered'])->toBe(1)
        ->and($counts['pending'])->toBe(2)
        ->and($counts['in_transit'] + $counts['delivered'] + $counts['pending'])->toBe($counts['total']);

    $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
    $dashboardResponse->assertOk();
    $dashboardResponse->assertSee('Pending / Lainnya');

    // Status filter on dashboard also matches effective latest history status ('delivered' returns FN-2000 30002, not FN-2000 30001)
    $filtered = $this->actingAs($user)->get(route('dashboard', ['status' => 'delivered']));
    $filtered->assertOk();
    $filtered->assertSee('FN-2000 30002');
    $filtered->assertDontSee('FN-2000 30001');
});

test('dashboard and shipments index tables display Service and Shipment Categories columns in fit table', function (): void {
    if (! Schema::hasTable('shipment_categories')) {
        Schema::create('shipment_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    $user = User::factory()->create();

    Shipment::create([
        'tracking_number' => 'FN 2000 260099',
        'tracking_key' => 'FN2000260099',
        'service_type' => 'Next Day Air',
        'shipment_category' => 'International Priority',
        'sender_name' => 'PT Bali Express',
        'receiver_name' => 'Tokyo Corp',
        'sender_city' => 'Denpasar',
        'receiver_city' => 'Tokyo',
        'courier_name' => 'Made',
        'current_status' => 'in_transit',
    ]);

    foreach ([route('dashboard'), route('admin.shipments.index')] as $url) {
        $response = $this->actingAs($user)->get($url);

        $response->assertOk();
        $response->assertSee('Service');
        $response->assertSee('Shipment Categories');
        $response->assertSee('Next Day Air');
        $response->assertSee('International Priority');
        $response->assertSee('table-fixed', false);
        $response->assertDontSee('overflow-x-auto', false);
    }
});
