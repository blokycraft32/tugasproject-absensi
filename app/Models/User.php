<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\AdminProfile;
use App\Models\PegawaiProfile;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function pegawaiProfile() {
        return $this->hasOne(PegawaiProfile::class);
    }
    public function adminProfile() {
        return $this->hasOne(AdminProfile::class);
    }
    // ==========================================
    // TARUH DAFTAR TAMU VIP-NYA DI SINI!
    // ==========================================
    protected $fillable = [
        'name',
        'email', // Ini kita pakai sebagai NIK
        'password',
        'email_karyawan',
        'no_hp',
        'role',
        'jabatan',
        'status_akun',
    ];

    // Menyembunyikan data sensitif agar tidak bocor
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        public function pegawai() {
        return $this->hasOne(PegawaiProfile::class);
    }

    public function admin() {
        return $this->hasOne(AdminProfile::class);
    }

}