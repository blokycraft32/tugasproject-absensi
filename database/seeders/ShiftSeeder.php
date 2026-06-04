<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('shifts')->insert([
            [
                'nama_shift' => 'Pagi',
                'jam_masuk' => '08:00:00',
                'jam_pulang' => '16:00:00',
            ],
            [
                'nama_shift' => 'Siang',
                'jam_masuk' => '14:00:00',
                'jam_pulang' => '22:00:00',
            ],
            [
                'nama_shift' => 'Malam',
                'jam_masuk' => '22:00:00',
                'jam_pulang' => '06:00:00',
            ],
        ]);
    }
}