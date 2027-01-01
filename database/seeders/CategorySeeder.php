<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Kategori sparepart motor yang dipakai products.category_id.
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kepala')->value('id');

        $kategori = [
            'Oli & Cairan',
            'Rem',
            'Kelistrikan',
            'Mesin',
            'Ban & Velg',
            'Suspensi & Rangka',
            'CVT & Transmisi',
        ];

        foreach ($kategori as $nama) {
            Category::firstOrCreate(
                ['name' => $nama],
                ['status' => 1, 'created_by' => $createdBy]
            );
        }
    }
}
