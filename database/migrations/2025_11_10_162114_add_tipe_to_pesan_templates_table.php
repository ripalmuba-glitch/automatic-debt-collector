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
        Schema::table('pesan_templates', function (Blueprint $table) {
            // Menambahkan kolom 'tipe'
            // Nilai yang diizinkan hanya 'TEXT' atau 'PDF'
            $table->enum('tipe', ['TEXT', 'PDF'])->default('TEXT')->after('isi_pesan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesan_templates', function (Blueprint $table) {
            // Menghapus kolom 'tipe' jika rollback
            $table->dropColumn('tipe');
        });
    }
};
