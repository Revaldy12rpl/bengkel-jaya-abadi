<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class ServiceHistoryController extends Controller
{
    public function ServiceHistoryAll(Request $request)
    {
        $data = $request->validate([
            'plat_nomor' => ['nullable', 'string', 'max:20'],
        ], [
            'plat_nomor.string' => 'Plat nomor harus berupa teks.',
            'plat_nomor.max' => 'Plat nomor maksimal 20 karakter.',
        ]);

        $plat = trim((string) ($data['plat_nomor'] ?? ''));
        $normalized = $this->normalizePlat($plat);
        $vehicle = null;
        $notFound = false;

        if ($normalized !== '') {
            // Cocok penuh setelah mengabaikan huruf besar/kecil dan spasi.
            // Normalisasi di PHP agar portabel di MySQL/MariaDB tanpa SQL khusus mesin.
            $vehicle = Vehicle::with([
                'customer',
                'workOrders' => fn ($q) => $q->whereIn('status', [WorkOrder::STATUS_COMPLETED, WorkOrder::STATUS_PAID])
                    ->with(['mechanic', 'services.service', 'parts.product'])
                    ->orderByDesc('tanggal_masuk'),
            ])->get()->first(
                fn (Vehicle $item) => $this->normalizePlat($item->plat_nomor) === $normalized
            );

            $notFound = $vehicle === null;
        }

        $visits = $vehicle?->workOrders ?? collect();

        return view('backend.service_history.service_history_all', compact(
            'plat',
            'vehicle',
            'visits',
            'notFound'
        ));
    }

    private function normalizePlat(string $value): string
    {
        return preg_replace('/\s+/u', '', mb_strtoupper(trim($value), 'UTF-8')) ?? '';
    }
}
