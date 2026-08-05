<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan:
     * - role: 'admin' & 'pelanggan' (2 role wajib sesuai poin fitur #1)
     * - google_id + avatar: dipakai untuk login Google (Socialite, poin fitur #2)
     * - password dibuat nullable karena user yang login via Google tidak
     *   pernah mengisi password.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('pelanggan')->after('email');
            $table->string('google_id')->nullable()->unique()->after('role');
            $table->string('avatar')->nullable()->after('google_id');
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'google_id', 'avatar']);
        });
    }
};
