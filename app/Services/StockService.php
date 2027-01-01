<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockService
{
    public function change(
        int $productId,
        int $delta,
        string $type = 'adjustment',
        ?string $reference = null,
        ?string $notes = null,
        ?int $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($productId, $delta, $type, $reference, $notes, $userId) {
            $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();

            $before = (int) ($product->quantity ?? 0);
            $after = $before + $delta;

            if ($after < 0) {
                throw new \RuntimeException('Stok sparepart tidak mencukupi.');
            }

            $product->update(['quantity' => $after]);

            $payload = [
                'product_id'   => $product->id,
                'user_id'      => $userId ?? auth()->id(),
                'type'         => $type,
                'jumlah'       => abs($delta),
                'stock_before' => $before,
                'stock_after'  => $after,
                'reference'    => $reference,
                'notes'        => $notes,
            ];

            $payload = array_filter(
                $payload,
                fn ($_, $column) => Schema::hasColumn('stock_movements', $column),
                ARRAY_FILTER_USE_BOTH
            );

            return StockMovement::create($payload);
        });
    }

    public function markUsed(int $productId, int $jumlah, ?string $reference = null, ?string $notes = null, ?int $userId = null): StockMovement
    {
        return $this->change(
            productId: $productId,
            delta: -abs($jumlah),
            type: 'out',
            reference: $reference,
            notes: $notes ?? 'Sparepart ditandai terpakai',
            userId: $userId
        );
    }

    public function restoreUnused(int $productId, int $jumlah, ?string $reference = null, ?string $notes = null, ?int $userId = null): StockMovement
    {
        return $this->change(
            productId: $productId,
            delta: abs($jumlah),
            type: 'in',
            reference: $reference,
            notes: $notes ?? 'Pengembalian stok sparepart',
            userId: $userId
        );
    }
}
