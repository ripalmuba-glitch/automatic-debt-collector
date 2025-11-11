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
    Schema::create('debiturs', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        // Pastikan ini unik, dan gunakan format internasional (e.g., 62812xxxx)
        $table->string('nomor_wa', 15)->unique();
        $table->string('email')->nullable();
        $table->timestamps(); // created_at dan updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debiturs');
    }
};
