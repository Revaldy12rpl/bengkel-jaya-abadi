<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MechanicSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Empat mekanik; satu terhubung ke akun demo "mekanik" dari RoleDemoUserSeeder.
     */
    public function run(): void
    {
        $kepalaId = User::where('username', 'kepala')->value('id');
        $mekanikUser = User::where('username', 'mekanik')->first();

        // Sama dengan entri RoleDemoUserSeeder: firstOrCreate tidak menggandakan data.
        Mechanic::firstOrCreate(
            $mekanikUser ? ['user_id' => $mekanikUser->id] : ['nama' => 'Budi Santoso'],
            [
                'user_id' => $mekanikUser?->id,
                'nama' => 'Budi Santoso',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Mekanik No. 10, Bandung',
                'status' => Mechanic::STATUS_ACTIVE,
                'created_by' => $kepalaId,
            ]
        );

        $lainnya = [
            ['Agus Setiawan', '081234567891', 'Jl. Mekanik No. 12, Bandung'],
            ['Dedi Kurniawan', '081234567892', 'Jl. Mekanik No. 14, Bandung'],
            ['Rizky Pratama', '081234567893', 'Jl. Mekanik No. 16, Bandung'],
        ];

        foreach ($lainnya as [$nama, $telepon, $alamat]) {
            Mechanic::firstOrCreate(
                ['nama' => $nama],
                [
                    'user_id' => null,
                    'telepon' => $telepon,
                    'alamat' => $alamat,
                    'status' => Mechanic::STATUS_ACTIVE,
                    'created_by' => $kepalaId,
                ]
            );
        }
    }
}
