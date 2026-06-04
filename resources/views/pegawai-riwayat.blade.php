<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi - PT Sinar Sanjaya</title>
    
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

        /* LAYOUT UTAMA (2 KOLOM) */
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

        /* KARTU RIWAYAT (KANAN) */
        .card-riwayat {
            flex: 1; min-width: 350px; width: 100%; background: #fff; border: 1px solid #666; 
            border-radius: 5px; padding: 0; overflow: hidden;
        }
        .riwayat-header {
            padding: 25px 30px; border-bottom: 1px solid #666;
        }
        .riwayat-header h2 { font-weight: normal; margin-bottom: 5px; font-size: 26px; }
        
        /* DESAIN TABEL */
        .table-container { padding: 30px; overflow-x: auto; }
        .table-custom {
            width: 100%; border-collapse: collapse; 
            border: 1px solid #666; border-radius: 5px; border-style: hidden; box-shadow: 0 0 0 1px #666;
        }
        .table-custom th, .table-custom td {
            padding: 15px; text-align: left; border-bottom: 1px solid #ccc;
        }
        .table-custom th { background-color: #f9f9f9; border-bottom: 1px solid #666; font-weight: bold; }
        .table-custom tbody tr:hover { background-color: #f1f1f1; }
        
        .badge-status {
            padding: 5px 10px; border-radius: 20px; font-size: 14px; font-weight: bold; text-align: center; display: inline-block;
        }
        .status-hadir { background-color: #e8f5e9; color: #2e7d32; }
        .status-telat { background-color: #ffebee; color: #c62828; }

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

        <div class="card-riwayat">
            <div class="riwayat-header">
                <h2>Aktifitas Terakhir</h2>
            </div>
            
            <div class="table-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat_absen as $data)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $data->jam_masuk ? $data->jam_masuk . ' WIB' : '--:--' }}</td>
                            
                            <td>{{ $data->jam_pulang ? $data->jam_pulang . ' WIB' : '--:--' }}</td> 
                            
                            <td style="font-size: 14px; color: #555;">{{ Str::limit($data->lokasi, 30) }}</td>
                            <td>
                                @if($data->status == 'Hadir')
                                    <span class="badge-status status-hadir">Hadir</span>
                                @else
                                    <span class="badge-status status-telat">{{ $data->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #888; padding: 30px;">
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
    </script>
</body>
</html>