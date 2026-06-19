<?php

use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

$actor = fn () => User::factory()->create();

function validProductPayload(int $supplierId): array
{
    return [
        'supplier_id' => $supplierId,
        'sku' => 'PRD-001',
        'name' => 'Minyak Goreng',
        'price' => 25000,
        'stock_quantity' => 100,
        'minimum_stock' => 10,
    ];
}

// --- Access control ---

test('unauthenticated user cannot access products index', function () {
    $this->get(route('products.index'))->assertRedirect(route('login'));
});

test('authenticated user can access products index', function () use ($actor) {
    $this->actingAs($actor())->get(route('products.index'))->assertSuccessful();
});

// --- Store ---

test('valid product is stored and redirects with flash', function () use ($actor) {
    $supplier = Supplier::factory()->create();

    $this->actingAs($actor())
        ->post(route('products.store'), validProductPayload($supplier->id))
        ->assertRedirect(route('products.index'))
        ->assertSessionHas('success');

    expect(Product::where('sku', 'PRD-001')->exists())->toBeTrue();
});

test('store fails when sku is missing', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $payload = validProductPayload($supplier->id);
    unset($payload['sku']);

    $this->actingAs($actor())
        ->post(route('products.store'), $payload)
        ->assertSessionHasErrors('sku');
});

test('store fails when sku is not unique', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    Product::factory()->for($supplier)->create(['sku' => 'PRD-001']);

    $this->actingAs($actor())
        ->post(route('products.store'), validProductPayload($supplier->id))
        ->assertSessionHasErrors('sku');
});

test('store fails when supplier does not exist', function () use ($actor) {
    $payload = validProductPayload(supplierId: 99999);

    $this->actingAs($actor())
        ->post(route('products.store'), $payload)
        ->assertSessionHasErrors('supplier_id');
});

test('store fails when price is negative', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $payload = validProductPayload($supplier->id);
    $payload['price'] = -1;

    $this->actingAs($actor())
        ->post(route('products.store'), $payload)
        ->assertSessionHasErrors('price');
});

test('store fails when stock_quantity is negative', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $payload = validProductPayload($supplier->id);
    $payload['stock_quantity'] = -5;

    $this->actingAs($actor())
        ->post(route('products.store'), $payload)
        ->assertSessionHasErrors('stock_quantity');
});

// --- Update ---

test('update saves new data and flashes success', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create(['sku' => 'OLD-001']);

    $payload = validProductPayload($supplier->id);
    $payload['sku'] = 'NEW-001';

    $this->actingAs($actor())
        ->put(route('products.update', $product), $payload)
        ->assertRedirect(route('products.index'))
        ->assertSessionHas('success');

    expect($product->fresh()->sku)->toBe('NEW-001');
});

test('update allows saving the same sku for the same product', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create(['sku' => 'PRD-001']);

    $this->actingAs($actor())
        ->put(route('products.update', $product), validProductPayload($supplier->id))
        ->assertRedirect(route('products.index'));
});

test('update fails when sku is taken by another product', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    Product::factory()->for($supplier)->create(['sku' => 'PRD-001']);
    $product = Product::factory()->for($supplier)->create(['sku' => 'PRD-002']);

    $payload = validProductPayload($supplier->id);

    $this->actingAs($actor())
        ->put(route('products.update', $product), $payload)
        ->assertSessionHasErrors('sku');
});

// --- Destroy ---

test('product is soft deleted on destroy', function () use ($actor) {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create();

    $this->actingAs($actor())
        ->delete(route('products.destroy', $product))
        ->assertRedirect(route('products.index'))
        ->assertSessionHas('success');

    expect(Product::withTrashed()->find($product->id)->deleted_at)->not->toBeNull();
    expect(Product::find($product->id))->toBeNull();
});
