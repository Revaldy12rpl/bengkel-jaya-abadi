<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPayment;
use Database\Seeders\Support\DemoWoSpec;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkOrderPaymentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Pembayaran hanya untuk 20 WO berstatus dibayar (BR-11, BR-12).
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kasir')->value('id');
        $metodeDaftar = ['tunai', 'transfer', 'qris'];

        foreach (DemoWoSpec::indeks() as $i) {
            if (DemoWoSpec::statuses()[$i] !== WorkOrder::STATUS_PAID) {
                continue;
            }

            $wo = WorkOrder::where('nomor_wo', DemoWoSpec::nomorWo($i))->firstOrFail();
            $totalTagihan = $wo->total_biaya;
            $metode = $metodeDaftar[$i % count($metodeDaftar)];

            // Sebagian pembayaran tunai dibulatkan ke atas agar kembalian terlihat.
            $jumlahBayar = ($metode === 'tunai' && $i % 2 === 0)
                ? ceil($totalTagihan / 10000) * 10000
                : $totalTagihan;

            WorkOrderPayment::firstOrCreate(
                ['work_order_id' => $wo->id],
                [
                    'tanggal_bayar' => DemoWoSpec::tanggalBayar($i),
                    'metode' => $metode,
                    'total_tagihan' => $totalTagihan,
                    'jumlah_bayar' => $jumlahBayar,
                    'kembalian' => $jumlahBayar - $totalTagihan,
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
