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
    Schema::create('log_penagihans', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel utangs
        $table->foreignId('utang_id')->constrained('utangs')->onDelete('cascade');
        $table->timestamp('tanggal_kirim');
        // Status: 'TERKIRIM', 'GAGAL', 'ANTRIAN'
        $table->enum('status_kirim', ['ANTRIAN', 'TERKIRIM', 'GAGAL'])->default('ANTRIAN');
        $table->text('isi_pesan_terkirim');
        $table->text('respon_api')->nullable(); // Untuk menyimpan respons dari API WhatsApp
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_penagihans');
    }
};
