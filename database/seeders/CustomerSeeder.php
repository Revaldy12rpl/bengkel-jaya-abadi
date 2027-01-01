<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 24 pelanggan fiktif berbahasa Indonesia (idempoten berdasarkan mobile_no).
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kasir')->value('id');

        $daftar = [
            ['Andi Pratama', 'Jl. Merdeka No. 12, Bandung'],
            ['Rina Wijaya', 'Jl. Cihapit No. 8, Bandung'],
            ['Budi Kurniawan', 'Jl. Dago Asri No. 21, Bandung'],
            ['Siti Rahmawati', 'Jl. Cikutra No. 45, Bandung'],
            ['Agus Salim', 'Jl. Soekarno Hatta No. 77, Bandung'],
            ['Dewi Anggraini', 'Jl. Riau No. 19, Bandung'],
            ['Hendra Gunawan', 'Jl. Setiabudi No. 33, Bandung'],
            ['Putri Maharani', 'Jl. Braga No. 56, Bandung'],
            ['Rizky Ramadhan', 'Jl. Pasteur No. 14, Bandung'],
            ['Lina Marlina', 'Jl. Sukabumi No. 9, Bandung'],
            ['Fajar Nugroho', 'Jl. Padjadjaran No. 27, Bandung'],
            ['Nur Aisyah', 'Jl. Banjarsari No. 41, Bandung'],
            ['Yusuf Hidayat', 'Jl. Cimahi Raya No. 63, Bandung'],
            ['Maya Sari', 'Jl. Kebon Jeruk No. 5, Bandung'],
            ['Dedi Supriadi', 'Jl. Cengkareng No. 18, Bandung'],
            ['Eka Putri', 'Jl. Taman Sari No. 24, Bandung'],
            ['Taufik Hidayat', 'Jl. Babakan Sari No. 52, Bandung'],
            ['Wulan Dari', 'Jl. Cisaranten No. 11, Bandung'],
            ['Arif Setiawan', 'Jl. Ujung Berung No. 88, Bandung'],
            ['Fitri Handayani', 'Jl. Cibiru No. 36, Bandung'],
            ['Bayu Saputra', 'Jl. Batu Ceper No. 7, Bandung'],
            ['Suci Ramadhani', 'Jl. Kopo No. 91, Bandung'],
            ['Irfan Maulana', 'Jl. Soreang Raya No. 15, Bandung'],
            ['Gita Permata', 'Jl. Dayeuhkolot No. 29, Bandung'],
        ];

        foreach ($daftar as $i => [$nama, $alamat]) {
            Customer::firstOrCreate(
                ['mobile_no' => '0813'.sprintf('%08d', 20000001 + $i)],
                [
                    'name' => $nama,
                    'email' => 'pelanggan'.($i + 1).'@contoh.test',
                    'address' => $alamat,
                    'status' => 1,
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
