<?php

use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('returns reorder page when stock is below minimum', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create([
        'stock_quantity' => 5,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product))
        ->assertSuccessful();
});

test('reorder page contains supplier whatsapp number', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create([
        'stock_quantity' => 5,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product))
        ->assertSee('wa.me/6281234567890', false);
});

test('reorder page contains product name in whatsapp url', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create([
        'name' => 'MinyakGoreng',
        'stock_quantity' => 3,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product))
        ->assertSee('MinyakGoreng', false);
});

test('returns 400 when product stock is above minimum', function () {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create([
        'stock_quantity' => 50,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product))
        ->assertStatus(400);
});

test('succeeds when stock exactly equals minimum stock', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create([
        'stock_quantity' => 10,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product))
        ->assertSuccessful();
});

test('returns 404 for non-existent product', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', 99999))
        ->assertNotFound();
});

// --- Reorder History Recording ---

test('reorder action creates a history record', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create([
        'stock_quantity' => 5,
        'minimum_stock' => 10,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('products.reorder', $product));

    expect(ReorderHistory::count())->toBe(1);
    expect(ReorderHistory::first()->status)->toBe('pending');
    expect(ReorderHistory::first()->product_id)->toBe($product->id);
});

test('reorder history index is accessible', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('reorders.index'))
        ->assertSuccessful();
});

test('confirm action updates status and increments product stock', function () {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create(['stock_quantity' => 5]);
    $history = ReorderHistory::factory()->for($product)->for($supplier)->create(['status' => 'pending']);

    $this->actingAs(User::factory()->create())
        ->patch(route('reorders.confirm', $history), ['quantity_ordered' => 20])
        ->assertRedirect(route('reorders.index'))
        ->assertSessionHas('success');

    expect($history->fresh()->status)->toBe('confirmed');
    expect($history->fresh()->quantity_ordered)->toBe(20);
    expect($product->fresh()->stock_quantity)->toBe(25);
});
