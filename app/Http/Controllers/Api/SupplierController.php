<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Product;
class SupplierController extends Controller
{
public function index()
{
$suppliers = Supplier::orderByDesc('id')->get();
return response()->json([
'success' => true,
'message' => 'Daftar supplier',
'data' => $suppliers,
]);
}
public function show(Supplier $supplier)
{
return response()->json([
'success' => true,
'message' => 'Detail supplier',
'data' => $supplier,
]);
}
public function store(Request $request)
{
$data = $request->validate([
'name' => ['required', 'string', 'max:255'],
'mobile_no' => ['nullable', 'string', 'max:255'],
'email' => ['nullable', 'email', 'max:255',
'unique:suppliers,email'],
'address' => ['nullable', 'string', 'max:255'],
]);
$supplier = Supplier::create($data);
return response()->json([
'success' => true,
'message' => 'Supplier berhasil ditambahkan',
'data' => $supplier,
], 201);
}
public function update(Request $request, Supplier $supplier)
{
$data = $request->validate([
'name' => ['sometimes', 'required', 'string', 'max:255'],
'mobile_no' => ['nullable', 'string', 'max:255'],
'email' => ['nullable', 'email', 'max:255',
Rule::unique('suppliers', 'email')->ignore($supplier->id)],
'address' => ['nullable', 'string', 'max:255'],
'status' => ['sometimes', 'integer', 'in:0,1'],
]);
$supplier->update($data);
return response()->json([
'success' => true,
'message' => 'Supplier berhasil diperbarui',
'data' => $supplier,
]);
}
public function destroy(Supplier $supplier)
{
// Jaga integritas data: supplier yang dipakai produk tidak boleh dihapus
if (Product::where('supplier_id', $supplier->id)->exists()) {
return response()->json([
'success' => false,
'message' => 'Supplier masih dipakai oleh produk, tidak dapat
dihapus',
], 409);
}
$supplier->delete();
return response()->json([
'success' => true,
'message' => 'Supplier berhasil dihapus',
]);
}
}