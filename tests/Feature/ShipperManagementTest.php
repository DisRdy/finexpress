<?php

use App\Models\Shipper;
use App\Models\User;

test('authenticated user can view and search shippers', function (): void {
    $user = User::factory()->create();

    Shipper::create([
        'name' => 'PT Bali Express',
        'phone' => '081111222333',
        'email' => 'bali@example.com',
        'address' => 'Jl. By Pass Ngurah Rai, Kuta',
    ]);

    Shipper::create([
        'name' => 'CV Jakarta Cargo',
        'phone' => '089999888777',
        'email' => 'jakarta@example.com',
        'address' => 'Jl. Sudirman, Jakarta',
    ]);

    $response = $this->actingAs($user)->get(route('admin.shippers.index', ['search' => 'Bali']));

    $response->assertOk();
    $response->assertSee('PT Bali Express');
    $response->assertDontSee('CV Jakarta Cargo');
});

test('authenticated user can create a shipper', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.shippers.store'), [
        'name' => 'Hotel Nusa Dua',
        'phone' => '0361777888',
        'email' => 'info@nusadua.test',
        'address' => 'Kawasan ITDC Nusa Dua, Bali',
    ]);

    $response->assertRedirect(route('admin.shippers.index'));
    expect(Shipper::where('phone', '0361777888')->exists())->toBeTrue();
});

test('duplicate shipper phone is rejected', function (): void {
    $user = User::factory()->create();

    Shipper::create([
        'name' => 'Existing Shipper',
        'phone' => '081234567890',
        'address' => 'Denpasar',
    ]);

    $response = $this->actingAs($user)->post(route('admin.shippers.store'), [
        'name' => 'Another Shipper',
        'phone' => '081234567890',
        'address' => 'Kuta',
    ]);

    $response->assertSessionHasErrors('phone');
});

test('required shipper fields are validated', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.shippers.store'), []);

    $response->assertSessionHasErrors(['name', 'phone', 'address']);
});

test('authenticated user can update a shipper', function (): void {
    $user = User::factory()->create();
    $shipper = Shipper::create([
        'name' => 'Old Name',
        'phone' => '0812345000',
        'address' => 'Old Address',
    ]);

    $response = $this->actingAs($user)->put(route('admin.shippers.update', $shipper), [
        'name' => 'New Name',
        'phone' => '0812345000',
        'email' => 'new@example.com',
        'address' => 'New Address',
    ]);

    $response->assertRedirect(route('admin.shippers.index'));
    expect($shipper->fresh()->name)->toBe('New Name');
});

test('authenticated user can delete a shipper', function (): void {
    $user = User::factory()->create();
    $shipper = Shipper::create([
        'name' => 'Delete Me',
        'phone' => '0812345999',
        'address' => 'Denpasar',
    ]);

    $response = $this->actingAs($user)->delete(route('admin.shippers.destroy', $shipper));

    $response->assertRedirect(route('admin.shippers.index'));
    expect(Shipper::find($shipper->id))->toBeNull();
});

test('shipper search endpoint filters by name phone and email', function (): void {
    $user = User::factory()->create();

    Shipper::create([
        'name' => 'PT Nusa Indah',
        'contact_name' => 'Budi Santoso',
        'phone' => '081777666555',
        'email' => 'nusa@indah.test',
        'address' => 'Kuta, Bali',
    ]);

    Shipper::create([
        'name' => 'CV Bintang Timur',
        'contact_name' => 'Siti Aminah',
        'phone' => '082111222333',
        'email' => 'bintang@timur.test',
        'address' => 'Denpasar, Bali',
    ]);

    $this->actingAs($user)
        ->getJson(route('admin.shippers.search', ['q' => 'Nusa']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'PT Nusa Indah', 'contact_name' => 'Budi Santoso']);

    $this->actingAs($user)
        ->getJson(route('admin.shippers.search', ['q' => '082111']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'CV Bintang Timur']);

    $this->actingAs($user)
        ->getJson(route('admin.shippers.search', ['q' => 'nusa@indah.test']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['phone' => '081777666555']);

    $this->actingAs($user)
        ->getJson(route('admin.shippers.search', ['q' => 'Aminah']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'CV Bintang Timur', 'contact_name' => 'Siti Aminah']);
});
