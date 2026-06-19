<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

function productWithStock(int $stock, float $price = 50000.00): Product
{
    return Product::factory()
        ->for(Supplier::factory()->create())
        ->create(['stock_quantity' => $stock, 'minimum_stock' => 5, 'price' => $price]);
}

test('authenticated user can access the create sale form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('sales.create'))
        ->assertSuccessful();
});

test('unauthenticated user is redirected away from create form', function () {
    $this->get(route('sales.create'))->assertRedirect();
});

test('successful sale returns redirect with flash message', function () {
    $product = productWithStock(stock: 20);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 3])
        ->assertRedirect(route('sales.create'))
        ->assertSessionHas('success');
});

test('successful sale decrements product stock by exact quantity sold', function () {
    $product = productWithStock(stock: 20);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 7]);

    expect($product->fresh()->stock_quantity)->toBe(13);
});

test('sale item captures product price at time of sale as unit price snapshot', function () {
    $product = productWithStock(stock: 20, price: 75000.00);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 2]);

    $item = SaleItem::first();
    expect((float) $item->unit_price)->toBe(75000.00);
    expect($item->quantity)->toBe(2);
});

test('sale total_amount equals unit price multiplied by quantity', function () {
    $product = productWithStock(stock: 20, price: 30000.00);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 4]);

    expect((float) Sale::first()->total_amount)->toBe(120000.00);
});

test('unit price snapshot is preserved when product price changes after sale', function () {
    $product = productWithStock(stock: 20, price: 50000.00);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 1]);

    // Simulate price change after the sale
    $product->update(['price' => 99000.00]);

    expect((float) SaleItem::first()->unit_price)->toBe(50000.00);
});

// --- Validation tests ---

test('validation fails when quantity exceeds available stock', function () {
    $product = productWithStock(stock: 5);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 10])
        ->assertSessionHasErrors('quantity');
});

test('validation failure leaves stock unchanged', function () {
    $product = productWithStock(stock: 5);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 10]);

    expect($product->fresh()->stock_quantity)->toBe(5);
    expect(Sale::count())->toBe(0);
});

test('validation fails for non-existent product', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => 99999, 'quantity' => 1])
        ->assertSessionHasErrors('product_id');
});

test('validation fails when quantity is zero', function () {
    $product = productWithStock(stock: 10);

    $this->actingAs(User::factory()->create())
        ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 0])
        ->assertSessionHasErrors('quantity');
});

// --- Transaction rollback test ---

test('database transaction rolls back entirely if an exception occurs mid-process', function () {
    $this->withoutExceptionHandling();

    $product = productWithStock(stock: 10);
    $user = User::factory()->create();
    $initialStock = $product->stock_quantity;

    // Bind a broken variant of SaleService that throws after Sale creation
    app()->bind(SaleService::class, fn () => new class extends SaleService
    {
        public function __construct() {}

        public function process(array $data, User $user): Sale
        {
            return DB::transaction(function () use ($user) {
                Sale::create(['user_id' => $user->id, 'total_amount' => 50000]);
                throw new RuntimeException('Erreur simulée');
            });
        }
    });

    try {
        $this->actingAs($user)
            ->post(route('sales.store'), ['product_id' => $product->id, 'quantity' => 2]);
    } catch (RuntimeException) {
    }

    expect(Sale::count())->toBe(0);
    expect($product->fresh()->stock_quantity)->toBe($initialStock);
});
