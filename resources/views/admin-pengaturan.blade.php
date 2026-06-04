<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        .header-top { display: flex; justify-content: space-between; align-items: center; background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc; }
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0; background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2); overflow-x: hidden; transition: 0.4s; padding-top: 60px; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 18px; color: #333; font-weight: bold; display: block; transition: 0.2s; }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; color: #333; cursor: pointer; text-decoration: none;}
        #overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999; }

        .container { display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; max-width: 1300px; margin: 0 auto; align-items: flex-start;}
        
        /* KOTAK KIRI (LOG AKTIVITAS) */
        .kolom-kiri { width: 350px; min-width: 350px; background: #fff; border: 1px solid #666; border-radius: 10px; padding: 25px; height: fit-content; }
        .kolom-kiri h3 { font-size: 18px; margin-bottom: 20px; }
        .log-item { margin-bottom: 20px; border-bottom: 1px dashed #ccc; padding-bottom: 15px; }
        .log-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .log-waktu { font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        .log-pesan { font-size: 13px; color: #555; line-height: 1.4; }

        /* KOTAK KANAN (FORM PENGATURAN) */
        .card-pengaturan { flex: 1; background: #fff; border: 1px solid #666; border-radius: 15px; padding: 30px; }
        .header-pengaturan { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #ccc; padding-bottom: 15px;}
        .header-pengaturan h2 { font-size: 20px; font-weight: normal;}
        .btn-simpan { background-color: #1e5c3e; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 5px; font-size: 14px;}

        .grid-pengaturan { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        
        .box-section { border: 1px solid #666; border-radius: 10px; padding: 20px; }
        .box-title { font-weight: bold; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; font-size: 15px;}
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; margin-bottom: 5px; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #666; border-radius: 5px; font-size: 14px; outline: none; }
        
        .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; border: 1px solid #c3e6cb;}
    </style>
</head>
<body>

    <div class="header-top">
        <div style="display: flex; align-items: center;">
            <button onclick="bukaSidebar()" style="font-size: 24px; cursor: pointer; border: none; background: transparent; margin-right: 15px;">☰</button>
            <h2 style="letter-spacing: 1px;">PT SINAR SANJAYA</h2>
        </div>
        <div style="font-weight: bold;">
            👤 {{ Auth::user()->name }} ⌵
        </div>
    </div>

    <div id="overlay" onclick="tutupSidebar()"></div>
    <div id="menuSamping" class="sidebar">
        <a href="javascript:void(0)" class="close-btn" onclick="tutupSidebar()">&times;</a>
        <a href="/admin/dashboard">📊 Dashboard</a>
        <a href="/admin/monitoring">👀 Monitoring</a>
        <a href="/admin/helpdesk">🎫 Helpdesk</a>
        <a href="/admin/cuti">✈️ Data Cuti</a>
        <a href="/admin/pegawai">👥 Master Karyawan</a>
        <a href="/admin/pengaturan">⚙️ Pengaturan Sistem</a> <hr style="margin: 20px 0;">
        <a href="/logout" style="color: red;">🚪 Logout</a>
    </div>

    <div class="container">
        
        <div class="kolom-kiri">
            <h3>Aktivitas Sistem (Log)</h3>
            
            @forelse($logs as $log)
            <div class="log-item">
                <div class="log-waktu">{{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d F Y, H:i') }} WIB</div>
                <div class="log-pesan">{{ $log->pesan }}</div>
            </div>
            @empty
            <p style="font-size: 13px; color: #888;">Belum ada aktivitas terekam.</p>
            @endforelse
        </div>

        <div class="card-pengaturan">
            @if (session('success'))
                <div class="alert-success">✅ {{ session('success') }}</div>
            @endif

            <form action="/admin/pengaturan/simpan" method="POST">
                @csrf
                <div class="header-pengaturan">
                    <h2>Pengaturan Jadwal & Sistem</h2>
                    <button type="submit" class="btn-simpan">💾 Simpan Perubahan</button>
                </div>

                <div class="grid-pengaturan">
                    <div class="box-section">
                        <div class="box-title">🕒 Aturan Jam Kerja</div>
                        <div class="form-group">
                            <label>Batas masuk jam Masuk (Absen Pagi)</label>
                            <input type="time" name="jam_masuk" class="form-control" value="{{ $setting->jam_masuk }}">
                        </div>
                        <p style="font-size: 11px; color: #888; margin-bottom: 10px;">Melebihi jam ini akan dihitung terlambat</p>
                        
                        <div class="form-group">
                            <label>Batas masuk jam Pulang (Absen Sore)</label>
                            <input type="time" name="jam_pulang" class="form-control" value="{{ $setting->jam_pulang }}">
                        </div>
                    </div>

                    <div class="box-section">
                        <div class="box-title">🗺️ Titik Lokasi Kantor</div>
                        <div style="display: flex; gap: 10px;">
                            <div class="form-group" style="flex: 1;">
                                <label>Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="{{ $setting->latitude }}">
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="{{ $setting->longitude }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Radius Validasi (Meter)</label>
                            <input type="number" name="radius" class="form-control" value="{{ $setting->radius }}">
                            <p style="font-size: 11px; color: #888; margin-top: 5px;">Jarak Karyawan bisa klik "Absensi Office"</p>
                        </div>
                    </div>
                </div>

                <div class="box-section">
                    <div class="box-title">📢 Buat Pengumuman Karyawan</div>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Pesan ini akan muncul di Dashboard setiap karyawan setelah mereka login.</p>
                    
                    <div class="form-group">
                        <label>Teks Pengumuman</label>
                        <textarea name="pengumuman" class="form-control" rows="4">{{ $setting->pengumuman }}</textarea>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="checkbox" name="is_pengumuman_aktif" id="aktifkan" {{ $setting->is_pengumuman_aktif ? 'checked' : '' }}>
                        <label for="aktifkan" style="font-weight: bold; font-size: 14px;">Aktifkan Pengumuman (Siarkan Sekarang)</label>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        function bukaSidebar() {
            document.getElementById("menuSamping").style.width = "250px";
            document.getElementById("overlay").style.display = "block";
        }
        function tutupSidebar() {
            document.getElementById("menuSamping").style.width = "0";
            document.getElementById("overlay").style.display = "none";
        }
    </script>
</body>
</html>