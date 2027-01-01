<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MechanicController extends Controller
{
    public function MechanicAll()
    {
        $mechanics = Mechanic::with('user')->withCount('workOrders')->latest()->get();

        return view('backend.mechanic.mechanic_all', compact('mechanics'));
    }

    public function MechanicAdd()
    {
        $akunMekanik = $this->usersFor();

        return view('backend.mechanic.mechanic_add', compact('akunMekanik'));
    }

    public function MechanicStore(Request $request)
    {
        $data = $request->validate($this->validationRules(), $this->validationMessages());
        $data['created_by'] = Auth::id();
        Mechanic::create($data);

        return redirect()->route('mechanic.all')->with([
            'message' => 'Mekanik berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function MechanicEdit($id)
    {
        $mechanic = Mechanic::findOrFail($id);
        $akunMekanik = $this->usersFor($mechanic);

        return view('backend.mechanic.mechanic_edit', compact('mechanic', 'akunMekanik'));
    }

    public function MechanicUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules($request->input('id')), $this->validationMessages());
        $mechanic = Mechanic::findOrFail($request->input('id'));
        $data['updated_by'] = Auth::id();
        $mechanic->update($data);

        return redirect()->route('mechanic.all')->with([
            'message' => 'Mekanik berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function MechanicDelete($id)
    {
        $mechanic = Mechanic::findOrFail($id);

        // Data yang sudah dipakai WO tidak boleh dihapus, cukup dinonaktifkan.
        if ($mechanic->workOrders()->exists()) {
            $mechanic->update([
                'status' => Mechanic::STATUS_INACTIVE,
                'updated_by' => Auth::id(),
            ]);

            return redirect()->route('mechanic.all')->with([
                'message' => 'Mekanik sudah dipakai Work Order, hanya dinonaktifkan.',
                'alert-type' => 'warning',
            ]);
        }

        $mechanic->delete();

        return redirect()->route('mechanic.all')->with([
            'message' => 'Mekanik berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Hanya akun ber-role mekanik yang belum terhubung ke mekanik lain.
     */
    private function usersFor(?Mechanic $mechanic = null)
    {
        return User::query()
            ->where('role', User::ROLE_MEKANIK)
            ->when($mechanic, fn ($q) => $q->where(fn ($sub) => $sub->doesntHave('mechanics')->orWhere('id', $mechanic->user_id)))
            ->when(! $mechanic, fn ($q) => $q->doesntHave('mechanics'))
            ->orderBy('name')
            ->get(['id', 'name', 'username']);
    }

    private function validationRules($id = null): array
    {
        return [
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_MEKANIK),
                Rule::unique('mechanics', 'user_id')->ignore($id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in([Mechanic::STATUS_ACTIVE, Mechanic::STATUS_INACTIVE])],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'user_id.integer' => 'Akun login tidak valid.',
            'user_id.exists' => 'Akun login harus ber-role mekanik.',
            'user_id.unique' => 'Akun login sudah terhubung ke mekanik lain.',
            'nama.required' => 'Nama mekanik wajib diisi.',
            'nama.string' => 'Nama mekanik harus berupa teks.',
            'nama.max' => 'Nama mekanik maksimal 100 karakter.',
            'telepon.string' => 'Telepon harus berupa teks.',
            'telepon.max' => 'Telepon maksimal 20 karakter.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
