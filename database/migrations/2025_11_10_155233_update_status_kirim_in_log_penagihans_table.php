<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('log_penagihans', function (Blueprint $table) {
            // Ubah tipe kolom dari ENUM atau yang lebih pendek menjadi VARCHAR(50)
            // Pastikan Anda sudah menginstal doctrine/dbal jika menggunakan metode change()
            $table->string('status_kirim', 50)->default('ANTRIAN')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('log_penagihans', function (Blueprint $table) {
            // Mengembalikan ke ENUM atau tipe data yang lebih pendek jika Anda tahu tipe data sebelumnya.
            // Jika sebelumnya ENUM, ini akan menjadi:
            // $table->enum('status_kirim', ['ANTRIAN', 'TERKIRIM', 'GAGAL'])->default('ANTRIAN')->change();
        });
    }
};
