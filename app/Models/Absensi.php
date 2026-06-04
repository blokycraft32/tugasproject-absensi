<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // PASTIKAN BARIS INI LENGKAP
    protected $fillable = [
        'user_id', 
        'tanggal', 
        'jam_masuk', 
        'jam_pulang', 
        'status', 
        'lokasi',       // <--- Tambahkan ini
        'tipe_lokasi',  // <--- Tambahkan ini
        'foto'          // <--- Tambahkan ini
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    // 3. BONUS: Menyambungkan Absensi ke Shift (Untuk persiapan nanti)
    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}