<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'type' => ['nullable', 'in:masuk,keluar,batal_pakai'],
        ]);

        $query = StockMovement::query();
        $query->with(['product', 'createdBy', 'workOrder']);

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('workOrder', function ($wq) use ($search) {
                        $wq->where('nomor_wo', 'like', "%{$search}%");
                    });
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
            'type'       => ['required', 'in:masuk'],
            'jumlah'     => ['required', 'integer', 'min:1'],
            'reference'  => ['nullable', 'string', 'max:100'],
            'notes'      => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Sparepart wajib dipilih.',
            'product_id.exists'   => 'Sparepart tidak ditemukan.',
            'type.required'       => 'Tipe mutasi wajib dipilih.',
            'type.in'             => 'Input manual hanya diizinkan untuk stok masuk.',
            'jumlah.required'     => 'Jumlah wajib diisi.',
            'jumlah.min'          => 'Jumlah minimal 1.',
        ]);

        $reference = $validated['reference'] ?? null;
        $notes = trim(implode(' | ', array_filter([
            $reference ? 'Referensi: '.$reference : null,
            $validated['notes'] ?? null,
            'Input stok masuk manual',
        ])));

        if (mb_strlen($notes) > 255) {
            throw ValidationException::withMessages([
                'notes' => 'Gabungan referensi dan catatan maksimal 255 karakter.',
            ]);
        }

        try {
            $stockService->change(
                Product::findOrFail((int) $validated['product_id']),
                (int) $validated['jumlah'],
                'masuk',
                null,
                (int) $request->user()->id,
                $notes
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan mutasi stok: '.$e->getMessage());
        }

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Mutasi stok berhasil disimpan.');
    }
}
