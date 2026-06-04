<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Helpdesk extends Model
{
    use HasFactory;

    // INI DIA DAFTAR TAMU VIP-NYA (Kolom yang diizinkan untuk diisi otomatis)
    protected $fillable = [
        'user_id',
        'jenis_kendala',
        'deskripsi',
        'file_bukti',
        'status'
    ];
}