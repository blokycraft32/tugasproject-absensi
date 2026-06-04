<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        // 1. Ambil data dari form
        $user_id = Auth::id();
        $lokasi = $request->lat_long;
        $tipe = $request->tipe_lokasi;
        $foto_raw = $request->foto;

        $tanggal_hari_ini = date('Y-m-d');
        $jam_sekarang = date('H:i');

        // 2. Cek apakah pegawai sudah absen masuk hari ini
        $absen = Absensi::where('user_id', $user_id)
                        ->where('tanggal', $tanggal_hari_ini)
                        ->first();

        if ($absen) {
            // ==========================================
            // LOGIKA ABSEN PULANG
            // ==========================================
            $absen->jam_pulang = $jam_sekarang;
            // Jika Anda suatu saat menambah kolom lokasi_pulang atau foto_pulang di database, bisa ditambahkan di sini
            $absen->save();

            $pesan = 'Absen Pulang Berhasil dicatat pada ' . $jam_sekarang . ' WIB!';

        } else {
            // ==========================================
            // LOGIKA ABSEN MASUK
            // ==========================================
            $status = ($jam_sekarang > '08:00') ? 'Telat' : 'Hadir';

            $absen = new Absensi();
            $absen->user_id = $user_id;
            $absen->tanggal = $tanggal_hari_ini;
            $absen->jam_masuk = $jam_sekarang;
            $absen->status = $status;
            $absen->lokasi = $lokasi . " (" . $tipe . ")";
            $absen->foto = $foto_raw; 
            $absen->save();

            $pesan = 'Absen Masuk Berhasil! Status: ' . $status;
        }

        // 3. Lempar kembali ke dashboard sesuai JABATAN (Role)
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Admin: ' . $pesan);
        } else {
            return redirect('/pegawai/dashboard')->with('success', $pesan);
        }
    }
}