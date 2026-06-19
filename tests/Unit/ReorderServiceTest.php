<?php

use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\Supplier;
use App\Models\User;
use App\Services\WhatsAppReorderService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, LazilyRefreshDatabase::class);

test('recordAndGenerateUrl creates a pending reorder history record', function () {
    $supplier = Supplier::factory()->create(['whatsapp_number' => '6281234567890']);
    $product = Product::factory()->for($supplier)->create(['stock_quantity' => 3, 'minimum_stock' => 10]);
    $user = User::factory()->create();

    $url = (new WhatsAppReorderService)->recordAndGenerateUrl($product, $user);

    expect(ReorderHistory::count())->toBe(1);
    $history = ReorderHistory::first();
    expect($history->status)->toBe('pending');
    expect($history->product_id)->toBe($product->id);
    expect($history->supplier_id)->toBe($supplier->id);
    expect($history->user_id)->toBe($user->id);
    expect($url)->toStartWith('https://wa.me/6281234567890');
});

test('confirmReorder updates status to confirmed without stock change when quantity is zero', function () {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create(['stock_quantity' => 5]);
    $history = ReorderHistory::factory()->for($product)->for($supplier)->create(['status' => 'pending']);

    (new WhatsAppReorderService)->confirmReorder($history, 0);

    expect($history->fresh()->status)->toBe('confirmed');
    expect($history->fresh()->quantity_ordered)->toBeNull();
    expect($product->fresh()->stock_quantity)->toBe(5);
});

test('confirmReorder increments product stock when quantity is provided', function () {
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->for($supplier)->create(['stock_quantity' => 5]);
    $history = ReorderHistory::factory()->for($product)->for($supplier)->create(['status' => 'pending']);

    (new WhatsAppReorderService)->confirmReorder($history, 25);

    expect($history->fresh()->status)->toBe('confirmed');
    expect($history->fresh()->quantity_ordered)->toBe(25);
    expect($product->fresh()->stock_quantity)->toBe(30);
});
