<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Satuan sparepart yang dipakai products.unit_id.
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kepala')->value('id');

        foreach (['Botol', 'Liter', 'Buah', 'Set', 'Pasang'] as $nama) {
            Unit::firstOrCreate(
                ['name' => $nama],
                ['status' => 1, 'created_by' => $createdBy]
            );
        }
    }
}
