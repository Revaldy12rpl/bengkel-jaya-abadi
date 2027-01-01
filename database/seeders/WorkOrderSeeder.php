<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use App\Services\StockService;
use Database\Seeders\Support\DemoWoSpec;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkOrderSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 30 Work Order beserta detail jasa, sparepart, dan pengurangan stok
     * melalui StockService di dalam transaksi (BR-05, BR-06, BR-07, AGENTS.md).
     */
    public function run(): void
    {
        $stockService = app(StockService::class);
        $kasirId = User::where('username', 'kasir')->value('id');
        $vehicles = Vehicle::orderBy('id')->get()->values();
        $mechanics = Mechanic::orderBy('id')->get()->values();
        $services = Service::orderBy('id')->get()->values();
        $products = Product::orderBy('id')->get()->values();

        foreach (DemoWoSpec::indeks() as $i) {
            $nomorWo = DemoWoSpec::nomorWo($i);
            $tanggalMasuk = DemoWoSpec::tanggalMasuk($i);
            $status = DemoWoSpec::statuses()[$i];
            $tanggalSelesai = in_array($status, [WorkOrder::STATUS_COMPLETED, WorkOrder::STATUS_PAID], true)
                ? DemoWoSpec::tanggalSelesai($i)
                : null;
            $mekanikId = in_array($status, [WorkOrder::STATUS_WAITING, WorkOrder::STATUS_CANCELLED], true)
                ? null
                : $mechanics[$i % $mechanics->count()]->id;

            DB::transaction(function () use (
                $i, $nomorWo, $tanggalMasuk, $tanggalSelesai, $status, $mekanikId,
                $kasirId, $vehicles, $mechanics, $services, $products, $stockService
            ) {
                $wo = WorkOrder::firstOrCreate(
                    ['nomor_wo' => $nomorWo],
                    [
                        'vehicle_id' => $vehicles[$i % $vehicles->count()]->id,
                        'mechanic_id' => $mekanikId,
                        'tanggal_masuk' => $tanggalMasuk,
                        'tanggal_selesai' => $tanggalSelesai,
                        'kilometer' => 8000 + $i * 1750,
                        'keluhan' => DemoWoSpec::keluhan()[$i],
                        'status' => $status,
                        'total_jasa' => 0,
                        'total_sparepart' => 0,
                        'total_biaya' => 0,
                        'created_by' => $kasirId,
                    ]
                );

                $adaBaru = $wo->wasRecentlyCreated;

                // 1 atau 2 jasa per WO (snapshot tarif sesuai BR-10).
                $daftarJasa = [($i * 2) % $services->count()];
                if ($i % 3 !== 0) {
                    $daftarJasa[] = ($i * 2 + 1) % $services->count();
                }

                foreach ($daftarJasa as $idx) {
                    $service = $services[$idx];
                    $jumlah = 1 + ($i % 2);
                    $subtotal = $jumlah * $service->tarif;

                    $detail = WorkOrderService::firstOrCreate(
                        ['work_order_id' => $wo->id, 'service_id' => $service->id],
                        [
                            'jumlah' => $jumlah,
                            'harga' => $service->tarif,
                            'subtotal' => $subtotal,
                            'created_by' => $kasirId,
                        ]
                    );
                    $adaBaru = $adaBaru || $detail->wasRecentlyCreated;
                }

                // WO dibatalkan tidak memiliki sparepart terpakai (5.2).
                if ($status !== WorkOrder::STATUS_CANCELLED) {
                    $daftarSparepart = [($i * 3) % $products->count()];
                    if ($i % 2 === 0) {
                        $daftarSparepart[] = ($i * 3 + 5) % $products->count();
                    }

                    $batasTerpakai = $tanggalSelesai ?? now()->subHours(2);

                    foreach ($daftarSparepart as $urutan => $idx) {
                        $product = $products[$idx];
                        $jumlah = 1 + ($i % 3);
                        $terpakai = match ($status) {
                            WorkOrder::STATUS_PAID, WorkOrder::STATUS_COMPLETED => true,
                            WorkOrder::STATUS_IN_PROGRESS => $urutan === 0,
                            default => false,
                        };

                        $part = WorkOrderPart::firstOrCreate(
                            ['work_order_id' => $wo->id, 'product_id' => $product->id],
                            [
                                'jumlah' => $jumlah,
                                'harga' => $product->harga_jual,
                                'subtotal' => $jumlah * $product->harga_jual,
                                'terpakai' => false,
                                'created_by' => $kasirId,
                            ]
                        );
                        $adaBaru = $adaBaru || $part->wasRecentlyCreated;

                        // Hanya kurangi stok sekali saat baris baru dibuat (idempoten).
                        if ($part->wasRecentlyCreated && $terpakai) {
                            $part = WorkOrderPart::lockForUpdate()->findOrFail($part->id);
                            $stockService->change(
                                $product,
                                -$jumlah,
                                'keluar',
                                $part,
                                $kasirId,
                                "Dipakai pada {$nomorWo} (data demo)"
                            );

                            $part->update([
                                'terpakai' => true,
                                'terpakai_at' => $tanggalMasuk->copy()
                                    ->addHours(1 + $urutan * 2)
                                    ->min($batasTerpakai),
                                'updated_by' => $kasirId,
                            ]);
                        }
                    }
                }

                // BR-05: total header selalu sama dengan jumlah subtotal detail.
                if ($adaBaru) {
                    $wo->recalculateTotal();
                }
            });
        }
    }
}
