<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('blackout_dates', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal')->unique();
        $table->string('keterangan'); // Contoh: "Audit Internal" atau "Rilis Produk"
        $table->timestamps();
     });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blackout_dates');
    }
};
