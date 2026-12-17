<?php

use App\Models\Receiver;
use App\Models\User;

test('authenticated user can view and search receivers', function (): void {
    $user = User::factory()->create();

    Receiver::create([
        'name' => 'PT Jakarta Maju',
        'phone' => '081111222333',
        'email' => 'jakarta@example.com',
        'address' => 'Jl. Sudirman, Jakarta',
    ]);

    Receiver::create([
        'name' => 'CV Surabaya Jaya',
        'phone' => '089999888777',
        'email' => 'surabaya@example.com',
        'address' => 'Jl. Tunjungan, Surabaya',
    ]);

    $response = $this->actingAs($user)->get(route('admin.receivers.index', ['search' => 'Jakarta']));

    $response->assertOk();
    $response->assertSee('PT Jakarta Maju');
    $response->assertDontSee('CV Surabaya Jaya');
});

test('authenticated user can create a receiver', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.receivers.store'), [
        'name' => 'John Doe',
        'phone' => '081234567890',
        'email' => 'john@example.com',
        'address' => 'Jl. Thamrin No. 1, Jakarta',
    ]);

    $response->assertRedirect(route('admin.receivers.index'));
    expect(Receiver::where('phone', '081234567890')->exists())->toBeTrue();
});

test('duplicate receiver phone is rejected', function (): void {
    $user = User::factory()->create();

    Receiver::create([
        'name' => 'Existing Receiver',
        'phone' => '081234567890',
        'address' => 'Jakarta',
    ]);

    $response = $this->actingAs($user)->post(route('admin.receivers.store'), [
        'name' => 'Another Receiver',
        'phone' => '081234567890',
        'address' => 'Bandung',
    ]);

    $response->assertSessionHasErrors('phone');
});

test('required receiver fields are validated', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.receivers.store'), []);

    $response->assertSessionHasErrors(['name', 'phone', 'address']);
});

test('authenticated user can update a receiver', function (): void {
    $user = User::factory()->create();
    $receiver = Receiver::create([
        'name' => 'Old Receiver',
        'phone' => '0812345000',
        'address' => 'Old Address',
    ]);

    $response = $this->actingAs($user)->put(route('admin.receivers.update', $receiver), [
        'name' => 'New Receiver',
        'phone' => '0812345000',
        'email' => 'new@example.com',
        'address' => 'New Address',
    ]);

    $response->assertRedirect(route('admin.receivers.index'));
    expect($receiver->fresh()->name)->toBe('New Receiver');
});

test('authenticated user can delete a receiver', function (): void {
    $user = User::factory()->create();
    $receiver = Receiver::create([
        'name' => 'Delete Me',
        'phone' => '0812345999',
        'address' => 'Jakarta',
    ]);

    $response = $this->actingAs($user)->delete(route('admin.receivers.destroy', $receiver));

    $response->assertRedirect(route('admin.receivers.index'));
    expect(Receiver::find($receiver->id))->toBeNull();
});

test('admin can search receivers by name, contact person, phone, or email for autofill', function () {
    $user = User::factory()->create();

    Receiver::create([
        'name' => 'Hotel Mulia Senayan',
        'contact_person' => 'Dewi Lestari',
        'phone' => '08984740123',
        'email' => 'dewi@mulia.test',
        'address' => 'Jakarta',
    ]);

    $this->actingAs($user)
        ->getJson(route('admin.receivers.search', ['q' => 'Dewi']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment([
            'name' => 'Hotel Mulia Senayan',
            'contact_person' => 'Dewi Lestari',
        ]);
});
