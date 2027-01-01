<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderEstimate;
use Database\Seeders\Support\DemoWoSpec;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkOrderEstimateSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Estimasi versi 1 untuk setiap WO; versi 2 pada beberapa WO untuk BR-09.
     * Estimasi disetujui selalu mencatat disetujui_at (BR-15).
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kasir')->value('id');

        foreach (DemoWoSpec::indeks() as $i) {
            $wo = WorkOrder::with(['services.service', 'parts.product'])
                ->where('nomor_wo', DemoWoSpec::nomorWo($i))
                ->firstOrFail();

            $rincianPenuh = [
                'jasa' => $wo->services->map(fn ($s) => [
                    'nama' => $s->service->nama_jasa ?? '-',
                    'jumlah' => $s->jumlah,
                    'harga' => $s->harga,
                    'subtotal' => $s->subtotal,
                ])->values()->all(),
                'sparepart' => $wo->parts->map(fn ($p) => [
                    'nama' => $p->product->name ?? '-',
                    'jumlah' => $p->jumlah,
                    'harga' => $p->harga,
                    'subtotal' => $p->subtotal,
                ])->values()->all(),
            ];

            $tanggalMasuk = $wo->tanggal_masuk->copy();
            $revisiBiayaNaik = in_array($wo->status, [WorkOrder::STATUS_PAID, WorkOrder::STATUS_COMPLETED], true)
                && $i % 5 === 0;

            if ($revisiBiayaNaik) {
                // Versi 1 hanya jasa; saat pengerjaan ditambah sparepart -> versi 2 (BR-09).
                $disetujuiPertama = $tanggalMasuk->copy()->addMinutes(30)->min(now()->subMinutes(20));

                WorkOrderEstimate::firstOrCreate(
                    ['work_order_id' => $wo->id, 'versi' => 1],
                    [
                        'rincian' => ['jasa' => $rincianPenuh['jasa'], 'sparepart' => []],
                        'total_estimasi' => $wo->total_jasa,
                        'status' => WorkOrderEstimate::STATUS_APPROVED,
                        'disetujui_at' => $disetujuiPertama,
                        'created_by' => $createdBy,
                    ]
                );

                WorkOrderEstimate::firstOrCreate(
                    ['work_order_id' => $wo->id, 'versi' => 2],
                    [
                        'rincian' => $rincianPenuh,
                        'total_estimasi' => $wo->total_biaya,
                        'status' => WorkOrderEstimate::STATUS_APPROVED,
                        'disetujui_at' => $tanggalMasuk->copy()->addHours(3)->min(now()->subMinutes(10)),
                        'created_by' => $createdBy,
                    ]
                );

                continue;
            }

            $statusEstimasi = match ($wo->status) {
                WorkOrder::STATUS_IN_PROGRESS, WorkOrder::STATUS_COMPLETED, WorkOrder::STATUS_PAID => WorkOrderEstimate::STATUS_APPROVED,
                WorkOrder::STATUS_CANCELLED => WorkOrderEstimate::STATUS_REJECTED,
                default => WorkOrderEstimate::STATUS_SUBMITTED,
            };

            WorkOrderEstimate::firstOrCreate(
                ['work_order_id' => $wo->id, 'versi' => 1],
                [
                    'rincian' => $rincianPenuh,
                    'total_estimasi' => $wo->total_biaya,
                    'status' => $statusEstimasi,
                    'disetujui_at' => $statusEstimasi === WorkOrderEstimate::STATUS_APPROVED
                        ? $tanggalMasuk->copy()->addMinutes(45)->min(now()->subMinutes(10))
                        : null,
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
