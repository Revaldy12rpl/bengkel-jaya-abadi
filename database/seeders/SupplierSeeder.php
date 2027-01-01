<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 20 distributor fiktif sparepart motor (idempoten berdasarkan nama).
     */
    public function run(): void
    {
        $createdBy = (string) User::where('username', 'kepala')->value('id');

        $daftar = [
            'PT Sumber Sparepart Nusantara',
            'CV Harmoni Motor Parts',
            'PT Sinar Abadi Autoparts',
            'CV Mitra Jaya Komponen',
            'PT Bumi Raya Sparepart',
            'CV Berkah Motor Distribusi',
            'PT Nusantara Oli & Pelumas',
            'CV Pusat Ban Nusantara',
            'PT Triarga Komponen Motor',
            'CV Maju Bersama Sparepart',
            'PT Duta Motor Supply',
            'CV Primajaya Autoparts',
            'PT Sentosa Sparepartindo',
            'CV Cahaya Motor Parts',
            'PT Global Motor Komponen',
            'CV Rejeki Nomor Sparepart',
            'PT Aneka Jaya Distribusi',
            'CV Teguh Motor Supply',
            'PT Paramita Otomotif Nusantara',
            'CV Lestari Motor Parts',
        ];

        foreach ($daftar as $i => $nama) {
            Supplier::firstOrCreate(
                ['name' => $nama],
                [
                    'mobile_no' => '0812'.sprintf('%08d', 10000001 + $i),
                    'email' => 'supplier'.($i + 1).'@contoh.test',
                    'address' => 'Jl. Raya Industri No. '.($i + 3).', Bandung',
                    'status' => 'aktif',
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
