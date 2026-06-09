<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->time('jam_masuk')->default('08:00:00');
            $table->time('jam_pulang')->default('16:00:00');
            $table->string('latitude')->default('-6.2000000');
            $table->string('longitude')->default('116.2000000');
            $table->integer('radius')->default(100);
            $table->text('pengumuman')->nullable();
            $table->boolean('is_pengumuman_aktif')->default(false);
            $table->timestamps();
        });

        // Membuat tabel system_logs
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->string('pesan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('system_logs');
    }
};