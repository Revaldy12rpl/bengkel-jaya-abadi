<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * 24 kendaraan dengan plat nomor unik (idempoten berdasarkan plat_nomor).
     */
    public function run(): void
    {
        $createdBy = User::where('username', 'kasir')->value('id');
        $customers = Customer::orderBy('id')->get()->values();

        $kodePlat = [
            'ABC', 'ABD', 'ABE', 'ABF', 'ABG', 'ABH', 'ABJ', 'ABK',
            'ABL', 'ABM', 'ABN', 'ABP', 'ABR', 'ABS', 'ABT', 'ABU',
            'ABV', 'ABW', 'ABX', 'ABY', 'ABZ', 'BAA', 'BAB', 'BAC',
        ];

        $kendaraan = [
            ['Honda', 'Beat', 2022],
            ['Honda', 'Vario 125', 2021],
            ['Honda', 'PCX 160', 2023],
            ['Honda', 'CBR 150R', 2020],
            ['Honda', 'Supra X 125', 2019],
            ['Honda', 'Scoopy', 2022],
            ['Honda', 'Click 125i', 2021],
            ['Honda', 'ADV 160', 2024],
            ['Yamaha', 'NMAX 155', 2023],
            ['Yamaha', 'Mio M3', 2018],
            ['Yamaha', 'Aerox 155', 2022],
            ['Yamaha', 'Vega Force', 2017],
            ['Yamaha', 'RX-King', 2016],
            ['Yamaha', 'R15', 2023],
            ['Yamaha', 'Fazzio', 2024],
            ['Suzuki', 'Nex II', 2020],
            ['Suzuki', 'Address', 2019],
            ['Suzuki', 'GSX-R150', 2022],
            ['Suzuki', 'Satria FU 150', 2018],
            ['Kawasaki', 'Ninja 250', 2019],
            ['Vespa', 'Primavera 150', 2021],
            ['Vespa', 'Sprint 150', 2023],
            ['Yamaha', 'Lexi 125', 2022],
            ['Honda', 'Vario 160', 2024],
        ];

        foreach ($kendaraan as $i => [$merek, $model, $tahun]) {
            $platNomor = sprintf('B %04d %s', 1001 + $i * 37, $kodePlat[$i]);

            Vehicle::firstOrCreate(
                ['plat_nomor' => $platNomor],
                [
                    'customer_id' => $customers[$i % $customers->count()]->id,
                    'merek' => $merek,
                    'model' => $model,
                    'tahun' => $tahun,
                    'status' => in_array($i, [10, 20], true) ? Vehicle::STATUS_INACTIVE : Vehicle::STATUS_ACTIVE,
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}
