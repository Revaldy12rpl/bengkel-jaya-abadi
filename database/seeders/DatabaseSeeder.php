<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(RoleDemoUserSeeder::class);
        $this->call([
            UnitSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            CustomerSeeder::class,
            MechanicSeeder::class,
            ServiceSeeder::class,
            ProductSeeder::class,
            VehicleSeeder::class,
            WorkOrderSeeder::class,
            WorkOrderEstimateSeeder::class,
            WorkOrderPaymentSeeder::class,
        ]);
    }
}
