<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\ManageDiscount;
use App\Models\MasterDiscount;
use App\Models\Product;
use Illuminate\Http\Request;

class ManageDiscountController extends Controller
{
    public function index(Request $request)
    {
        $manageDiscounts = ManageDiscount::with(['masterDiscount', 'product'])
            ->latest()
            ->paginate(15);

        return view('backend.discount.discount_all', compact('manageDiscounts'));
    }

    public function create()
    {
        return view('backend.discount.discount_add', $this->formData(new ManageDiscount()));
    }

    public function store(Request $request)
    {
        ManageDiscount::create($request->validate($this->rules()));

        return redirect()->route('manage-discounts.index')->with('success', 'Diskon berhasil ditambahkan.');
    }

    public function show(ManageDiscount $manageDiscount)
    {
        return redirect()->route('manage-discounts.edit', $manageDiscount);
    }

    public function edit(ManageDiscount $manageDiscount)
    {
        return view('backend.discount.discount_edit', $this->formData($manageDiscount));
    }

    public function update(Request $request, ManageDiscount $manageDiscount)
    {
        $manageDiscount->update($request->validate($this->rules()));

        return redirect()->route('manage-discounts.index')->with('success', 'Diskon berhasil diperbarui.');
    }

    public function destroy(ManageDiscount $manageDiscount)
    {
        $manageDiscount->delete();

        return redirect()->route('manage-discounts.index')->with('success', 'Diskon berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'master_discount_id' => ['required', 'integer', 'exists:master_discounts,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_diskon' => ['required', 'string', 'max:255'],
            'jumlah_diskon' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    private function formData(ManageDiscount $manageDiscount): array
    {
        return [
            'manageDiscount' => $manageDiscount,
            'masterDiscounts' => MasterDiscount::orderBy('nama_diskon')->get(),
            'products' => Product::orderBy('name')->get(),
        ];
    }
}