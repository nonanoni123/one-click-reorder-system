<?php

namespace App\Services;

use App\Contracts\ReorderServiceInterface;
use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\User;

class WhatsAppReorderService implements ReorderServiceInterface
{
    public function isReorderRequired(Product $product): bool
    {
        return $product->stock_quantity <= $product->minimum_stock;
    }

    public function generateWhatsAppUrl(Product $product): string
    {
        $product->loadMissing('supplier');

        $message = "Halo {$product->supplier->name}, kami ingin melakukan pemesanan ulang untuk produk *{$product->name}* (SKU: {$product->sku}). Stok saat ini: {$product->stock_quantity} unit. Mohon segera konfirmasi ketersediaan. Terima kasih.";

        return 'https://wa.me/'.$product->supplier->whatsapp_number.'?text='.rawurlencode($message);
    }

    public function recordAndGenerateUrl(Product $product, User $user): string
    {
        $product->loadMissing('supplier');
        $whatsappUrl = $this->generateWhatsAppUrl($product);

        ReorderHistory::create([
            'product_id' => $product->id,
            'supplier_id' => $product->supplier_id,
            'user_id' => $user->id,
            'status' => 'pending',
            'whatsapp_url' => $whatsappUrl,
        ]);

        return $whatsappUrl;
    }

    public function confirmReorder(ReorderHistory $reorderHistory, int $quantity): void
    {
        $data = ['status' => 'confirmed'];

        if ($quantity > 0) {
            $data['quantity_ordered'] = $quantity;
            $reorderHistory->product->increment('stock_quantity', $quantity);
        }

        $reorderHistory->update($data);
    }
}
