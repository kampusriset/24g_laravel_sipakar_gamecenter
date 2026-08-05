<?php

namespace Database\Seeders;

use App\Models\DataPc;
use Illuminate\Database\Seeder;

class DataPcSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_pc' => 'PC-01',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-02',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-03',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-04',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-05',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-06',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-07',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-08',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-09',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-10',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-11',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-12',
                'spek' => 'Ryzen 5 5600 | RAM 32 GB | RTX 3050 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-13',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-14',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
            [
                'kode_pc' => 'PC-15',
                'spek' => 'Ryzen 9 7900X | RAM 32 GB | RTX 4070 | SSD 1 TB',
                'status' => 'Tidak Digunakan',
            ],
        ];

        foreach ($data as $pc) {
            DataPc::create($pc);
        }
    }
}