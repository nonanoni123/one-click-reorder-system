<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use App\Notifications\StockCriticalNotification;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

uses(TestCase::class, LazilyRefreshDatabase::class);

function createProductForSale(int $stock, int $minimumStock = 5, float $price = 50000.00): Product
{
    return Product::factory()
        ->for(Supplier::factory()->create())
        ->create(['stock_quantity' => $stock, 'minimum_stock' => $minimumStock, 'price' => $price]);
}

test('process creates a sale record with correct total amount', function () {
    $product = createProductForSale(stock: 20, price: 30000.00);
    $user = User::factory()->create();

    $sale = app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 3], $user);

    expect($sale)->toBeInstanceOf(Sale::class);
    expect((float) $sale->total_amount)->toBe(90000.00);
});

test('process creates sale item with price snapshot', function () {
    $product = createProductForSale(stock: 20, price: 75000.00);
    $user = User::factory()->create();

    app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 2], $user);

    $item = SaleItem::first();
    expect((float) $item->unit_price)->toBe(75000.00);
    expect($item->quantity)->toBe(2);
});

test('process decrements stock by exact quantity', function () {
    $product = createProductForSale(stock: 30);
    $user = User::factory()->create();

    app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 7], $user);

    expect($product->fresh()->stock_quantity)->toBe(23);
});

test('process sends notification when stock crosses threshold', function () {
    Notification::fake();

    $product = createProductForSale(stock: 11, minimumStock: 10);
    $owner = User::factory()->owner()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create();

    app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 2], $user);

    Notification::assertSentTo([$owner, $admin], StockCriticalNotification::class);
});

test('process does not send notification when stock was already below threshold', function () {
    Notification::fake();

    $product = createProductForSale(stock: 5, minimumStock: 10);
    $user = User::factory()->create();
    User::factory()->owner()->create();

    app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 1], $user);

    Notification::assertNothingSent();
});

test('process does not send notification when stock remains above threshold', function () {
    Notification::fake();

    $product = createProductForSale(stock: 50, minimumStock: 10);
    $user = User::factory()->create();
    User::factory()->owner()->create();

    app(SaleService::class)->process(['product_id' => $product->id, 'quantity' => 5], $user);

    Notification::assertNothingSent();
});
