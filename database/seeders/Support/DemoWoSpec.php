<?php

namespace Database\Seeders\Support;

use Carbon\Carbon;

/**
 * Spesifikasi deterministik 30 Work Order demo agar WorkOrderSeeder,
 * WorkOrderEstimateSeeder, dan WorkOrderPaymentSeeder tetap selaras dan idempoten.
 */
class DemoWoSpec
{
    /**
     * 20 dibayar, 3 selesai, 3 dikerjakan, 2 menunggu, 2 dibatalkan.
     */
    public static function statuses(): array
    {
        return [
            'dibayar', 'dibayar', 'selesai', 'dibayar', 'dikerjakan',
            'dibayar', 'dibayar', 'menunggu', 'dibayar', 'dibatalkan',
            'dibayar', 'dibayar', 'selesai', 'dibayar', 'dikerjakan',
            'dibayar', 'dibayar', 'dibayar', 'menunggu', 'dibatalkan',
            'dibayar', 'dibayar', 'selesai', 'dibayar', 'dikerjakan',
            'dibayar', 'dibayar', 'dibayar', 'dibayar', 'dibayar',
        ];
    }

    /**
     * 30 keluhan servis fiktif berbahasa Indonesia.
     */
    public static function keluhan(): array
    {
        return [
            'Mesin susah dinyalakan pada pagi hari',
            'Rem depan terasa blong saat pengereman',
            'Oli mesin cepat berkurang dan muncul asap knalpot',
            'Suara kasar dari area CVT saat akselerasi',
            'Lampu depan salah satu tidak menyala',
            'Aki sering tekor setelah diparkir semalam',
            'Ban belakang mulai botak dan terasa licin',
            'Mesin overheating saat macet panjang',
            'Karburator / injektor tersumbat sehingga tarikan tersendat',
            'Shock depan berbunyi saat melewati jalan berlubang',
            'Busi sering basah dan mesin brebet',
            'Rantai kendor dan berisik saat dikendarai',
            'Kampas rem belakang sudah menipis',
            'Handle rem terasa terlalu dalam',
            'Kaca spion kanan retak dan perlu diganti',
            'Mesin bergetar kuat saat idle',
            'Tangki bocor kecil di sambungan selang bensin',
            'V-belt mulai retak dan perlu diganti',
            'Velg depan sedikit bengkok setelah terkenal jalan rusak',
            'Sistem kelistrikan korslet saat lampu sen dinyalakan',
            'Servis berkala 10.000 km sesuai buku panduan',
            'Pembersihan filter udara dan pengecekan busi',
            'Tarikan atas terasa drop saat rpm tinggi',
            'Knalpot berkarat dan bau bensin tidak terbakar',
            'Cakram rem depan tergores dalam',
            'Ban depan terkena paku dan perlu tambal',
            'Roda belakang tidak sejajar saat melaju',
            'Aki baru dipasang tapi indikator masih redup',
            'Per CVT lemah sehingga perpindahan terasa kasar',
            'General check-up sebelum perjalanan jauh',
        ];
    }

    public static function indeks(): array
    {
        return range(0, 29);
    }

    /**
     * 1 s.d. 175 hari yang lalu (~6 bulan terakhir), selalu di masa lalu.
     */
    public static function tanggalMasuk(int $i): Carbon
    {
        return now()->subDays(1 + $i * 6)->setTime(8 + ($i % 5), ($i * 7) % 60);
    }

    /**
     * Blok nomor WO demo (0101+), tidak bentrok dengan WO manual WO-YYYY-0001.
     */
    public static function nomorWo(int $i): string
    {
        return sprintf('WO-%d-%04d', self::tanggalMasuk($i)->year, 101 + $i);
    }

    public static function tanggalSelesai(int $i): Carbon
    {
        return self::tanggalMasuk($i)->copy()
            ->addHours(8 + ($i % 13))
            ->min(now()->subMinutes(10));
    }

    public static function tanggalBayar(int $i): Carbon
    {
        return self::tanggalSelesai($i)->copy()
            ->addHours(1 + ($i % 5))
            ->min(now()->subMinutes(5));
    }
}
