<?php

namespace App\Services;

use App\Models\Product;

class StockService
{
    /**
     * BR-07, BR-08: Satu-satunya pintu pengubah stok produk
     */
    public function change(Product $product, int $delta, string $type, $ref, int $userId, ?string $notes = null): void
    {
        $product = Product::lockForUpdate()->findOrFail($product->id);
        $product->quantity += $delta;
        $product->save();
    }
}