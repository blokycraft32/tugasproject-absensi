<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini untuk diisi data melalui perintah ::create()
    protected $fillable = [
        'user_id',
        'jenis_izin',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'file_bukti',
        'status'
    ];

    // Relasi untuk menghubungkan cuti dengan siapa pegawai yang mengajukannya
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}