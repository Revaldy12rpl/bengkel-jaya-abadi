<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\WorkOrderPart;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * BR-07, BR-08: Satu-satunya pintu pengubah stok produk
     */
    public function change(Product $product, int $delta, string $type, $ref, int $userId, ?string $notes = null): void
    {
        DB::transaction(function () use ($product, $delta, $type, $ref, $userId, $notes) {
            $product = Product::lockForUpdate()->findOrFail($product->id);
            $before = (int) $product->quantity;
            $after = $before + $delta;

            if ($after < 0) {
                throw new \RuntimeException('Stok sparepart tidak mencukupi.');
            }

            $movementTypes = [
                'masuk' => $delta > 0,
                'keluar' => $delta < 0,
                'batal_pakai' => $delta > 0,
            ];

            if (! array_key_exists($type, $movementTypes) || ! $movementTypes[$type]) {
                throw new \InvalidArgumentException('Tipe mutasi stok tidak sesuai dengan perubahan stok.');
            }

            $product->quantity = $after;
            $product->save();

            $part = $ref instanceof WorkOrderPart ? $ref : null;
            $movementNotes = $notes;
            if (is_string($ref) && $ref !== '') {
                $movementNotes = trim('Referensi: '.$ref.($notes ? ' | '.$notes : ''));
            }

            StockMovement::create([
                'product_id' => $product->id,
                'work_order_id' => $part ? $part->work_order_id : null,
                'work_order_part_id' => $part ? $part->id : null,
                'type' => $type,
                'qty' => abs($delta),
                'created_by' => $userId,
                'notes' => $movementNotes,
            ]);
        });
    }
}
