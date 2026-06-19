<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

// Named differently from the helper in SaleControllerTest to avoid global function collision
function reportProduct(float $price, int $stock = 0): Product
{
    return Product::factory()
        ->for(Supplier::factory()->create())
        ->create(['price' => $price, 'stock_quantity' => $stock, 'minimum_stock' => 5]);
}

function recordSaleItem(Product $product, int $quantity, float $unitPrice): void
{
    $sale = Sale::factory()->for(User::factory()->create())->create(['total_amount' => $quantity * $unitPrice]);
    SaleItem::factory()->for($sale)->for($product)->create([
        'quantity' => $quantity,
        'unit_price' => $unitPrice,
    ]);
}

// --- Access control ---

test('unauthenticated user cannot access reports', function () {
    $this->get(route('reports.index'))->assertRedirect(route('login'));
});

test('authenticated user can access reports page', function () {
    $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'))
        ->assertSuccessful();
});

// --- Sales performance aggregation ---

test('report shows correct total revenue for a single product', function () {
    $product = reportProduct(price: 50000.00);
    recordSaleItem($product, quantity: 3, unitPrice: 50000.00);
    recordSaleItem($product, quantity: 2, unitPrice: 50000.00);
    // Expected: (3 + 2) * 50000 = 250000

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    $response->assertSuccessful();

    $salesReport = $response->viewData('salesReport');
    expect((float) $salesReport->first()->total_revenue)->toBe(250000.00);
});

test('report aggregates total quantity sold correctly across multiple transactions', function () {
    $product = reportProduct(price: 10000.00);
    recordSaleItem($product, quantity: 4, unitPrice: 10000.00);
    recordSaleItem($product, quantity: 6, unitPrice: 10000.00);

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    $salesReport = $response->viewData('salesReport');
    expect((int) $salesReport->first()->total_quantity_sold)->toBe(10);
});

test('total revenue uses historical unit_price snapshot not current product price', function () {
    $product = reportProduct(price: 99000.00);
    // Sale was made at old price of 50000
    recordSaleItem($product, quantity: 2, unitPrice: 50000.00);
    // Product price updated after the sale — must not affect the report
    $product->update(['price' => 99000.00]);

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    $salesReport = $response->viewData('salesReport');
    // Revenue must be 2 * 50000 = 100000, not 2 * 99000 = 198000
    expect((float) $salesReport->first()->total_revenue)->toBe(100000.00);
});

test('sales report groups by product so two products appear as two rows', function () {
    $productA = reportProduct(price: 10000.00);
    $productB = reportProduct(price: 20000.00);
    recordSaleItem($productA, quantity: 1, unitPrice: 10000.00);
    recordSaleItem($productB, quantity: 1, unitPrice: 20000.00);

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    expect($response->viewData('salesReport'))->toHaveCount(2);
});

test('total revenue passed to view equals sum of all sale_items revenue', function () {
    $productA = reportProduct(price: 10000.00);
    $productB = reportProduct(price: 30000.00);
    recordSaleItem($productA, quantity: 5, unitPrice: 10000.00); // 50000
    recordSaleItem($productB, quantity: 3, unitPrice: 30000.00); // 90000

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    expect((float) $response->viewData('totalRevenue'))->toBe(140000.00);
});

// --- Inventory valuation aggregation ---

test('inventory valuation asset_value equals stock multiplied by price per product', function () {
    reportProduct(price: 25000.00, stock: 40); // asset = 1000000

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    $inventoryItems = $response->viewData('inventoryItems');
    expect((float) $inventoryItems->first()->asset_value)->toBe(1000000.00);
});

test('total inventory value equals sum of all product asset values', function () {
    reportProduct(price: 10000.00, stock: 100); // 1000000
    reportProduct(price: 50000.00, stock: 20);  // 1000000

    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    expect((float) $response->viewData('totalInventoryValue'))->toBe(2000000.00);
});

test('report returns zero total inventory value when no products exist', function () {
    $response = $this->actingAs(User::factory()->owner()->create())
        ->get(route('reports.index'));

    expect((float) $response->viewData('totalInventoryValue'))->toBe(0.0);
});
