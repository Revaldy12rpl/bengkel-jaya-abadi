<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function ProductAll()
    {
        $products = Product::with(['supplier', 'unit', 'category'])->latest()->get();

        return view('backend.product.product_all', compact('products'));
    }

    public function ProductAdd()
    {
        return view('backend.product.product_add', $this->formOptions());
    }

    public function ProductStore(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $data['created_by'] = Auth::id();

        Product::create($data);

        return redirect()->route('product.all')->with([
            'message' => 'Produk berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function ProductEdit($id)
    {
        $product = Product::findOrFail($id);

        return view('backend.product.product_edit', array_merge(
            ['product' => $product],
            $this->formOptions()
        ));
    }

    public function ProductUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $product = Product::findOrFail($request->input('id'));
        $data['updated_by'] = Auth::id();
        $product->update($data);

        return redirect()->route('product.all')->with([
            'message' => 'Produk berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function ProductDelete($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('product.all')->with([
            'message' => 'Produk berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    private function formOptions(): array
    {
        return [
            'suppliers' => Supplier::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }

    private function validationRules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
