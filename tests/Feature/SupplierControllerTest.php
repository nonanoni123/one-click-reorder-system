<?php

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

$actor = fn () => User::factory()->create();

// --- Access control ---

test('unauthenticated user cannot access suppliers index', function () {
    $this->get(route('suppliers.index'))->assertRedirect(route('login'));
});

test('authenticated user can access suppliers index', function () use ($actor) {
    $this->actingAs($actor())->get(route('suppliers.index'))->assertSuccessful();
});

// --- Store ---

test('valid supplier is stored and redirects with flash', function () use ($actor) {
    $this->actingAs($actor())
        ->post(route('suppliers.store'), [
            'name' => 'Toko Maju',
            'whatsapp_number' => '6281234567890',
            'address' => 'Jl. Raya No. 1',
        ])
        ->assertRedirect(route('suppliers.index'))
        ->assertSessionHas('success');

    expect(Supplier::where('whatsapp_number', '6281234567890')->exists())->toBeTrue();
});

test('store fails when name is missing', function () use ($actor) {
    $this->actingAs($actor())
        ->post(route('suppliers.store'), ['whatsapp_number' => '6281234567890'])
        ->assertSessionHasErrors('name');
});

test('store fails when whatsapp_number has letters', function () use ($actor) {
    $this->actingAs($actor())
        ->post(route('suppliers.store'), ['name' => 'Toko', 'whatsapp_number' => '0812abc123'])
        ->assertSessionHasErrors('whatsapp_number');
});

test('store fails when whatsapp_number is too short', function () use ($actor) {
    $this->actingAs($actor())
        ->post(route('suppliers.store'), ['name' => 'Toko', 'whatsapp_number' => '123456789'])
        ->assertSessionHasErrors('whatsapp_number');
});

test('store fails when whatsapp_number is not unique', function () use ($actor) {
    Supplier::factory()->create(['whatsapp_number' => '6281234567890']);

    $this->actingAs($actor())
        ->post(route('suppliers.store'), ['name' => 'Toko Lain', 'whatsapp_number' => '6281234567890'])
        ->assertSessionHasErrors('whatsapp_number');
});

// --- Update ---

test('update changes supplier data and flashes success', function () use ($actor) {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281111111111']);

    $this->actingAs($actor())
        ->put(route('suppliers.update', $supplier), [
            'name' => 'Nama Baru',
            'whatsapp_number' => '6282222222222',
        ])
        ->assertRedirect(route('suppliers.index'))
        ->assertSessionHas('success');

    expect($supplier->fresh()->name)->toBe('Nama Baru');
});

test('update allows saving the same whatsapp_number for the same supplier', function () use ($actor) {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281111111111']);

    $this->actingAs($actor())
        ->put(route('suppliers.update', $supplier), [
            'name' => 'Nama Diperbarui',
            'whatsapp_number' => '6281111111111',
        ])
        ->assertRedirect(route('suppliers.index'));
});

test('update fails when whatsapp_number is taken by another supplier', function () use ($actor) {
    Supplier::factory()->create(['whatsapp_number' => '6289999999999']);
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281111111111']);

    $this->actingAs($actor())
        ->put(route('suppliers.update', $supplier), [
            'name' => 'Toko',
            'whatsapp_number' => '6289999999999',
        ])
        ->assertSessionHasErrors('whatsapp_number');
});

// --- Destroy ---

test('supplier is soft deleted on destroy', function () use ($actor) {
    $supplier = Supplier::factory()->create();

    $this->actingAs($actor())
        ->delete(route('suppliers.destroy', $supplier))
        ->assertRedirect(route('suppliers.index'))
        ->assertSessionHas('success');

    expect(Supplier::withTrashed()->find($supplier->id)->deleted_at)->not->toBeNull();
    expect(Supplier::find($supplier->id))->toBeNull();
});
