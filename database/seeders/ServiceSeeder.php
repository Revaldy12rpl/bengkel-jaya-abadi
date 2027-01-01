<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 20 tarif jasa servis motor (idempoten berdasarkan nama_jasa).
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kepala')->value('id');

        $daftar = [
            ['Ganti Oli Mesin Rutin', 35000.00, 'Pengurasan oli lama dan pengisian oli sesuai spesifikasi pabrik', 'aktif'],
            ['Tune Up Mesin', 75000.00, 'Pengecekan dan penyesuaian mesin agar tarikan kembali normal', 'aktif'],
            ['Servis Rem Depan & Belakang', 50000.00, 'Pembersihan, pelumasan, dan penyetelan sistem rem', 'aktif'],
            ['Pasang Kampas Rem', 40000.00, 'Pembongkaran dan pemasangan kampas rem depan atau belakang', 'aktif'],
            ['Ganti Busi', 25000.00, 'Pengecekan celah dan penggantian busi mesin', 'aktif'],
            ['Servis CVT Lengkap', 110000.00, 'Pembersihan rumah CVT, roller, dan per CVT', 'aktif'],
            ['Ganti V-Belt', 60000.00, 'Pembongkaran CVT dan pemasangan V-belt baru', 'aktif'],
            ['Balancing Roda', 30000.00, 'Penyeimbangan roda depan dan belakang', 'aktif'],
            ['Tambal Ban Tubeless', 20000.00, 'Penambalan kebocoran ban tanpa membongkar velg', 'aktif'],
            ['Pasang Aki Baru', 30000.00, 'Pengecekan sistem pengisian dan pemasangan aki', 'aktif'],
            ['Cek Kelistrikan Motor', 45000.00, 'Diagnosa kabel, sekering, lampu, dan alternator', 'aktif'],
            ['Bersihkan Injektor', 85000.00, 'Pembersihan injektor dan kalibrasi suplai bahan bakar', 'aktif'],
            ['Pasang Shock Depan', 65000.00, 'Penggantian shock depan dan penyetelan suspensi', 'aktif'],
            ['Ganti Rantai & Sprocket', 90000.00, 'Pemasangan rantai dan gir depan/belakang baru', 'aktif'],
            ['Bersihkan Filter Udara', 20000.00, 'Pembersihan atau penggantian elemen filter udara', 'aktif'],
            ['Ganti Lampu Depan', 25000.00, 'Pemasangan bohlam atau unit lampu depan baru', 'aktif'],
            ['Servis Radiator', 70000.00, 'Pembersihan radiator dan penggantian cairan pendingin', 'aktif'],
            ['Pasang Ban Baru', 35000.00, 'Pembongkaran dan pemasangan ban depan atau belakang', 'aktif'],
            ['Pembersihan Karburator', 80000.00, 'Pembongkaran, pembersihan, dan penyetelan karburator', 'nonaktif'],
            ['General Check-Up', 55000.00, 'Pengecekan menyeluruh sebelum perjalanan jauh', 'aktif'],
        ];

        foreach ($daftar as [$namaJasa, $tarif, $deskripsi, $status]) {
            Service::firstOrCreate(
                ['nama_jasa' => $namaJasa],
                [
                    'tarif' => $tarif,
                    'deskripsi' => $deskripsi,
                    'status' => $status,
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
