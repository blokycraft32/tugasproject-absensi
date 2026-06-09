<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - Versi HP</title>
    <style>
        /* CSS KHUSUS MOBILE / HP */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8f9fa; color: #333; overflow-x: hidden; }

        /* HEADER */
        .header-mobile {
            display: flex; justify-content: space-between; align-items: center;
            background-color: #e5e5e5; padding: 15px 20px;
            position: sticky; top: 0; z-index: 100;
            border-bottom: 2px solid #ccc;
        }
        .header-mobile h2 { font-size: 18px; font-weight: 800; letter-spacing: 0.5px; }
        .menu-btn { font-size: 24px; background: none; border: none; cursor: pointer; }

        /* SIDEBAR */
        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0;
            background-color: #fff; box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            overflow-x: hidden; transition: 0.3s; padding-top: 60px;
        }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 16px;
            color: #333; font-weight: bold; display: block; transition: 0.2s;
            border-bottom: 1px solid #f0f0f0;
        }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; border: none; background: none; cursor: pointer; }
        #overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); z-index: 999;
        }

        /* CONTAINER UTAMA */
        .container { padding: 20px; padding-bottom: 40px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 15px; }

        /* CARD PROFIL */
        .card-profile {
            background: #fff; border: 1px solid #666; border-radius: 15px;
            overflow: hidden; margin-bottom: 20px; text-align: center;
        }
        .card-profile .top-half { background-color: #d1d5db; height: 80px; position: relative; border-bottom: 1px solid #666;}
        .card-profile .avatar {
            width: 80px; height: 80px; background-color: #333; border-radius: 50%;
            position: absolute; bottom: -40px; left: 50%; transform: translateX(-50%);
            border: 4px solid #fff; display: flex; align-items: center; justify-content: center; color: white; font-size: 35px;
        }
        .card-profile .bottom-half { padding: 50px 20px 20px 20px; }
        .card-profile p { margin: 5px 0; font-size: 14px; }
        .card-profile .name { font-weight: bold; font-size: 16px; }

        /* CARD ABSEN */
        .card-absen {
            background: #fff; border: 1px solid #666; border-radius: 15px;
            padding: 20px; margin-bottom: 20px;
        }
        .card-absen h3 { font-size: 22px; margin-bottom: 10px; font-weight: normal; }
        .input-box {
            display: inline-block; border: 1px solid #666; border-radius: 5px;
            padding: 5px 15px; min-width: 150px; height: 30px; vertical-align: middle;
            background-color: #f8fafc;
        }
        .status-lokasi { font-size: 13px; margin-top: 15px; color: #333; }

        /* TOMBOL ABSEN */
        .btn-absen {
            display: block; width: 100%; padding: 15px; background-color: #2d8a5e;
            color: white; text-align: center; font-size: 18px; font-weight: bold;
            border-radius: 10px; text-decoration: none; border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2); margin-bottom: 30px;
        }
        .btn-absen:active { transform: translateY(2px); box-shadow: none; }

        /* REKAP BULANAN */
        .rekap-title { font-size: 14px; margin-bottom: 10px; }
        .rekap-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }
        .rekap-box {
            background-color: #d1d5db; border: 1px solid #666; border-radius: 10px;
            padding: 15px 10px; text-align: center; font-size: 13px;
        }
        .rekap-box strong { display: block; font-size: 14px; margin-bottom: 5px; }

    </style>
</head>
<body>

    <div class="header-mobile">
        <h2>PT SINAR SANJAYA</h2>
        <button class="menu-btn" onclick="bukaSidebar()">☰</button>
    </div>

    <div id="overlay" onclick="tutupSidebar()"></div>
    <div id="menuSamping" class="sidebar">
        <button class="close-btn" onclick="tutupSidebar()">&times;</button>
        <a href="/pegawai/dashboard">📊 Dashboard</a>
        <a href="/pegawai/riwayat">🕒 Riwayat</a>
        <a href="/pegawai/helpdesk">🎫 Helpdesk</a>
        <a href="/pegawai/cuti">✈️ Cuti & Izin</a>
        <a href="/logout" style="color: red; margin-top: 20px;">🚪 Logout</a>
    </div>

    <div class="container">
        
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <div class="title">Dashboard</div>

        <div class="card-profile">
            <div class="top-half">
                <div class="avatar">👤</div>
            </div>
            <div class="bottom-half">
                <p class="name">{{ Auth::user()->name }}</p>
                <p>Pegawai</p>
                <p>{{ Auth::user()->email }}</p> </div>
        </div>

        @php
            $sudah_absen = $absen_hari_ini ? true : false;
        @endphp

        <div class="card-absen">
            <h3>{{ $sudah_absen ? 'Sudah absen' : 'Belum absen' }}</h3>
            <p style="font-size: 14px;">
                Jam Masuk : 
                <span class="input-box">
                   value="{{ $absen_hari_ini ? $absen_hari_ini->jam_masuk : '--:--' }}"
                </span>
            </p>
            <p class="status-lokasi">
                📍 {{ $sudah_absen ? 'Lokasi terekam' : 'Lokasi menunggu verifikasi' }}
            </p>
        </div>

        @if(!$sudah_absen)
            <a href="/pegawai/verifikasi-presensi" class="btn-absen">Absen Sekarang</a>
        @else
            <form action="/pegawai/absen-pulang" method="POST">
                @csrf
                <button type="submit" class="btn-absen" style="background-color: #e11d48;" onclick="return confirm('Yakin ingin absen pulang sekarang?')">
                    Absen Pulang
                </button>
            </form>
        @endif

        <div class="rekap-title">Rekap Bulanan :</div>
        <div class="rekap-grid">
            <div class="rekap-box">
                <strong>Hadir:</strong>
                {{ $rekap['hadir'] ?? 0 }} Hari
            </div>
            <div class="rekap-box">
                <strong>Telat:</strong>
                {{ $rekap['telat'] ?? 0 }} Hari
            </div>
            <div class="rekap-box">
                <strong>Izin:</strong>
                {{ $rekap['izin'] ?? 0 }} Hari
            </div>
            <div class="rekap-box">
                <strong>Sakit:</strong>
                {{ $rekap['sakit'] ?? 0 }} Hari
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

        
        let waktuIdle;
        function resetTimer() {
            clearTimeout(waktuIdle);
            waktuIdle = setTimeout(logoutOtomatis, 900000); // 15 Menit
        }
        function logoutOtomatis() {
            alert("🔒 Sesi Anda telah habis karena tidak ada aktivitas. Silakan login kembali.");
            window.location.href = '/logout';
        }
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.ontouchstart = resetTimer; 
        document.onkeypress = resetTimer;
        document.onscroll = resetTimer;
    </script>
</body>
</html>