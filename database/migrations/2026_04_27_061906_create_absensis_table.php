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
    Schema::create('absensis', function (Blueprint $table) {
        $table->id();
        // Menyambungkan data absen dengan siapa yang login (Pegawai)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        // Data inti absensi
        $table->date('tanggal');
        $table->time('jam_masuk')->nullable();
        $table->time('jam_pulang')->nullable();
        $table->string('status'); // Isinya nanti: Hadir, Telat, atau Sakit
        $table->string('lokasi'); // Menyimpan titik koordinat GPS
        $table->longText('foto'); // Pakai longText karena foto wajah ukurannya besar
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
