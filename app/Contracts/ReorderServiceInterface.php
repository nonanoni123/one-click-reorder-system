<?php

namespace App\Contracts;

use App\Models\Product;
use App\Models\ReorderHistory;
use App\Models\User;

interface ReorderServiceInterface
{
    public function isReorderRequired(Product $product): bool;

    public function generateWhatsAppUrl(Product $product): string;

    public function recordAndGenerateUrl(Product $product, User $user): string;

    public function confirmReorder(ReorderHistory $reorderHistory, int $quantity): void;
}
