<?php

namespace App\Services;

use App\Contracts\ReorderServiceInterface;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Notifications\StockCriticalNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class SaleService
{
    public function __construct(private ReorderServiceInterface $reorderService) {}

    public function process(array $data, User $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            $product = Product::where('id', $data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Capture stock before decrement to detect threshold crossing
            $stockBefore = $product->stock_quantity;

            $sale = Sale::create([
                'user_id' => $user->id,
                'total_amount' => $product->price * $data['quantity'],
            ]);

            $sale->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
            ]);

            $product->decrement('stock_quantity', $data['quantity']);
            $product->refresh();

            // Notify only when stock CROSSES the threshold (prevents spam on already-depleted items)
            $stockAfter = $product->stock_quantity;
            if ($stockAfter <= $product->minimum_stock && $stockBefore > $product->minimum_stock) {
                $product->loadMissing('supplier');
                $whatsappUrl = $this->reorderService->generateWhatsAppUrl($product);
                $recipients = User::whereIn('role', ['owner', 'admin'])->get();

                Notification::send($recipients, new StockCriticalNotification($product, $whatsappUrl));
            }

            return $sale;
        });
    }
}
