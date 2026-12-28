<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\WorkOrder;

class WorkOrderApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email atau password salah.',
                'errors'  => ['email' => ['Kredensial tidak valid.']]
            ], 422);
        }

        $user  = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('bengkel-api-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ]
        ], 200);
    }

    public function index(Request $request)
    {
        $query = WorkOrder::with(['vehicle.customer', 'mechanic'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->get()->map(fn ($wo) => [
            'id'          => $wo->id,
            'nomor_wo'    => $wo->nomor_wo,
            'status'      => $wo->status,
            'plat_nomor'  => $wo->vehicle->plat_nomor ?? '-',
            'pelanggan'   => $wo->vehicle->customer->name ?? '-',
            'mekanik'     => $wo->mechanic->nama ?? null,
            'total_biaya' => (float) $wo->total_biaya,
        ]);

        return response()->json(['data' => $data], 200);
    }

    public function show($id)
    {
        $wo = WorkOrder::with([
            'vehicle.customer',
            'mechanic',
            'services.service',
            'parts.product',
        ])->find($id);

        if (! $wo) {
            return response()->json(['message' => 'Work Order tidak ditemukan.'], 404);
        }

        return response()->json([
            'data' => [
                'id'        => $wo->id,
                'nomor_wo'  => $wo->nomor_wo,
                'status'    => $wo->status,
                'kendaraan' => [
                    'plat_nomor' => $wo->vehicle->plat_nomor ?? '-',
                    'merek'      => $wo->vehicle->merek ?? '-',
                    'model'      => $wo->vehicle->model ?? '-',
                ],
                'mekanik' => $wo->mechanic->nama ?? null,
                'jasa'    => $wo->services->map(fn ($s) => [
                    'nama_jasa' => $s->service->nama_jasa ?? '-',
                    'jumlah'    => $s->jumlah,
                    'harga'     => (float) $s->harga,
                    'subtotal'  => (float) $s->subtotal,
                ]),
                'sparepart' => $wo->parts->map(fn ($p) => [
                    'nama'     => $p->product->name ?? '-',
                    'jumlah'   => $p->jumlah,
                    'harga'    => (float) $p->harga,
                    'subtotal' => (float) $p->subtotal,
                    'terpakai' => (bool) $p->terpakai,
                ]),
                'total_biaya' => (float) $wo->total_biaya,
            ]
        ], 200);
    }
}