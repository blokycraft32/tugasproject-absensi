<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - PT Sinar Sanjaya</title>
    
    <style>
        /* RESET & FONT */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        /* HEADER ATAS */
        .header-top {
            display: flex; justify-content: space-between; align-items: center;
            background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc;
        }
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-right { display: flex; align-items: center; gap: 10px; font-weight: bold; }
        
        /* SIDEBAR (Pop-up Menu) */
        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0;
            background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2);
            overflow-x: hidden; transition: 0.4s; padding-top: 60px;
        }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 18px;
            color: #333; font-weight: bold; display: block; transition: 0.2s;
        }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; }
        #overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); z-index: 999;
        }

        /* LAYOUT UTAMA */
        .container {
            display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; 
            max-width: 1200px; margin: 0 auto;
        }

        /* KARTU PROFIL (KIRI) */
        .card-profil {
            width: 280px; min-width: 280px; background: #fff; border: 1px solid #666; 
            border-radius: 10px; overflow: hidden; height: fit-content;
        }
        .card-profil-header { background: #d9d9d9; padding: 15px; font-weight: bold; border-bottom: 1px solid #666; }
        .card-profil-body { padding: 30px 20px; text-align: center; }
        .ikon-profil {
            width: 100px; height: 100px; background: #333; border-radius: 50%;
            margin: 0 auto 15px auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 40px;
        }

        /* KARTU ABSENSI (KANAN) */
        .card-absen {
            flex: 1; min-width: 350px; width: 100%; background: #fff; border: 1px solid #666; 
            border-radius: 15px; padding: 30px;
        }
        .status-teks { font-size: 42px; margin-bottom: 20px; font-weight: 500; }
        .input-jam {
            padding: 5px 10px; border: 1px solid #666; border-radius: 5px; background: #f9f9f9;
        }
        
        /* TOMBOL ABSEN SEKARANG */
        .btn-absen {
            display: block; width: 100%; padding: 15px; background-color: #388e3c; color: white; 
            font-size: 20px; text-decoration: none; text-align: center; font-weight: bold;
            border: none; border-radius: 30px; cursor: pointer; margin-top: 20px; margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s;
        }
        .btn-absen:hover { background-color: #2e7d32; transform: translateY(-2px); }

        .btn-pulang {
            background-color: #d32f2f;
        }
        .btn-pulang:hover { background-color: #b71c1c; transform: translateY(-2px); }

        /* REKAP BULANAN */
        .rekap-container { display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap; }
        .rekap-box {
            flex: 1; min-width: 100px; background-color: #e0e0e0; padding: 15px;
            border-radius: 15px; text-align: center; font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="header-top">
        <div class="header-left">
            <button onclick="bukaSidebar()" style="font-size: 24px; cursor: pointer; border: none; background: transparent;">☰</button>
            <h2 style="letter-spacing: 1px;">PT SINAR SANJAYA</h2>
        </div>
        <div class="header-right">
            <a href="/pegawai/profil" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px;">
                👤 {{ Auth::user()->name }} ⌵
            </a>
        </div>
    </div>

    <div id="overlay" onclick="tutupSidebar()"></div>
    <div id="menuSamping" class="sidebar">
        <a href="javascript:void(0)" class="close-btn" onclick="tutupSidebar()">&times;</a>
        <a href="/pegawai/dashboard">📊 Dashboard</a>
        <a href="/pegawai/riwayat">🕒 Riwayat</a>
        <a href="/pegawai/helpdesk">🎫 Helpdesk</a>
        <a href="/pegawai/cuti">✈️ Cuti & Izin</a>
        <hr style="margin: 20px 0;">
        <a href="/logout" style="color: red;">🚪 Logout</a>
    </div>

    @if($setting && $setting->is_pengumuman_aktif)
    <div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; align-items: flex-start; gap: 15px; color: #856404;">
        <span style="font-size: 24px;">📢</span>
        <div>
            <h4 style="margin-bottom: 5px; text-transform: uppercase; font-size: 14px;">Pengumuman Penting</h4>
            <p style="font-size: 15px; line-height: 1.5;">{{ $setting->pengumuman }}</p>
        </div>
    </div>
    @endif

    <div class="container">
        
        <div class="card-profil">
            <div class="card-profil-header">Karyawan</div>
            <div class="card-profil-body">
                <div class="ikon-profil">👤</div>
                <h3 style="margin-bottom: 5px;">{{ Auth::user()->name }}</h3>
                <p style="color: #666; margin-bottom: 5px;">Staff</p>
                <p style="color: #666;">NIK/NIP: {{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="card-absen">
            
            <div style="text-align: right; margin-bottom: 10px;">
                <span style="font-size: 14px; color: #666;">Waktu Saat Ini:</span><br>
                <strong id="jam-realtime" style="font-size: 28px; color: #111; letter-spacing: 2px;">00:00:00</strong>
            </div>

            @php
                $tanggal_hari_ini = date('Y-m-d');
                $sedang_cuti = App\Models\Leave::where('user_id', Auth::id())
                                ->where('status', 'disetujui')
                                ->whereDate('tanggal_mulai', '<=', $tanggal_hari_ini)
                                ->whereDate('tanggal_selesai', '>=', $tanggal_hari_ini)
                                ->first();
            @endphp

            <p style="font-size: 18px;">Status Kehadiran</p>
            
            @if($sedang_cuti)
                <h1 class="status-teks" style="color: #1565c0;">Sedang {{ $sedang_cuti->jenis_izin }}</h1>
            @elseif(!$absen_hari_ini)
                <h1 class="status-teks" style="color: #d32f2f;">Belum Absen</h1>
            @elseif($absen_hari_ini && !$absen_hari_ini->jam_pulang)
                @if(strtolower($absen_hari_ini->status) == 'telat')
                    <h1 class="status-teks" style="color: #d32f2f;">Terlambat</h1>
                @else
                    <h1 class="status-teks" style="color: #2e7d32;">Hadir (Tepat Waktu)</h1>
                @endif
            @else
                <h1 class="status-teks" style="color: #2e7d32;">Jam Kerja Selesai</h1>
            @endif

            <div style="margin-bottom: 20px; display: flex; gap: 20px;">
                <div>
                    <label style="font-size: 16px; display: block; margin-bottom: 5px;">Jam Masuk</label>
                    <input type="text" class="input-jam" style="width: 120px;"
                        value="{{ \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i') }}" readonly>
                </div>
                <div>
                    <label style="font-size: 16px; display: block; margin-bottom: 5px;">Jam Pulang</label>
                    <input type="text" class="input-jam" style="width: 120px;"
                         value="{{ \Carbon\Carbon::parse($setting->jam_pulang)->format('H:i') }}" readonly>
                </div>
            </div>

            @php
                $jam_sekarang = date('H:i');
                $jam_buka = '07:30'; 
            @endphp

            @if($sedang_cuti)
                <div style="padding: 15px; background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; border-radius: 10px; text-align: center; font-weight: bold; margin-top: 20px; margin-bottom: 30px;">
                    🏖️ Anda sedang dalam masa {{ $sedang_cuti->jenis_izin }} hingga {{ \Carbon\Carbon::parse($sedang_cuti->tanggal_selesai)->format('d F Y') }}. Anda tidak diwajibkan untuk absen.
                </div>

            @elseif(!$absen_hari_ini)
                @if($jam_sekarang < $jam_buka)
                    <div style="display: block; width: 100%; padding: 15px; background-color: #cccccc; color: #666; font-size: 20px; text-align: center; font-weight: bold; border-radius: 30px; margin-top: 20px; margin-bottom: 5px; cursor: not-allowed;">
                        Absen Dibuka 07:30
                    </div>
                    <p style="text-align: center; color: #d32f2f; font-size: 14px; margin-bottom: 30px;">
                        ⏳ Belum waktunya melakukan presensi.
                    </p>
                @else
                    <a href="/pegawai/verifikasi" class="btn-absen">
                        Absen Masuk Sekarang
                    </a>
                @endif

            @elseif($absen_hari_ini && !$absen_hari_ini->jam_pulang)
                <a href="/pegawai/verifikasi" class="btn-absen btn-pulang">
                    Absen Pulang Sekarang
                </a>

            @else
                <div style="padding: 15px; background: #e8f5e9; color: #2e7d32; border-radius: 10px; text-align: center; font-weight: bold; margin-top: 20px; margin-bottom: 30px;">
                    ✅ Terima kasih! Anda sudah menyelesaikan absensi hari ini.
                </div>
            @endif

            <h3 style="font-size: 20px; font-weight: normal; margin-top: 20px;">Rekap Bulanan</h3>
            <div class="rekap-container">
                <div class="rekap-box">Hadir:<br><b>{{ $rekap['hadir'] ?? 0 }} hari</b></div>
                <div class="rekap-box">Telat:<br><b>{{ $rekap['telat'] ?? 0 }} kali</b></div>
                <div class="rekap-box">Izin:<br><b>{{ $rekap['izin'] ?? 0 }} Hari</b></div>
                <div class="rekap-box">Sakit:<br><b>{{ $rekap['sakit'] ?? 0 }} Hari</b></div>
            </div>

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

        function updateJam() {
            let now = new Date();
            let jam = now.getHours().toString().padStart(2, '0');
            let menit = now.getMinutes().toString().padStart(2, '0');
            let detik = now.getSeconds().toString().padStart(2, '0');
            
            document.getElementById('jam-realtime').innerText = jam + ':' + menit + ':' + detik;
        }
        setInterval(updateJam, 1000); 
        updateJam(); 
    </script>
    <script>
        let waktuIdle;
        function resetTimer() {
            clearTimeout(waktuIdle);
            waktuIdle = setTimeout(logoutOtomatis, 900000); 
        }
        function logoutOtomatis() {
            alert("🔒 Sesi Anda telah habis karena tidak ada aktivitas selama 15 menit. Silakan login kembali untuk keamanan.");
            window.location.href = '/logout';
        }
        window.onload = resetTimer;       
        document.onmousemove = resetTimer; 
        document.onkeypress = resetTimer;  
        document.onscroll = resetTimer;    
        document.onclick = resetTimer;     
    </script>
</body>
</html>