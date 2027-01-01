<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 24 sparepart motor dengan harga_jual dan stok awal.
     * Stok awal sengaja cukup besar agar pemakaian demo tidak membuat stok minus.
     * Perubahan stok selanjutnya hanya lewat StockService di WorkOrderSeeder.
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kasir')->value('id');

        $unitIds = Unit::pluck('id', 'name');
        $categoryIds = Category::pluck('id', 'name');
        $supplierIds = Supplier::pluck('id', 'name')->values();

        // [nama, harga_jual, stok awal, satuan, kategori, indeks supplier]
        $daftar = [
            ['Oli Mesin 10W-30 Synthetic 1 Liter', 68000.00, 120, 'Botol', 'Oli & Cairan', 0],
            ['Oli Mesin 20W-50 Mineral 1 Liter', 52000.00, 100, 'Botol', 'Oli & Cairan', 6],
            ['Oli Gardan 80W-90 250 ml', 32000.00, 90, 'Botol', 'Oli & Cairan', 0],
            ['Cairan Radiator Coolant 1 Liter', 45000.00, 80, 'Botol', 'Oli & Cairan', 6],
            ['Filter Udara Standar', 28000.00, 110, 'Buah', 'Mesin', 1],
            ['Busi Standar NGK', 22000.00, 150, 'Buah', 'Kelistrikan', 2],
            ['Busi Iridium', 58000.00, 90, 'Buah', 'Kelistrikan', 2],
            ['Kampas Rem Depan', 48000.00, 100, 'Set', 'Rem', 3],
            ['Kampas Rem Belakang', 42000.00, 100, 'Set', 'Rem', 3],
            ['Cakram Rem Depan', 135000.00, 60, 'Buah', 'Rem', 8],
            ['Aki Motor 12V 5Ah', 185000.00, 70, 'Buah', 'Kelistrikan', 12],
            ['Bohlam Lampu Depan H4 35W', 38000.00, 120, 'Buah', 'Kelistrikan', 13],
            ['Lampu Sen Depan', 24000.00, 110, 'Buah', 'Kelistrikan', 13],
            ['Ban Luar Depan 80/90-17', 215000.00, 60, 'Pasang', 'Ban & Velg', 7],
            ['Ban Luar Belakang 90/90-17', 235000.00, 60, 'Pasang', 'Ban & Velg', 7],
            ['Ban Dalam 90/90-17', 48000.00, 90, 'Buah', 'Ban & Velg', 7],
            ['Rantai Drive 428H', 115000.00, 70, 'Buah', 'CVT & Transmisi', 10],
            ['Sprocket Depan 14T', 55000.00, 80, 'Buah', 'CVT & Transmisi', 10],
            ['Sprocket Belakang 42T', 78000.00, 70, 'Buah', 'CVT & Transmisi', 10],
            ['Shock Depan Original', 265000.00, 50, 'Pasang', 'Suspensi & Rangka', 16],
            ['Shock Belakang Gas', 195000.00, 55, 'Pasang', 'Suspensi & Rangka', 16],
            ['V-Belt CVT', 95000.00, 85, 'Buah', 'CVT & Transmisi', 14],
            ['Roller CVT 13 gram', 65000.00, 80, 'Set', 'CVT & Transmisi', 14],
            ['Per CVT Standar', 42000.00, 90, 'Buah', 'CVT & Transmisi', 14],
        ];

        foreach ($daftar as [$nama, $hargaJual, $stokAwal, $unit, $kategori, $supplierIdx]) {
            Product::firstOrCreate(
                ['name' => $nama],
                [
                    'harga_jual' => $hargaJual,
                    'quantity' => $stokAwal,
                    'status' => 1,
                    'unit_id' => $unitIds[$unit],
                    'category_id' => $categoryIds[$kategori],
                    'supplier_id' => $supplierIds[$supplierIdx],
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
