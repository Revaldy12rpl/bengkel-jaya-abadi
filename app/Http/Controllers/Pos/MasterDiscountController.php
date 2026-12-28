<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\MasterDiscount;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MasterDiscountController extends Controller
{
    public function index()
    {
        $masterDiscounts = MasterDiscount::withCount('manageDiscounts')
            ->latest()
            ->paginate(15);

        return view('backend.discount.master_discount_all', compact('masterDiscounts'));
    }

    public function create()
    {
        return view('backend.discount.master_discount_add', ['masterDiscount' => new MasterDiscount()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_diskon' => ['required', 'string', 'max:255'],
        ]);
        $data['status'] = 'aktif';

        MasterDiscount::create($data);

        return redirect()->route('master-discounts.index')->with('success', 'Master diskon berhasil ditambahkan.');
    }

    public function show(MasterDiscount $masterDiscount)
    {
        return redirect()->route('manage-discounts.index', ['master_discount_id' => $masterDiscount->id]);
    }

    public function edit(MasterDiscount $masterDiscount)
    {
        return view('backend.discount.master_discount_edit', compact('masterDiscount'));
    }

    public function update(Request $request, MasterDiscount $masterDiscount)
    {
        $data = $request->validate([
            'nama_diskon' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $masterDiscount->update($data);

        return redirect()->route('master-discounts.index')->with('success', 'Master diskon berhasil diperbarui.');
    }

    public function destroy(MasterDiscount $masterDiscount)
    {
        if ($masterDiscount->manageDiscounts()->exists()) {
            return back()->with('error', 'Master diskon tidak dapat dihapus karena masih digunakan.');
        }

        try {
            $masterDiscount->delete();
        } catch (QueryException $exception) {
            return back()->with('error', 'Master diskon masih terhubung dengan data lain dan tidak dapat dihapus.');
        }

        return redirect()->route('master-discounts.index')->with('success', 'Master diskon berhasil dihapus.');
    }
}