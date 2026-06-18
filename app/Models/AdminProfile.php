<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    // Ini kuncinya agar data bisa disimpan ke database
    protected $fillable = ['user_id', 'jabatan_khusus'];

    // Hubungan ke tabel Users
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}