<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function ServiceAll()
    {
        $services = Service::withCount('workOrderServices')->latest()->get();

        return view('backend.service.service_all', compact('services'));
    }

    public function ServiceAdd()
    {
        return view('backend.service.service_add');
    }

    public function ServiceStore(Request $request)
    {
        $data = $request->validate($this->validationRules(), $this->validationMessages());
        $data['created_by'] = Auth::id();
        Service::create($data);

        return redirect()->route('service.all')->with([
            'message' => 'Jasa berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function ServiceEdit($id)
    {
        $service = Service::findOrFail($id);

        return view('backend.service.service_edit', compact('service'));
    }

    public function ServiceUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules(), $this->validationMessages());
        $service = Service::findOrFail($request->input('id'));
        $data['updated_by'] = Auth::id();
        $service->update($data);

        return redirect()->route('service.all')->with([
            'message' => 'Jasa berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function ServiceDelete($id)
    {
        $service = Service::findOrFail($id);

        // BR-10: jasa yang sudah dipakai WO tidak boleh dihapus, cukup dinonaktifkan.
        if ($service->workOrderServices()->exists()) {
            $service->update([
                'status' => Service::STATUS_INACTIVE,
                'updated_by' => Auth::id(),
            ]);

            return redirect()->route('service.all')->with([
                'message' => 'Jasa sudah dipakai Work Order, hanya dinonaktifkan.',
                'alert-type' => 'warning',
            ]);
        }

        $service->delete();

        return redirect()->route('service.all')->with([
            'message' => 'Jasa berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    private function validationRules(): array
    {
        return [
            'nama_jasa' => ['required', 'string', 'max:100'],
            'tarif' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in([Service::STATUS_ACTIVE, Service::STATUS_INACTIVE])],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'nama_jasa.required' => 'Nama jasa wajib diisi.',
            'nama_jasa.string' => 'Nama jasa harus berupa teks.',
            'nama_jasa.max' => 'Nama jasa maksimal 100 karakter.',
            'tarif.required' => 'Tarif wajib diisi.',
            'tarif.numeric' => 'Tarif harus berupa angka.',
            'tarif.min' => 'Tarif tidak boleh negatif.',
            'tarif.max' => 'Tarif terlalu besar.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'deskripsi.max' => 'Deskripsi maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
