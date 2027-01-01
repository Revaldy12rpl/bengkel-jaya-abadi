<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * BR-06: stok tersedia = stok produk dikurangi semua baris belum terpakai
     * (termasuk di WO yang sedang dibuka; saat edit, kecualikan baris yang diedit).
     */
    public function availableStock(int $productId, ?int $ignorePartId = null): int
    {
        $product = Product::lockForUpdate()->findOrFail($productId);

        $reservedQty = DB::table('work_order_parts')
            ->where('product_id', $productId)
            ->where('is_used', false)
            ->when($ignorePartId, fn ($q) => $q->where('id', '!=', $ignorePartId))
            ->lockForUpdate()
            ->sum('qty');

        return max(0, (int) $product->stock - (int) $reservedQty);
    }

    public function markUsed(int $workOrderPartId, int $userId): void
    {
        DB::transaction(function () use ($workOrderPartId, $userId) {
            $part = DB::table('work_order_parts')
                ->where('id', $workOrderPartId)
                ->lockForUpdate()
                ->first();

            if (!$part) {
                throw ValidationException::withMessages(['part' => 'Data sparepart tidak ditemukan.']);
            }

            if ($part->is_used) {
                return; // cegah efek ganda saat klik ganda
            }

            $product = Product::lockForUpdate()->findOrFail($part->product_id);
            if ($product->stock < $part->qty) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok sparepart tidak mencukupi untuk ditandai terpakai.',
                ]);
            }

            $product->decrement('stock', $part->qty);

            DB::table('work_order_parts')
                ->where('id', $workOrderPartId)
                ->update(['is_used' => true, 'updated_at' => now()]);

            StockMovement::create([
                'product_id' => $part->product_id,
                'work_order_id' => $part->work_order_id,
                'work_order_part_id' => $part->id,
                'type' => 'keluar',
                'qty' => $part->qty,
                'notes' => 'Pemakaian sparepart Work Order',
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * BR-08: batal terpakai hanya boleh saat status WO 'dikerjakan'.
     */
    public function cancelUsed(int $workOrderPartId, int $userId): void
    {
        DB::transaction(function () use ($workOrderPartId, $userId) {
            $part = DB::table('work_order_parts')
                ->where('id', $workOrderPartId)
                ->lockForUpdate()
                ->first();

            if (!$part || !$part->is_used) {
                return;
            }

            $wo = DB::table('work_orders')
                ->where('id', $part->work_order_id)
                ->lockForUpdate()
                ->first();

            if (!$wo || $wo->status !== 'dikerjakan') {
                throw ValidationException::withMessages([
                    'status' => 'Pembatalan pemakaian hanya bisa dilakukan saat status WO dikerjakan.',
                ]);
            }

            if ($wo->status === 'dibayar') {
                throw ValidationException::withMessages([
                    'status' => 'Work Order yang sudah dibayar tidak dapat diubah.',
                ]);
            }

            $product = Product::lockForUpdate()->findOrFail($part->product_id);
            $product->increment('stock', $part->qty);

            DB::table('work_order_parts')
                ->where('id', $workOrderPartId)
                ->update(['is_used' => false, 'updated_at' => now()]);

            StockMovement::create([
                'product_id' => $part->product_id,
                'work_order_id' => $part->work_order_id,
                'work_order_part_id' => $part->id,
                'type' => 'batal_pakai',
                'qty' => $part->qty,
                'notes' => 'Batal pakai sparepart Work Order',
                'created_by' => $userId,
            ]);
        });
    }
}
