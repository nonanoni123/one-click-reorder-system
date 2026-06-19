<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StockCriticalNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Product $product,
        private string $whatsappUrl,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Peringatan Stok Kritis: {$this->product->name}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Stok produk **{$this->product->name}** (SKU: {$this->product->sku}) telah mencapai batas kritis.")
            ->line("Stok saat ini: **{$this->product->stock_quantity} unit** (minimum: {$this->product->minimum_stock} unit).")
            ->line('Segera lakukan pemesanan ulang ke supplier untuk menghindari kehabisan stok.')
            ->action('Pesan Ulang via WhatsApp', $this->whatsappUrl)
            ->line('Terima kasih telah menggunakan sistem inventaris Toko Retail Pamekasan.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'current_stock' => $this->product->stock_quantity,
            'message' => 'Stok menipis, segera pesan ulang!',
        ];
    }
}
