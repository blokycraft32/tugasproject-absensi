<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Absensi;
use App\Http\Controllers\AbsensiController;

// ==========================================
// 1. TAMPILAN & PROSES LOGIN (DENGAN CAPTCHA)
// ==========================================
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin' ? redirect('/admin/dashboard') : redirect('/pegawai/dashboard');
    }
    
    // BIKIN CAPTCHA MATEMATIKA ACAK
    $angka1 = rand(1, 9); // Acak angka 1-9
    $angka2 = rand(1, 9); // Acak angka 1-9
    
    // Simpan jawaban yang benar di "ingatan" (session) Laravel
    session(['jawaban_captcha' => $angka1 + $angka2]);
    
    // Kirim soalnya ke tampilan login
    $soal_captcha = "$angka1 + $angka2";
    
    return view('login', compact('soal_captcha'));
})->name('login');

Route::post('/login', function (Request $request) {
    // 1. Validasi Inputan termasuk Captcha
    $request->validate([
        'email' => 'required',
        'password' => 'required',
        'captcha' => 'required|numeric'
    ]);

    // 2. Cek apakah jawaban Captcha-nya BENAR?
    if ($request->captcha != session('jawaban_captcha')) {
        // Kalau salah, tendang balik ke halaman login bawa pesan error
        return back()->withErrors(['captcha' => 'Jawaban matematika salah! Anda robot ya? 🤖'])->withInput();
    }

    // 3. Kalau Captcha benar, lanjut cek Email & Password
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Hapus ingatan captcha karena sudah berhasil login
        session()->forget('jawaban_captcha');

        if (Auth::user()->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }
        return redirect()->intended('/pegawai/dashboard');
    }
    
    return back()->withErrors(['email' => 'Email atau password salah.']);
});
// ==========================================
// 3. DASHBOARD PEGAWAI
// ==========================================
Route::get('/pegawai/dashboard', function (\Illuminate\Http\Request $request) {
    // 1. Cek apakah yang login beneran pegawai
    if (!Auth::check() || Auth::user()->role !== 'pegawai') return redirect('/');

    // 2. Ambil data absen hari ini
    $absen_hari_ini = App\Models\Absensi::where('user_id', Auth::id())
                        ->where('tanggal', date('Y-m-d'))->first();

    $bulan_sekarang = date('m');
    $tahun_sekarang = date('Y');
    
    // 3. Hitung rekap
    $rekap = [
        'hadir' => App\Models\Absensi::where('user_id', Auth::id())->whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)->where('status', 'Hadir')->count(),
        'telat' => App\Models\Absensi::where('user_id', Auth::id())->whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)->where('status', 'Telat')->count(),
        'izin'  => App\Models\Leave::where('user_id', Auth::id())->where('status', 'disetujui')->whereMonth('tanggal_mulai', $bulan_sekarang)->where('jenis_izin', '!=', 'Sakit')->count(),
        'sakit' => App\Models\Leave::where('user_id', Auth::id())->where('status', 'disetujui')->whereMonth('tanggal_mulai', $bulan_sekarang)->where('jenis_izin', 'Sakit')->count(),
    ];

    // 4. Ambil data setting dengan AMAN
    $setting = App\Models\Setting::first();

    // Jika tabel setting masih kosong, buatkan baru
    if (!$setting) {
        $setting = App\Models\Setting::create([
            'jam_masuk' => '08:00:00', 
            'jam_pulang' => '16:00:00',
            'latitude' => '-6.2000000',
            'longitude' => '116.2000000',
            'radius' => 100,
            'pengumuman' => 'Selamat datang di sistem absensi.',
            'is_pengumuman_aktif' => 0
        ]);
    } 
    // Jika tabelnya ada tapi jamnya kosong (null), maka update
    elseif (empty($setting->jam_masuk) || empty($setting->jam_pulang)) {
        $setting->update([
            'jam_masuk' => '08:00:00', 
            'jam_pulang' => '16:00:00'
        ]);
    }

    // 5. Deteksi perangkat (HP / PC)
    $userAgent = $request->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|Windows Phone/i', $userAgent);

    if ($isMobile) {
        return view('pegawai-dashboard-hp', compact('absen_hari_ini', 'rekap', 'setting'));
    } else {
        return view('pegawai-dashboard', compact('absen_hari_ini', 'rekap', 'setting'));
    }
});
Route::get('/admin/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    $absen_hari_ini = App\Models\Absensi::where('user_id', Auth::id())
                        ->where('tanggal', date('Y-m-d'))->first();
                        
    $bulan_sekarang = date('m');
    $tahun_sekarang = date('Y');

    $rekap = [
        'hadir' => App\Models\Absensi::whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)->where('status', 'Hadir')->count(),
        'telat' => App\Models\Absensi::whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)->where('status', 'Telat')->count(),
        'izin'  => App\Models\Leave::where('status', 'disetujui')->whereMonth('tanggal_mulai', $bulan_sekarang)->where('jenis_izin', '!=', 'Sakit')->count(),
        'sakit' => App\Models\Leave::where('status', 'disetujui')->whereMonth('tanggal_mulai', $bulan_sekarang)->where('jenis_izin', 'Sakit')->count(),
    ];

    // Ambil data setting dan pastikan isinya tidak kosong
    $setting = App\Models\Setting::firstOrCreate(['id' => 1]);
    if (empty($setting->jam_masuk) || empty($setting->jam_pulang)) {
        $setting->update([
            'jam_masuk' => '08:00:00', 
            'jam_pulang' => '16:00:00',
            'latitude' => '-6.2000000',
            'longitude' => '116.2000000',
            'radius' => 100,
            'pengumuman' => 'Selamat datang di sistem absensi.',
            'is_pengumuman_aktif' => 0
        ]);
    }

    return view('admin-dashboard', compact('absen_hari_ini', 'rekap', 'setting'));
});

// ==========================================
// 4. LOGOUT
// ==========================================
Route::get('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate(); // Hapus memori sesi
    $request->session()->regenerateToken(); // Ganti kunci keamanan
    return redirect('/')->with('success', 'Anda berhasil logout.');
});

// Tambahkan ini di web.php
Route::get('/pegawai/verifikasi', function () {
    return view('verifikasi-presensi'); // Sesuaikan dengan nama file yang Anda buat tadi
});

Route::post('/pegawai/absen-masuk', [App\Http\Controllers\AbsensiController::class, 'store']);
Route::post('/pegawai/absen-pulang', [App\Http\Controllers\AbsensiController::class, 'store']);

Route::get('/pegawai/helpdesk', function () {
    if (!Auth::check()) return redirect('/');
    return view('pegawai-helpdesk');
});

// TAMBAHKAN RUTE INI UNTUK MENERIMA KIRIMAN FILE
Route::post('/pegawai/helpdesk', function (Illuminate\Http\Request $request) {
    // 1. Validasi data
    $request->validate([
        'jenis_kendala' => 'required',
        'detail_masalah' => 'required',
        'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048' // Maksimal 2MB
    ]);

    // 2. Proses simpan file fisik ke folder 'storage/app/public/helpdesk_files'
    $path_file = null;
    if ($request->hasFile('bukti')) {
        $path_file = $request->file('bukti')->store('helpdesk_files', 'public');
    }

    // 3. Simpan data teks ke Database
    App\Models\Helpdesk::create([
        'user_id' => Auth::id(),
        'jenis_kendala' => $request->jenis_kendala,
        'deskripsi' => $request->detail_masalah,
        'file_bukti' => $path_file,
        'status' => 'pending'
    ]);

    // 4. Kembalikan ke halaman dengan pesan sukses
    return back()->with('success', 'Laporan kendala berhasil dikirim ke Admin!');
});

Route::get('/pegawai/riwayat', function () {
    if (!Auth::check()) return redirect('/');
    
    // Ambil data absen user yang sedang login, urutkan dari yang terbaru
    $riwayat_absen = Absensi::where('user_id', Auth::id())
                            ->orderBy('tanggal', 'desc')
                            ->get();

    return view('pegawai-riwayat', compact('riwayat_absen'));
});

// TAMPILAN FORM CUTI PEGAWAI
Route::get('/pegawai/cuti', function () {
    if (!Auth::check()) return redirect('/');
    
    // Ambil semua tanggal blackout dari database
    $blackouts = App\Models\BlackoutDate::pluck('tanggal')->toArray();
    
    return view('pegawai-cuti', compact('blackouts'));
});

// PROSES SIMPAN CUTI PEGAWAI
Route::post('/pegawai/cuti', function (Illuminate\Http\Request $request) {
    $request->validate([
        'jenis_izin' => 'required',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        'alasan' => 'required',
        'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    // Validasi ganda di server: Pastikan tanggal tidak kena blackout
    $blackouts = App\Models\BlackoutDate::pluck('tanggal')->toArray();
    if (in_array($request->tanggal_mulai, $blackouts) || in_array($request->tanggal_selesai, $blackouts)) {
        return back()->withErrors(['Tanggal yang Anda pilih sedang dikunci (Blackout) oleh HRD.']);
    }

    $path_file = null;
    if ($request->hasFile('file_bukti')) {
        $path_file = $request->file('file_bukti')->store('cuti_files', 'public');
    }

    App\Models\Leave::create([
        'user_id' => Auth::id(),
        'jenis_izin' => $request->jenis_izin,
        'tanggal_mulai' => $request->tanggal_mulai,
        'tanggal_selesai' => $request->tanggal_selesai,
        'alasan' => $request->alasan,
        'file_bukti' => $path_file,
        'status' => 'pending'
    ]);

    return back()->with('success', 'Pengajuan berhasil dikirim dan menunggu persetujuan HRD.');
});

Route::get('/pegawai/profil', function () {
    if (!Auth::check()) return redirect('/');
    return view('pegawai-profil');
});

Route::get('/lupa-password', function () {
    return view('lupa-password');
});

Route::get('/admin/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    // 1. Cek absen admin sendiri hari ini (untuk tombol absen di atas)
    $absen_hari_ini = App\Models\Absensi::where('user_id', Auth::id())
                        ->where('tanggal', date('Y-m-d'))->first();
                        
    // 2. HITUNG REKAP TOTAL (Seluruh Karyawan Bulan Ini)
    $bulan_sekarang = date('m');
    $tahun_sekarang = date('Y');

    $rekap = [
        // Hitung total semua pegawai yang statusnya 'Hadir' bulan ini
        'hadir' => App\Models\Absensi::whereMonth('tanggal', $bulan_sekarang)
                    ->whereYear('tanggal', $tahun_sekarang)
                    ->where('status', 'Hadir')->count(),
        
        // Hitung total semua pegawai yang 'Telat' bulan ini
        'telat' => App\Models\Absensi::whereMonth('tanggal', $bulan_sekarang)
                    ->whereYear('tanggal', $tahun_sekarang)
                    ->where('status', 'Telat')->count(),
        
        // Hitung total Izin yang sudah disetujui (selain Sakit)
        'izin'  => App\Models\Leave::where('status', 'disetujui')
                    ->whereMonth('tanggal_mulai', $bulan_sekarang)
                    ->where('jenis_izin', '!=', 'Sakit')->count(),
        
        // Hitung total Sakit yang sudah disetujui
        'sakit' => App\Models\Leave::where('status', 'disetujui')
                    ->whereMonth('tanggal_mulai', $bulan_sekarang)
                    ->where('jenis_izin', 'Sakit')->count(),
    ];

    // =========================================================================
    // UBAH DI SINI: Gunakan firstOrCreate agar Admin Dashboard tidak crash
    // =========================================================================
    $setting = App\Models\Setting::firstOrCreate(
        ['id' => 1],
        [
            'jam_masuk' => '08:00:00', 
            'jam_pulang' => '16:00:00',
            'latitude' => '-6.2000000',
            'longitude' => '116.2000000',
            'radius' => 100,
            'pengumuman' => 'Selamat datang di sistem absensi.',
            'is_pengumuman_aktif' => 0
        ]
    );

    return view('admin-dashboard', compact('absen_hari_ini', 'rekap', 'setting'));
});
Route::get('/admin/monitoring', function () {
    // Pastikan hanya admin yang bisa masuk
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');

    $tanggal_hari_ini = date('Y-m-d');
    $bulan_sekarang = date('m');
    $tahun_sekarang = date('Y');

    // 1. Ambil semua akun pegawai, gabungkan dengan data absen hari ini
    $data_monitoring = App\Models\User::where('role', 'pegawai')
        ->leftJoin('absensis', function($join) use ($tanggal_hari_ini) {
            $join->on('users.id', '=', 'absensis.user_id')
                 ->where('absensis.tanggal', '=', $tanggal_hari_ini);
        })
        // Tambahkan users.id dan jam_pulang ke dalam select
        ->select('users.id as user_id', 'users.name as nama_pegawai', 'absensis.jam_masuk', 'absensis.jam_pulang', 'absensis.lokasi', 'absensis.status', 'absensis.foto')
        ->orderBy('absensis.created_at', 'desc')
        ->get();

    // 2. LOGIKA BARU: Hitung rekap bulanan PER KARYAWAN
    foreach ($data_monitoring as $pegawai) {
        $pegawai->rekap_hadir = App\Models\Absensi::where('user_id', $pegawai->user_id)
            ->whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)
            ->where('status', 'Hadir')->count();

        $pegawai->rekap_telat = App\Models\Absensi::where('user_id', $pegawai->user_id)
            ->whereMonth('tanggal', $bulan_sekarang)->whereYear('tanggal', $tahun_sekarang)
            ->where('status', 'Telat')->count();

        $pegawai->rekap_izin = App\Models\Leave::where('user_id', $pegawai->user_id)
            ->where('status', 'disetujui')
            ->whereMonth('tanggal_mulai', $bulan_sekarang)
            ->where('jenis_izin', '!=', 'Sakit')->count();

        $pegawai->rekap_sakit = App\Models\Leave::where('user_id', $pegawai->user_id)
            ->where('status', 'disetujui')
            ->whereMonth('tanggal_mulai', $bulan_sekarang)
            ->where('jenis_izin', 'Sakit')->count();
    }

    // 3. Hitung statistik atas
    $total_hadir = $data_monitoring->where('status', 'Hadir')->count();
    $total_telat = $data_monitoring->where('status', 'Telat')->count();
    $pending_helpdesk = App\Models\Helpdesk::where('status', 'pending')->count();

    return view('admin-monitoring', compact('data_monitoring', 'total_hadir', 'total_telat', 'pending_helpdesk'));
});
Route::get('/admin/helpdesk', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');

    // Ambil data helpdesk yang statusnya masih 'pending' beserta data usernya
    $tiket_pending = App\Models\Helpdesk::where('status', 'pending')
                    ->join('users', 'helpdesks.user_id', '=', 'users.id')
                    ->select('helpdesks.*', 'users.name as nama_pegawai')
                    ->orderBy('helpdesks.created_at', 'desc')
                    ->get();

    // Hitung ringkasan untuk di kotak sebelah kiri
    $total_pending = $tiket_pending->count();
    $lupa_absen = $tiket_pending->where('jenis_kendala', 'Lupa Absen Masuk')->count();
    $gps_error = $tiket_pending->where('jenis_kendala', 'GPS Tidak Akurat')->count();

    return view('admin-helpdesk', compact('tiket_pending', 'total_pending', 'lupa_absen', 'gps_error'));
});

// Rute untuk tombol "Setujui"
Route::post('/admin/helpdesk/{id}/setuju', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    $tiket = App\Models\Helpdesk::find($id);
    if ($tiket) {
        $tiket->status = 'disetujui';
        $tiket->save();
    }
    return back()->with('success', 'Tiket kendala berhasil disetujui!');
});

// Rute untuk tombol "Tolak"
Route::post('/admin/helpdesk/{id}/tolak', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    $tiket = App\Models\Helpdesk::find($id);
    if ($tiket) {
        $tiket->status = 'ditolak';
        $tiket->save();
    }
    return back()->with('success', 'Tiket kendala telah ditolak!');
});

// ==========================================
// RUTE ADMIN CUTI & BLACKOUT
// ==========================================
Route::get('/admin/cuti', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');

    $pengajuan_cuti = App\Models\Leave::where('status', 'pending')
                    ->join('users', 'leaves.user_id', '=', 'users.id')
                    ->select('leaves.*', 'users.name as nama_pegawai')
                    ->get();

    // Ambil data blackout utuh untuk ditampilkan listnya
    $blackouts = App\Models\BlackoutDate::orderBy('tanggal', 'asc')->get();

    return view('admin-cuti', compact('pengajuan_cuti', 'blackouts'));
});

Route::post('/admin/cuti/{id}/{aksi}', function ($id, $aksi) {
    $status = ($aksi == 'setuju') ? 'disetujui' : 'ditolak';
    App\Models\Leave::where('id', $id)->update(['status' => $status]);
    return back()->with('success', 'Status pengajuan berhasil diupdate!');
});

Route::post('/admin/blackout', function (Illuminate\Http\Request $request) {
    App\Models\BlackoutDate::create($request->all());
    return back()->with('success', 'Tanggal blackout berhasil ditambahkan!');
});

// Rute untuk MENGHAPUS Blackout Date
Route::get('/admin/blackout/{id}/hapus', function ($id) {
    App\Models\BlackoutDate::destroy($id);
    return back()->with('success', 'Tanggal blackout berhasil dihapus!');
});

// ==========================================
// RUTE PEGAWAI CUTI
// ==========================================
Route::get('/pegawai/cuti', function () {
    if (!Auth::check()) return redirect('/');
    
    // 1. Ambil data blackout
    $blackouts = App\Models\BlackoutDate::pluck('tanggal')->toArray();

    // 2. Hitung Sisa Cuti
    $jatah_cuti_tahunan = 12; // Jatah default
    $cuti_terpakai = 0;
    
    // Cari semua cuti/izin (selain Sakit) milik pegawai ini yang sudah di-ACC
    $cuti_diacc = App\Models\Leave::where('user_id', Auth::id())
                    ->where('status', 'disetujui')
                    ->where('jenis_izin', '!=', 'Sakit')
                    ->get();

    // Hitung total hari dari tanggal_mulai sampai tanggal_selesai
    foreach($cuti_diacc as $cuti) {
        $mulai = \Carbon\Carbon::parse($cuti->tanggal_mulai);
        $selesai = \Carbon\Carbon::parse($cuti->tanggal_selesai);
        // Tambah 1 karena misal cuti tgl 10 sampai 10 itu dihitung 1 hari
        $cuti_terpakai += $mulai->diffInDays($selesai) + 1; 
    }

    $sisa_cuti = $jatah_cuti_tahunan - $cuti_terpakai;
    if($sisa_cuti < 0) $sisa_cuti = 0; // Jaga-jaga agar tidak minus

    // Kirim variabel $sisa_cuti ke tampilan
    return view('pegawai-cuti', compact('blackouts', 'sisa_cuti'));
});

// TAMPILAN MASTER KARYAWAN
// TAMPILAN MASTER KARYAWAN (Tabel)
// TAMPILAN MASTER KARYAWAN (Tabel + Fitur Pencarian)
Route::get('/admin/pegawai', function (Illuminate\Http\Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    // Siapkan query dasar
    $query = App\Models\User::where('role', 'pegawai')->orderBy('created_at', 'desc');

    // LOGIKA PENCARIAN (Berdasarkan Nama atau Email/NIK)
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', '%'.$search.'%')
              ->orWhere('email', 'like', '%'.$search.'%');
        });
    }

    $pegawai = $query->get();
    
    // Hitung ringkasan helpdesk
    $pending_helpdesk = App\Models\Helpdesk::where('status', 'pending')->count();
    $lupa_absen = App\Models\Helpdesk::where('status', 'pending')->where('jenis_kendala', 'Lupa Absen Masuk')->count();
    $gps_error = App\Models\Helpdesk::where('status', 'pending')->where('jenis_kendala', 'GPS Tidak Akurat')->count();

    return view('admin-pegawai', compact('pegawai', 'pending_helpdesk', 'lupa_absen', 'gps_error'));
});

// HALAMAN FORM TAMBAH KARYAWAN (Beda Halaman)
Route::get('/admin/pegawai/tambah', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    return view('admin-pegawai-tambah');
});

// PROSES SIMPAN KARYAWAN BARU
Route::post('/admin/pegawai/simpan', function (Illuminate\Http\Request $request) {
    $request->validate([
        'nik' => 'required|unique:users,email', 
        'name' => 'required',
        'password' => 'required|min:5|same:konfirmasi_password' // Harus sama dengan verifikasi
    ]);

    App\Models\User::create([
        'name' => $request->name,
        'email' => $request->nik, 
        'password' => bcrypt($request->password),
        'role' => 'pegawai',
        'jabatan' => $request->jabatan,
        'status_akun' => $request->status_akun,
        'email_karyawan' => $request->email_karyawan,
        'no_hp' => $request->no_hp
    ]);

    return redirect('/admin/pegawai')->with('success', 'Akun Karyawan berhasil ditambahkan!');
});

// HALAMAN FORM EDIT KARYAWAN (Tombol Pensil)
Route::get('/admin/pegawai/{id}/edit', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    $pegawai = App\Models\User::findOrFail($id);
    return view('admin-pegawai-edit', compact('pegawai'));
});

// PROSES UPDATE DATA KARYAWAN
Route::post('/admin/pegawai/{id}/update', function (Illuminate\Http\Request $request, $id) {
    $user = App\Models\User::findOrFail($id);
    
    // 1. Update data di tabel users
    $user->update([
        'name' => $request->name,
        'jabatan' => $request->jabatan,
        'status_akun' => $request->status_akun,
        'email_karyawan' => $request->email_karyawan,
        'no_hp' => $request->no_hp,
    ]);

    // Jika password diisi, update password
    if ($request->password) {
        $user->password = bcrypt($request->password);
        $user->save();
    }

    // 2. UPDATE ATAU BUAT BARU data di tabel pegawai_profiles
    // updateOrCreate artinya: kalau datanya sudah ada, di-update. Kalau belum ada, dibuatkan.
    $user->pegawaiProfile()->updateOrCreate(
        ['user_id' => $user->id], // Syarat cari datanya
        [
            'departemen' => $request->jabatan, // Sesuaikan dengan field input
            'shift_kerja' => $request->shift_kerja ?? 'Pagi'
        ]
    );

    return redirect('/admin/pegawai')->with('success', 'Data Karyawan & Profil berhasil diupdate!');
});

// PROSES HAPUS KARYAWAN
Route::get('/admin/pegawai/{id}/hapus', function ($id) {
    App\Models\User::destroy($id);
    return back()->with('success', 'Akun Karyawan berhasil dihapus!');
});

// PROSES TAMBAH KARYAWAN BARU
Route::post('/admin/pegawai/simpan', function (Illuminate\Http\Request $request) {
    // 1. Validasi Inputan
    $request->validate([
        'nik' => 'required|unique:users,email', 
        'name' => 'required',
        'password' => 'required|min:5'
    ]);

    // 2. Gunakan Transaction agar data tersimpan bersamaan
    DB::transaction(function () use ($request) {
    
    // 1. Simpan ke tabel Users
    $user = App\Models\User::create([
    'name' => $request->name,
    'email' => $request->nik,
    'password' => bcrypt($request->password),
    'role' => $request->role ?? 'pegawai', // <--- PAKSA ISI 'pegawai' DI SINI
    'jabatan' => $request->jabatan,
    'status_akun' => 'Aktif'
    ]);
    // 2. KONDISI PEMISAHAN (Sesuai permintaan dosen)
    if ($user->role === 'admin') {
        // Jika yang dibuat adalah Admin, masukkan ke tabel admin_profiles
        $user->adminProfile()->create([
            'jabatan_khusus' => $request->jabatan, 
        ]);
    } else {
        // Jika yang dibuat adalah Pegawai, masukkan ke tabel pegawai_profiles
        $user->pegawaiProfile()->create([
            'departemen' => $request->jabatan,
            'shift_kerja' => $request->shift_kerja ?? 'Pagi'
        ]);
    }
    
});

    return back()->with('success', 'Akun Karyawan berhasil ditambahkan beserta datanya!');
});

// PROSES HAPUS KARYAWAN
Route::get('/admin/pegawai/{id}/hapus', function ($id) {
    App\Models\User::destroy($id);
    return back()->with('success', 'Akun Karyawan berhasil dihapus!');
});

// ==========================================
// RUTE PROFIL ADMIN
// ==========================================

// 1. Tampilkan Halaman Profil
Route::get('/admin/profil', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    $user = Auth::user();
    return view('admin-profil', compact('user'));
});

// 2. Proses Update Profil (Nama & Email)
Route::post('/admin/profil/update', function (Illuminate\Http\Request $request) {
    $user = App\Models\User::find(Auth::id());
    
    $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users,email,' . $user->id,
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    return back()->with('success', 'Data Profil berhasil diperbarui!');
});

// ==========================================
// RUTE REKAPITULASI KEHADIRAN
// ==========================================
Route::get('/admin/rekapitulasi', function (Illuminate\Http\Request $request) {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');

    // 1. Atur Tanggal Default (Awal bulan sampai hari ini)
    $dari_tanggal = $request->dari_tanggal ?? date('Y-m-01');
    $sampai_tanggal = $request->sampai_tanggal ?? date('Y-m-t');
    $departemen = $request->departemen ?? '';

    // 2. Cari Pegawai sesuai filter Departemen (Jabatan)
    $query = App\Models\User::where('role', 'pegawai');
    if ($departemen != '') {
        $query->where('jabatan', 'like', '%' . $departemen . '%');
    }
    $pegawai = $query->get();

    $rekap_data = [];

    // 3. Mulai Menghitung Data per Pegawai
    foreach ($pegawai as $p) {
        // Ambil data absen di rentang tanggal
        $absensi = App\Models\Absensi::where('user_id', $p->id)
                    ->whereBetween('tanggal', [$dari_tanggal, $sampai_tanggal])
                    ->get();

        $hadir = $absensi->where('status', 'Hadir')->count();
        $telat = $absensi->where('status', 'Telat')->count();

        // Ambil data cuti yang disetujui di rentang tanggal
        $cuti = App\Models\Leave::where('user_id', $p->id)
                    ->where('status', 'disetujui')
                    ->where(function ($q) use ($dari_tanggal, $sampai_tanggal) {
                        $q->whereBetween('tanggal_mulai', [$dari_tanggal, $sampai_tanggal])
                          ->orWhereBetween('tanggal_selesai', [$dari_tanggal, $sampai_tanggal]);
                    })->count();

        // Hitung Total Jam Kerja
        $total_jam = 0;
        foreach ($absensi as $absen) {
            if ($absen->jam_masuk && $absen->jam_pulang) {
                $masuk = \Carbon\Carbon::parse($absen->jam_masuk);
                $pulang = \Carbon\Carbon::parse($absen->jam_pulang);
                $total_jam += $pulang->diffInHours($masuk);
            }
        }

        // Masukkan hasil hitungan ke dalam array
        $rekap_data[] = (object)[
            'nama' => $p->name,
            'nik' => $p->email,
            'hadir' => $hadir,
            'telat' => $telat,
            'cuti' => $cuti,
            'alpha' => 0, // Alpha bisa dihitung manual nanti
            'total_jam' => $total_jam
        ];
    }

    return view('admin-rekap', compact('rekap_data', 'dari_tanggal', 'sampai_tanggal', 'departemen'));
});

// 3. Proses Update Password (Dengan Keamanan Ketat)
Route::post('/admin/profil/password', function (Illuminate\Http\Request $request) {
    $user = App\Models\User::find(Auth::id());

    $request->validate([
        'password_lama' => 'required',
        'password_baru' => [
            'required',
            'min:8',
            'regex:/[a-z]/',      // Harus ada huruf kecil
            'regex:/[A-Z]/',      // Harus ada huruf besar
            'regex:/[0-9]/',      // Harus ada angka
            'regex:/[@$!%*#?&]/', // Harus ada simbol spesial
        ],
        'konfirmasi_password' => 'required|same:password_baru'
    ], [
        'password_baru.regex' => 'Password baru harus mengandung huruf besar, huruf kecil, angka, dan karakter khusus!',
        'konfirmasi_password.same' => 'Konfirmasi password tidak cocok dengan password baru!'
    ]);

    // Cek apakah password lama yang diketik sama dengan di database
    if (!\Illuminate\Support\Facades\Hash::check($request->password_lama, $user->password)) {
        return back()->withErrors(['password_lama' => 'Password lama yang Anda masukkan salah!']);
    }

    // Jika benar, update password
    $user->password = bcrypt($request->password_baru);
    $user->save();

    return back()->with('success', 'Password berhasil diubah!');
});
// ==========================================
// RUTE PENGATURAN SISTEM & JADWAL
// ==========================================

// 1. Menampilkan Halaman Pengaturan
// 1. Menampilkan Halaman Pengaturan
Route::get('/admin/pengaturan', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/');
    
    // Ambil data setting baris pertama
    $setting = App\Models\Setting::firstOrCreate(['id' => 1]);

    // Pengecekan Sakti: Jika jam masuk atau jam pulang kosong/null, langsung paksa isi data default
    if (empty($setting->jam_masuk) || empty($setting->jam_pulang)) {
        $setting->update([
            'jam_masuk' => '08:00:00', 
            'jam_pulang' => '16:00:00',
            'latitude' => '-6.2000000',
            'longitude' => '116.2000000',
            'radius' => 100,
            'pengumuman' => 'Selamat datang di sistem absensi.',
            'is_pengumuman_aktif' => 0
        ]);
    }

    // Ambil 5 log aktivitas terbaru
    $logs = App\Models\SystemLog::orderBy('created_at', 'desc')->take(5)->get();

    return view('admin-pengaturan', compact('setting', 'logs'));
});

// 2. Memproses Simpan Pengaturan
Route::post('/admin/pengaturan/simpan', function (Illuminate\Http\Request $request) {
    $setting = App\Models\Setting::find(1);
    
    // Update semua data
    $setting->update([
        'jam_masuk' => $request->jam_masuk,
        'jam_pulang' => $request->jam_pulang,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'radius' => $request->radius,
        'pengumuman' => $request->pengumuman,
        'is_pengumuman_aktif' => $request->has('is_pengumuman_aktif') ? 1 : 0
    ]);

    // Catat ke log aktivitas
    App\Models\SystemLog::create([
        'pesan' => 'Admin ' . Auth::user()->name . ' memperbarui Pengaturan Sistem.'
    ]);

    return back()->with('success', 'Pengaturan berhasil disimpan!');
});
// RUTE SAKTI UNTUK PERBAIKI DATABASE
Route::get('/perbaiki-db-sekarang', function () {
    try {
        // Buat tabel settings
        Illuminate\Support\Facades\Schema::create('settings', function ($table) {
            $table->id();
            $table->time('jam_masuk')->default('08:00:00');
            $table->time('jam_pulang')->default('16:00:00');
            $table->string('latitude')->default('-6.2000000');
            $table->string('longitude')->default('116.2000000');
            $table->integer('radius')->default(100);
            $table->text('pengumuman')->nullable();
            $table->boolean('is_pengumuman_aktif')->default(false);
            $table->timestamps();
        });

        // Buat tabel system_logs
        Illuminate\Support\Facades\Schema::create('system_logs', function ($table) {
            $table->id();
            $table->string('pesan');
            $table->timestamps();
        });

        return "✅ MANTAP! Tabel 'settings' dan 'system_logs' berhasil dibuat. Sekarang coba buka halaman pengaturan lagi.";
    } catch (\Exception $e) {
        return "❌ Gagal atau Tabel Sudah Ada: " . $e->getMessage();
    }
});







use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

// ==========================================
// RUTE LUPA PASSWORD
// ==========================================

// 1. Tampilkan halaman Lupa Password
Route::get('/lupa-password', function () {
    return view('lupa-password');
});

// 2. Proses pencarian email & pengiriman link
Route::post('/lupa-password', function (Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);

    // Cari user berdasarkan 'email_karyawan' (BUKAN NIK)
    $user = App\Models\User::where('email_karyawan', $request->email)->first();

    if (!$user) {
        return back()->withErrors(['email' => 'Email tidak ditemukan di sistem kami.']);
    }

    // Buat token rahasia
    $token = Str::random(60);

    // Simpan token ke database bawaan Laravel
    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $request->email], // Kita simpan email aslinya di sini
        ['token' => $token, 'created_at' => Carbon::now()]
    );

    // Buat link reset
    $link = url('/reset-password/' . $token . '?email=' . urlencode($request->email));

    // Kirim Email
    Mail::raw("Halo {$user->name},\n\nSeseorang baru saja meminta reset password untuk akun Anda.\n\nKlik link di bawah ini untuk mereset password Anda:\n{$link}\n\nJika Anda tidak merasa meminta reset password, abaikan email ini.", function ($message) use ($request) {
        $message->to($request->email)->subject('Reset Password - PT Sinar Sanjaya');
    });

    return back()->with('success', 'Link reset password telah dikirim ke email Anda! (Cek Mailtrap Anda)');
});

// 3. Tampilkan halaman Form Reset Password (dari link email)
Route::get('/reset-password/{token}', function (Illuminate\Http\Request $request, $token) {
    // Cek apakah tokennya valid
    $cekToken = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->where('token', $token)
                ->first();

    if (!$cekToken) return redirect('/lupa-password')->withErrors(['email' => 'Token tidak valid atau sudah kadaluarsa.']);

    return view('reset-password', ['token' => $token, 'email' => $request->email]);
});

// 4. Proses update password baru
Route::post('/reset-password', function (Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:5|same:konfirmasi_password',
    ]);

    // Update password di tabel users
    $user = App\Models\User::where('email_karyawan', $request->email)->first();
    $user->password = bcrypt($request->password);
    $user->save();

    // Hapus token yang sudah dipakai
    DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    // Asumsi rute login Anda adalah '/' atau '/login'
    return redirect('/')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
});