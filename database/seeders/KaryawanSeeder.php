<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    /**
     * Data diambil dari dump SQL asli (public.karyawan) — 5 pola unik yang
     * di file lama diulang berkali-kali.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Mamat', 'alamat' => 'Jl. Sehat No. 10', 'job' => 'Cleaning Service'],
            ['nama' => 'Rara', 'alamat' => 'Jl. Bersih No. 11', 'job' => 'Cleaning Service'],
            ['nama' => 'tutu', 'alamat' => 'JL. Wangi no. 2', 'job' => 'Tukang Service'],
            ['nama' => 'Amat', 'alamat' => 'Jl. Cepat No. 12', 'job' => 'Admin'],
            ['nama' => 'Ani', 'alamat' => 'Jl. Sigap No. 13', 'job' => 'Admin'],
        ];

        foreach ($data as $row) {
            Karyawan::create($row);
        }
    }
}
