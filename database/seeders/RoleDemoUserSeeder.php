<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleDemoUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun demo untuk tiga role (idempoten, tanpa menghapus data yang ada).
     */
    public function run(): void
    {
        $accounts = [
            [
                'username' => 'kasir',
                'name' => 'Kasir Jaya Abadi',
                'email' => 'kasir@bengkel.test',
                'role' => User::ROLE_KASIR,
            ],
            [
                'username' => 'mekanik',
                'name' => 'Mekanik Jaya Abadi',
                'email' => 'mekanik@bengkel.test',
                'role' => User::ROLE_MEKANIK,
            ],
            [
                'username' => 'kepala',
                'name' => 'Kepala Bengkel',
                'email' => 'kepala@bengkel.test',
                'role' => User::ROLE_KEPALA_BENGKEL,
            ],
        ];

        $users = [];
        foreach ($accounts as $account) {
            $users[$account['role']] = User::updateOrCreate(
                ['username' => $account['username']],
                array_merge($account, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ])
            );
        }

        // Hubungkan akun mekanik ke data mekanik agar WorkOrderPolicy::workOn dapat diuji
        Mechanic::firstOrCreate(
            ['user_id' => $users[User::ROLE_MEKANIK]->id],
            [
                'nama' => 'Budi Santoso',
                'telepon' => '081234567890',
                'status' => 'aktif',
                'created_by' => $users[User::ROLE_KEPALA_BENGKEL]->id,
            ]
        );
    }
}
