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
    Schema::create('utangs', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke tabel debiturs
        $table->foreignId('debitur_id')->constrained('debiturs')->onDelete('cascade');
        $table->decimal('jumlah_utang', 15, 2); // Contoh: 1000000.00
        $table->date('tanggal_jatuh_tempo');
        // Status: 'BELUM_LUNAS', 'LUNAS'
        $table->enum('status', ['BELUM_LUNAS', 'LUNAS'])->default('BELUM_LUNAS');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utangs');
    }
};
