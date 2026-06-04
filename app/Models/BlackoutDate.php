<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlackoutDate extends Model
{
    // Cukup 2 kolom ini saja yang jadi Tamu VIP untuk Blackout Date
    protected $fillable = ['tanggal', 'keterangan'];
}