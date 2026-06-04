<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'jam_masuk', 'jam_pulang', 'latitude', 'longitude', 'radius', 'pengumuman', 'is_pengumuman_aktif'
    ];
}