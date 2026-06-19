<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

// --- Sales role access control ---

test('sales role can access sales index', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('sales.index'))
        ->assertSuccessful();
});

test('sales role can access sales create form', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('sales.create'))
        ->assertSuccessful();
});

test('sales role can record a sale', function () {
    $product = Product::factory()->for(Supplier::factory())->create(['stock_quantity' => 50]);

    $this->actingAs(User::factory()->sales()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 2])
        ->assertRedirect(route('sales.create'));

    expect(Sale::count())->toBe(1);
});

test('sales role is forbidden from accessing products', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('products.index'))
        ->assertForbidden();
});

test('sales role is forbidden from accessing suppliers', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('suppliers.index'))
        ->assertForbidden();
});

test('sales role is forbidden from accessing reports', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('reports.index'))
        ->assertForbidden();
});

test('sales role is forbidden from accessing user management', function () {
    $this->actingAs(User::factory()->sales()->create())
        ->get(route('users.index'))
        ->assertForbidden();
});

// --- Sales index functionality ---

test('sales index displays transaction data', function () {
    $user = User::factory()->create();
    Sale::factory()->for($user)->create(['total_amount' => 150000]);

    $this->actingAs(User::factory()->owner()->create())
        ->get(route('sales.index'))
        ->assertSuccessful()
        ->assertSee('150.000');
});

test('sales index search filters by cashier name', function () {
    $kasir = User::factory()->create(['name' => 'Icha']);
    $other = User::factory()->create(['name' => 'Budi']);
    Sale::factory()->for($kasir)->create(['total_amount' => 100000]);
    Sale::factory()->for($other)->create(['total_amount' => 200000]);

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('sales.index', ['search' => 'Icha']));

    $response->assertSuccessful();
    expect($response->viewData('sales')->total())->toBe(1);
});

test('sales index search filters by sale ID', function () {
    $user = User::factory()->create();
    $sale = Sale::factory()->for($user)->create();
    Sale::factory()->for($user)->create();

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('sales.index', ['search' => $sale->id]));

    expect($response->viewData('sales')->total())->toBe(1);
});

test('admin can access sales index', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('sales.index'))
        ->assertSuccessful();
});

test('warehouse role is forbidden from accessing sales', function () {
    $this->actingAs(User::factory()->warehouse()->create())
        ->get(route('sales.index'))
        ->assertForbidden();
});
