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
    Schema::create('pesan_templates', function (Blueprint $table) {
        $table->id();
        $table->string('nama_template', 50)->unique();
        // Gunakan tipe data text karena pesan bisa panjang
        $table->text('isi_pesan');
        // Contoh placeholder: Selamat pagi {{nama_debitur}}, utang Anda sebesar Rp{{jumlah_utang}} akan jatuh tempo pada {{tanggal_jatuh_tempo}}.
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_templates');
    }
};
