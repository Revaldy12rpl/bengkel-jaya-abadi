<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function VehicleAll()
    {
        $vehicles = Vehicle::with('customer')->latest()->get();

        return view('backend.vehicle.vehicle_all', compact('vehicles'));
    }

    public function VehicleAdd()
    {
        $customers = $this->customersFor();

        return view('backend.vehicle.vehicle_add', compact('customers'));
    }

    public function VehicleStore(Request $request)
    {
        $data = $request->validate($this->validationRules(), $this->validationMessages());
        $data['created_by'] = Auth::id();
        Vehicle::create($data);

        return redirect()->route('vehicle.all')->with([
            'message' => 'Kendaraan berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function VehicleEdit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $customers = $this->customersFor($vehicle);

        return view('backend.vehicle.vehicle_edit', compact('vehicle', 'customers'));
    }

    public function VehicleUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules($request->input('id')), $this->validationMessages());
        $vehicle = Vehicle::findOrFail($request->input('id'));
        $data['updated_by'] = Auth::id();
        $vehicle->update($data);

        return redirect()->route('vehicle.all')->with([
            'message' => 'Kendaraan berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function VehicleDelete($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        if ($vehicle->workOrders()->exists()) {
            return redirect()->route('vehicle.all')->with([
                'message' => 'Kendaraan tidak dapat dihapus karena masih memiliki Work Order.',
                'alert-type' => 'error',
            ]);
        }

        $vehicle->delete();

        return redirect()->route('vehicle.all')->with([
            'message' => 'Kendaraan berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    private function customersFor(?Vehicle $vehicle = null)
    {
        return Customer::query()
            ->when($vehicle, fn ($q) => $q->where(fn ($sub) => $sub->where('status', 1)->orWhere('id', $vehicle->customer_id)))
            ->when(! $vehicle, fn ($q) => $q->where('status', 1))
            ->orderBy('name')
            ->get(['id', 'name', 'mobile_no', 'status']);
    }

    private function validationRules($id = null): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'plat_nomor' => ['required', 'string', 'max:15', Rule::unique('vehicles', 'plat_nomor')->ignore($id)],
            'merek' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'tahun' => ['nullable', 'integer', 'digits:4', 'between:1900,'.(now()->year + 1)],
            'status' => ['required', Rule::in([Vehicle::STATUS_ACTIVE, Vehicle::STATUS_INACTIVE])],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'customer_id.required' => 'Pemilik kendaraan wajib dipilih.',
            'customer_id.integer' => 'Pemilik kendaraan tidak valid.',
            'customer_id.exists' => 'Pemilik kendaraan tidak ditemukan.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.unique' => 'BR-01: Plat nomor sudah terdaftar.',
            'plat_nomor.max' => 'Plat nomor maksimal 15 karakter.',
            'merek.required' => 'Merek wajib diisi.',
            'merek.max' => 'Merek maksimal 50 karakter.',
            'model.required' => 'Model wajib diisi.',
            'model.max' => 'Model maksimal 50 karakter.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.digits' => 'Tahun harus terdiri dari 4 digit.',
            'tahun.between' => 'Tahun harus antara :min sampai :max.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
