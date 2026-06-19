<?php

namespace App\Models;

use Database\Factories\ReorderHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'supplier_id', 'user_id', 'status', 'quantity_ordered', 'whatsapp_url'])]
class ReorderHistory extends Model
{
    /** @use HasFactory<ReorderHistoryFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'pending',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
