<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::query();

        $relations = [];
        if (method_exists(StockMovement::class, 'product')) {
            $relations[] = 'product';
        }
        if (method_exists(StockMovement::class, 'user')) {
            $relations[] = 'user';
        }
        if (!empty($relations)) {
            $query->with($relations);
        }

        if ($request->filled('type') && Schema::hasColumn('stock_movements', 'type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                if (Schema::hasColumn('stock_movements', 'reference')) {
                    $q->orWhere('reference', 'like', "%{$search}%");
                }
                if (Schema::hasColumn('stock_movements', 'notes')) {
                    $q->orWhere('notes', 'like', "%{$search}%");
                }
                if (method_exists(StockMovement::class, 'product')) {
                    $q->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $movements = $query->latest()->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('stock-movements.index', compact('movements', 'products'));
    }

    public function store(Request $request, StockService $stockService)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type'       => ['required', 'in:in,adjustment'],
            'qty'        => ['required', 'integer', 'min:1'],
            'reference'  => ['nullable', 'string', 'max:100'],
            'notes'      => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Sparepart wajib dipilih.',
            'product_id.exists'   => 'Sparepart tidak ditemukan.',
            'type.required'       => 'Tipe mutasi wajib dipilih.',
            'qty.required'        => 'Jumlah (qty) wajib diisi.',
            'qty.min'             => 'Jumlah (qty) minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, $stockService, $request) {
                $product = Product::whereKey($validated['product_id'])->lockForUpdate()->firstOrFail();

                // Sesuaikan nama method di StockService jika di project-mu berbeda
                if (method_exists($stockService, 'recordManualMovement')) {
                    $stockService->recordManualMovement(
                        product: $product,
                        type: $validated['type'],
                        qty: (int) $validated['qty'],
                        reference: $validated['reference'] ?? 'ADJ-MANUAL',
                        notes: $validated['notes'] ?? 'Input mutasi manual',
                        userId: $request->user()?->id
                    );
                } else {
                    $before = (int) ($product->stock ?? $product->quantity ?? 0);
                    $delta = (int) $validated['qty'];
                    $after = $validated['type'] === 'adjustment'
                        ? max(0, $before - $delta)
                        : $before + $delta;

                    if (Schema::hasColumn('products', 'stock')) {
                        $product->update(['stock' => $after]);
                    } elseif (Schema::hasColumn('products', 'quantity')) {
                        $product->update(['quantity' => $after]);
                    }

                    StockMovement::create([
                        'product_id'   => $product->id,
                        'type'         => $validated['type'],
                        'qty'          => $delta,
                        'stock_before' => $before,
                        'stock_after'  => $after,
                        'reference'    => $validated['reference'] ?? 'ADJ-MANUAL',
                        'user_id'      => $request->user()?->id,
                        'notes'        => $validated['notes'] ?? 'Input mutasi manual',
                    ]);
                }
            });

            return redirect()
                ->route('stock-movements.index')
                ->with('success', 'Mutasi stok berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan mutasi stok: ' . $e->getMessage());
        }
    }
}
