<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Data diambil dari dump SQL asli (gaming center.pembayaran). Di dump
     * asli id_pelanggan-nya NULL semua, di sini dihubungkan ke pelanggan
     * lewat kecocokan nama supaya relasi bisa didemokan.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Andi', 'pembayaran' => 100000, 'denda' => 0],
            ['nama' => 'Toni', 'pembayaran' => 25000, 'denda' => 5000],
            ['nama' => 'Rani', 'pembayaran' => 75000, 'denda' => 0],
            ['nama' => 'Mimi', 'pembayaran' => 0, 'denda' => 15000],
        ];

        foreach ($data as $row) {
            $pelanggan = Pelanggan::where('nama', $row['nama'])->first();

            Pembayaran::create([
                'id_pelanggan' => $pelanggan?->id_pelanggan,
                'nama' => $row['nama'],
                'pembayaran' => $row['pembayaran'],
                'denda' => $row['denda'],
                // total_bayar otomatis dihitung ulang oleh model (booted saving)
                'total_bayar' => $row['pembayaran'] + $row['denda'],
            ]);
        }
    }
}
