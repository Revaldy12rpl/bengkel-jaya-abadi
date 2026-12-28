<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function LocationAll()
    {
        $locations = Location::latest()->paginate(15);

        return view('backend.location.location_all', compact('locations'));
    }

    public function LocationAdd()
    {
        return view('backend.location.location_add');
    }

    public function LocationStore(Request $request)
    {
        $data = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255'],
        ]);
        $data['status'] = 'aktif';

        Location::create($data);

        return redirect()->route('location.all')->with('success', 'Master lokasi berhasil ditambahkan.');
    }

    public function LocationEdit($id)
    {
        $location = Location::findOrFail($id);

        return view('backend.location.location_edit', compact('location'));
    }

    public function LocationUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        Location::findOrFail($id)->update($data);

        return redirect()->route('location.all')->with('success', 'Master lokasi berhasil diperbarui.');
    }

    public function LocationDelete($id)
    {
        Location::findOrFail($id)->delete();

        return redirect()->route('location.all')->with('success', 'Master lokasi berhasil dihapus.');
    }
}