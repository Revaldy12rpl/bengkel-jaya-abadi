<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
    public function UnitAll()
    {
        $units = Unit::latest()->get();
        return view('backend.unit.unit_all', compact('units'));
    }

    public function UnitAdd()
    {
        return view('backend.unit.unit_add');
    }

    public function UnitStore(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $data['created_by'] = Auth::id();
        Unit::create($data);

        return redirect()->route('unit.all')->with([
            'message' => 'Unit berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function UnitEdit($id)
    {
        $unit = Unit::findOrFail($id);

        return view('backend.unit.unit_edit', compact('unit'));
    }

    public function UnitUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $unit = Unit::findOrFail($request->input('id'));
        $data['updated_by'] = Auth::id();
        $unit->update($data);

        return redirect()->route('unit.all')->with([
            'message' => 'Unit berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function UnitDelete($id)
    {
        Unit::findOrFail($id)->delete();

        return redirect()->route('unit.all')->with([
            'message' => 'Unit berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    private function validationRules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
 