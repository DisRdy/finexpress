<?php

use App\Models\Shipment;
use App\Models\ShipmentCounter;
use App\Models\User;
use App\Services\TrackingNumberGenerator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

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

test('in 2026 create shipment uses manual tracking number input without touching counters', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2026, 12, 14)->setTime(9, 0));
    $admin = User::factory()->create();

    $createPage = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createPage->assertOk();
    $createPage->assertSee('name="tracking_number"', false);
    $createPage->assertDontSee('FN 2000 260001');
    $createPage->assertSee('aktif mulai tahun 2027');

    // Manual tracking number is required in 2026
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ])->assertSessionHasErrors('tracking_number');

    $response = $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 123456',
        'service_type' => 'BEST',
        'current_status' => 'accepted',
        'sender_name' => 'PT Manual',
    ]);

    $shipment = Shipment::query()->first();
    expect($shipment)->not->toBeNull()
        ->and($shipment->tracking_number)->toBe('FN-2000 123456')
        ->and($shipment->tracking_key)->toBe('FN2000123456');
    expect(ShipmentCounter::count())->toBe(0);
    $response->assertRedirect(route('admin.shipments.edit', $shipment));

    // Duplicate manual number is rejected
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 123456',
        'current_status' => 'accepted',
    ])->assertSessionHasErrors('tracking_number');
});

test('first shipment in 2027 gets FN 2000 270001 and next gets FN 2000 270002', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 2)->setTime(9, 0));
    $admin = User::factory()->create();

    $createPage = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createPage->assertOk();
    $createPage->assertSee('FN 2000 270001');
    $createPage->assertSee('readonly', false);
    expect(ShipmentCounter::count())->toBe(0);

    $firstResponse = $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'service_type' => 'BEST',
        'current_status' => 'accepted',
        'sender_name' => 'PT Satu',
    ]);

    $firstShipment = Shipment::query()->first();
    expect($firstShipment)->not->toBeNull();
    expect($firstShipment->tracking_number)->toBe('FN 2000 270001');
    expect($firstShipment->tracking_key)->toBe('FN2000270001');
    $firstResponse->assertRedirect(route('admin.shipments.edit', $firstShipment));
    $firstResponse->assertSessionHas('allocated_tracking_number', 'FN 2000 270001');

    $nextPreview = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $nextPreview->assertOk();
    $nextPreview->assertSee('FN 2000 270002');
    expect(ShipmentCounter::where('year', 2027)->value('last_number'))->toBe(1);

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'service_type' => 'BEST',
        'current_status' => 'accepted',
        'sender_name' => 'PT Dua',
    ]);

    $secondShipment = Shipment::query()->orderByDesc('id')->first();
    expect($secondShipment->tracking_number)->toBe('FN 2000 270002');
    expect(ShipmentCounter::where('year', 2027)->value('last_number'))->toBe(2);
});

test('all service categories share a single global sequence per year in 2027', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 6, 15)->setTime(14, 0));
    $admin = User::factory()->create();

    foreach (['ANTRE', 'BEST', 'LAGAS', 'WORLDWIDE'] as $service) {
        $this->actingAs($admin)->post(route('admin.shipments.store'), [
            'service_type' => $service,
            'current_status' => 'accepted',
        ])->assertRedirect();
    }

    $numbers = Shipment::query()->orderBy('id')->pluck('tracking_number')->all();
    expect($numbers)->toBe([
        'FN 2000 270001',
        'FN 2000 270002',
        'FN 2000 270003',
        'FN 2000 270004',
    ]);
});

test('year change from 2026 manual mode to 2027 auto mode starts counter at 270001 using Asia/Makassar timezone', function (): void {
    expect(config('app.timezone'))->toBe('Asia/Makassar');

    $admin = User::factory()->create();

    $this->travelTo(now('Asia/Makassar')->setDate(2026, 12, 31)->setTime(23, 59));
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN-2000 990001',
        'current_status' => 'accepted',
    ])->assertRedirect();
    expect(ShipmentCounter::where('year', 2026)->first())->toBeNull();

    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 1)->setTime(0, 1));
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ])->assertRedirect();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ])->assertRedirect();

    $numbers = Shipment::query()->orderBy('id')->pluck('tracking_number')->all();
    expect($numbers)->toBe([
        'FN-2000 990001',
        'FN 2000 270001',
        'FN 2000 270002',
    ]);
    expect(ShipmentCounter::where('year', 2027)->value('last_number'))->toBe(2);
});

test('two admins opening add shipment simultaneously and saving do not receive duplicate numbers', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 11)->setTime(11, 0));
    $adminA = User::factory()->create();
    $adminB = User::factory()->create();

    // Both admins open Create Shipment at the same time and see the same preview FN 2000 270001
    $this->actingAs($adminA)->get(route('admin.shipments.create'))->assertSee('FN 2000 270001');
    $this->actingAs($adminB)->get(route('admin.shipments.create'))->assertSee('FN 2000 270001');

    // Admin A submits first, Admin B submits immediately after (even if frontend tries to send preview value)
    $this->actingAs($adminA)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN 2000 270001',
        'current_status' => 'accepted',
    ])->assertRedirect();

    $this->actingAs($adminB)->post(route('admin.shipments.store'), [
        'tracking_number' => 'FN 2000 270001',
        'current_status' => 'accepted',
    ])->assertRedirect();

    $numbers = Shipment::query()->orderBy('id')->pluck('tracking_number')->all();
    expect($numbers)->toBe([
        'FN 2000 270001',
        'FN 2000 270002',
    ]);
});

test('failed store or rolled-back transaction does not consume counter number', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 11)->setTime(12, 0));
    $admin = User::factory()->create();
    $generator = app(TrackingNumberGenerator::class);

    // 1. Validation failure does not touch counter
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'sender_email' => 'not-an-email',
    ])->assertSessionHasErrors('sender_email');
    expect(ShipmentCounter::where('year', 2027)->first())->toBeNull();

    // 2. Simulated failure inside transaction rolls back counter
    try {
        DB::transaction(function () use ($generator): void {
            $generator->allocateNextNumber(2027);
            throw new RuntimeException('Simulated DB failure');
        });
    } catch (RuntimeException) {
        // Expected rollback
    }

    expect(ShipmentCounter::where('year', 2027)->first())->toBeNull();

    // Next real save still gets 270001
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ])->assertRedirect();

    expect(Shipment::query()->first()->tracking_number)->toBe('FN 2000 270001');
});

test('admin cannot manipulate tracking number via frontend request when auto-generation is active', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 11)->setTime(13, 0));
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'tracking_number' => 'CUSTOM-HACK-9999',
        'tracking_key' => 'CUSTOMHACK9999',
        'current_status' => 'accepted',
    ])->assertRedirect();

    $shipment = Shipment::query()->first();
    expect($shipment->tracking_number)->toBe('FN 2000 270001');
    expect($shipment->tracking_key)->toBe('FN2000270001');
    expect(Shipment::where('tracking_number', 'CUSTOM-HACK-9999')->exists())->toBeFalse();
});

test('generator stops and returns clear error when sequence reaches 9999', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 11)->setTime(14, 0));
    $admin = User::factory()->create();

    ShipmentCounter::create([
        'year' => 2027,
        'last_number' => 9999,
    ]);

    $createPage = $this->actingAs($admin)->get(route('admin.shipments.create'));
    $createPage->assertOk();
    $createPage->assertSee('9999');
    $createPage->assertDontSee('2710000');

    $response = $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ]);
    $response->assertSessionHasErrors('tracking_number');
    expect(Shipment::count())->toBe(0);

    expect(fn () => app(TrackingNumberGenerator::class)->allocateNextNumber(2027))
        ->toThrow(ValidationException::class);
    expect(ShipmentCounter::where('year', 2027)->value('last_number'))->toBe(9999);
});

test('both legacy and auto-generated tracking numbers work in public tracking search', function (): void {
    $this->travelTo(now('Asia/Makassar')->setDate(2027, 1, 11)->setTime(15, 0));
    $admin = User::factory()->create();

    // Legacy resi with hyphen
    Shipment::create([
        'tracking_number' => 'FN-2000 063649',
        'tracking_key' => 'FN2000063649',
        'current_status' => 'delivered',
    ]);

    // Auto-generated resi without hyphen
    $this->actingAs($admin)->post(route('admin.shipments.store'), [
        'current_status' => 'accepted',
    ])->assertRedirect();

    $this->get(route('tracking', ['resi' => 'FN-2000 063649']))
        ->assertOk()
        ->assertSee('FN-2000 063649');

    $this->get(route('tracking', ['resi' => 'FN 2000 270001']))
        ->assertOk()
        ->assertSee('FN 2000 270001');

    $this->get(route('tracking', ['resi' => 'fn2000270001']))
        ->assertOk()
        ->assertSee('FN 2000 270001');
});
