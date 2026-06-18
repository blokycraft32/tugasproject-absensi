<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        // Contoh: Ambil user pertama yang ada (biasanya admin)
        $admin = \App\Models\User::where('role', 'admin')->first();
        if ($admin) {
            \App\Models\AdminProfile::updateOrCreate(
                ['user_id' => $admin->id],
                ['jabatan_khusus' => 'Kepala HRD']
            );
        }

        // Contoh: Ambil user pegawai
        $pegawai = \App\Models\User::where('role', 'pegawai')->first();
        if ($pegawai) {
            \App\Models\PegawaiProfile::updateOrCreate(
                ['user_id' => $pegawai->id],
                ['departemen' => 'IT', 'shift_kerja' => 'Pagi']
            );
        }
    }
}
