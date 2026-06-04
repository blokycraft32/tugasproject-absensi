<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $admins = [
        ['name' => 'Admin Satu', 'email' => 'admin19240143', 'password' => bcrypt('180903'), 'role' => 'admin', 'status_akun' => 'Aktif'],
        ['name' => 'Admin Dua', 'email' => 'admin19240640', 'password' => bcrypt('raiii'), 'role' => 'admin', 'status_akun' => 'Aktif'],
        ['name' => 'Admin Tiga', 'email' => 'admin19241962', 'password' => bcrypt('joyganteng123'), 'role' => 'admin', 'status_akun' => 'Aktif'],
        ['name' => 'Admin Empat', 'email' => 'admin19241654', 'password' => bcrypt('cacinkkksigma'), 'role' => 'admin', 'status_akun' => 'Aktif'],
    ];

    foreach ($admins as $admin) {
        \App\Models\User::updateOrCreate(['email' => $admin['email']], $admin);
    }
}
}
