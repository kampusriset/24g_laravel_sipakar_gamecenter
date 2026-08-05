<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Gaming Center',
            'email' => 'admin@gamingcenter.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@gamingcenter.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->call([
            KaryawanSeeder::class,
            DataPcSeeder::class,
            PelangganSeeder::class,
            PembayaranSeeder::class,
        ]);
    }
}
