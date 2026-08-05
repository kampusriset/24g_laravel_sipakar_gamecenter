<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Data diambil dari dump SQL asli (public.pelanggan) — 4 pola unik yang
     * di file lama diulang berkali-kali.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Andi', 'alamat' => 'Jl. Melati No. 1, Jakarta', 'total_waktu' => 20],
            ['nama' => 'Toni', 'alamat' => 'Jl. Mawar No. 2, Bandung', 'total_waktu' => 5],
            ['nama' => 'Rani', 'alamat' => 'Jl. Anggrek No. 3, Surabaya', 'total_waktu' => 15],
            ['nama' => 'Mimi', 'alamat' => 'Jl. Tulip No. 4, Yogyakarta', 'total_waktu' => 3],
        ];

        foreach ($data as $row) {
            Pelanggan::create($row);
        }
    }
}
