<?php

use App\Models\Product;
use App\Models\Supplier;
use App\Services\WhatsAppReorderService;
use Tests\TestCase;

// Laravel TestCase bootstraps the app so Eloquent model instantiation works without a DB connection
uses(TestCase::class);

// Helper to build an in-memory product with its supplier relation pre-loaded
function makeProductWithSupplier(int $stockQuantity, int $minimumStock): Product
{
    $supplier = new Supplier;
    $supplier->name = 'Toko Maju Jaya';
    $supplier->whatsapp_number = '6281234567890';

    $product = new Product;
    $product->name = 'Beras Premium';
    $product->sku = 'BRS-001';
    $product->stock_quantity = $stockQuantity;
    $product->minimum_stock = $minimumStock;
    // setRelation prevents loadMissing from hitting the DB
    $product->setRelation('supplier', $supplier);

    return $product;
}

test('isReorderRequired returns true when stock is below minimum', function () {
    $product = makeProductWithSupplier(stockQuantity: 5, minimumStock: 10);

    expect((new WhatsAppReorderService)->isReorderRequired($product))->toBeTrue();
});

test('isReorderRequired returns true when stock equals minimum', function () {
    $product = makeProductWithSupplier(stockQuantity: 10, minimumStock: 10);

    expect((new WhatsAppReorderService)->isReorderRequired($product))->toBeTrue();
});

test('isReorderRequired returns false when stock exceeds minimum', function () {
    $product = makeProductWithSupplier(stockQuantity: 50, minimumStock: 10);

    expect((new WhatsAppReorderService)->isReorderRequired($product))->toBeFalse();
});

test('generateWhatsAppUrl starts with wa.me base url and supplier number', function () {
    $product = makeProductWithSupplier(stockQuantity: 5, minimumStock: 10);

    $url = (new WhatsAppReorderService)->generateWhatsAppUrl($product);

    expect($url)->toStartWith('https://wa.me/6281234567890?text=');
});

test('generateWhatsAppUrl message contains supplier name product name and current stock', function () {
    $product = makeProductWithSupplier(stockQuantity: 5, minimumStock: 10);

    $url = (new WhatsAppReorderService)->generateWhatsAppUrl($product);
    $decoded = rawurldecode($url);

    expect($decoded)
        ->toContain('Toko Maju Jaya')
        ->toContain('Beras Premium')
        ->toContain('BRS-001')
        ->toContain('5 unit');
});
