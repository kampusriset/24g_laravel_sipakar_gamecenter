<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel Pembayaran
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            // Relasi ke pelanggan
            $table->foreignId('id_pelanggan')
                ->constrained('pelanggan', 'id_pelanggan')
                ->cascadeOnDelete();

            // Relasi ke Data PC
            $table->foreignId('id_pc')
                ->constrained('data_pc', 'id_pc')
                ->cascadeOnDelete();

            // Nama pelanggan (otomatis)
            $table->string('nama', 100);

            // Lama bermain (jam)
            $table->unsignedInteger('total_waktu');

            // Tarif per jam
            $table->unsignedInteger('harga_per_jam');

            // Total pembayaran
            $table->unsignedInteger('total_bayar');

            // Waktu mulai bermain
            $table->dateTime('waktu_mulai');

            // Waktu selesai bermain
            $table->dateTime('waktu_selesai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};