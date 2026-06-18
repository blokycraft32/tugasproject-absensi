<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiProfile extends Model
{
    // Ini kuncinya agar data bisa disimpan ke database
    protected $fillable = ['user_id', 'departemen', 'shift_kerja'];

    // Hubungan ke tabel Users (supaya bisa manggil $pegawai->user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}