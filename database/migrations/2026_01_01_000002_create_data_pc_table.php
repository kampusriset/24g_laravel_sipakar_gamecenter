<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel Data PC
     */
    public function up(): void
    {
        Schema::create('data_pc', function (Blueprint $table) {
            $table->id('id_pc');

            $table->string('kode_pc', 20)->unique();

            $table->text('spek');

            $table->enum('status', [
                'Digunakan',
                'Tidak Digunakan',
            ])->default('Tidak Digunakan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pc');
    }
};