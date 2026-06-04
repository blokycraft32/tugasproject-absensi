<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Kehadiran - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        .header-top { display: flex; justify-content: space-between; align-items: center; background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc; }
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0; background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2); overflow-x: hidden; transition: 0.4s; padding-top: 60px; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 18px; color: #333; font-weight: bold; display: block; transition: 0.2s; }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; color: #333; cursor: pointer; text-decoration: none;}
        #overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999; }

        .container { display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; max-width: 1300px; margin: 0 auto; }
        
        /* KARTU KIRI (ALAT EKSPOR) */
        .kolom-kiri { width: 320px; min-width: 320px; }
        .card-ekspor { background: #fff; border: 1px solid #666; border-radius: 10px; padding: 25px; height: fit-content; }
        .card-ekspor h3 { font-size: 18px; margin-bottom: 10px; }
        .card-ekspor p { font-size: 12px; color: #666; margin-bottom: 20px; line-height: 1.5; }
        .box-excel { background-color: #e6f7eb; border: 1px dashed #27ae60; border-radius: 10px; padding: 30px 20px; text-align: center; margin-bottom: 20px; }
        .box-excel h2 { color: #1e7145; font-size: 18px; margin-top: 10px; }
        .btn-download { background-color: #1e5c3e; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; font-weight: bold; cursor: pointer; margin-bottom: 10px; font-size: 14px;}
        .btn-cetak { background-color: #fff; color: #1e5c3e; border: 1px solid #1e5c3e; padding: 12px; width: 100%; border-radius: 5px; font-weight: bold; cursor: pointer; font-size: 14px;}

        /* KARTU KANAN (TABEL REKAP) */
        .card-tabel { flex: 1; background: #fff; border: 1px solid #666; border-radius: 15px; padding: 30px; }
        .card-tabel h2 { margin-bottom: 25px; font-size: 20px; text-transform: uppercase; }
        
        .filter-area { display: flex; gap: 15px; align-items: flex-end; margin-bottom: 20px; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { font-size: 12px; font-weight: bold; margin-bottom: 5px; }
        .filter-input { padding: 8px 12px; border: 1px solid #666; border-radius: 5px; font-size: 13px; outline: none; }
        .btn-filter { background-color: #fff; border: 1px solid #666; padding: 8px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; height: 35px; }

        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { padding: 15px 10px; text-align: center; font-size: 13px; border-bottom: 2px solid #333; text-transform: uppercase; }
        .table-custom th:first-child { text-align: left; }
        .table-custom td { padding: 15px 10px; text-align: center; border-bottom: 1px solid #ccc; font-size: 14px; font-weight: bold; }
        .table-custom td:first-child { text-align: left; font-weight: normal; }
        
        .text-hijau { color: #2ecc71; }
        .text-merah { color: #e74c3c; }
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
            <div class="card-ekspor">
                <h3>Alat Ekspor</h3>
                <p>Gunakan fitur ini untuk merekap absensi bulanan. Data akan diekspor dalam format yang siap digunakan untuk perhitungan Payroll.</p>
                
                <div class="box-excel">
                    <h1 style="font-size: 40px; color: #1e7145;">📄</h1>
                    <h2>Format Excel (.xlsx)</h2>
                </div>

                <a href="/admin/monitoring/export" style="text-decoration: none;">
                    <button class="btn-download">📥 Download Data</button>
                </a>
                <button class="btn-cetak" onclick="window.print()">🖨️ Cetak PDF</button>
            </div>
        </div>

        <div class="card-tabel">
            <h2>Rekapitulasi Kehadiran</h2>
            
            <form action="/admin/rekapitulasi" method="GET" class="filter-area">
                <div class="filter-group">
                    <label>dari tanggal</label>
                    <input type="date" name="dari_tanggal" class="filter-input" value="{{ $dari_tanggal }}">
                </div>
                <div class="filter-group">
                    <label>sampai tanggal</label>
                    <input type="date" name="sampai_tanggal" class="filter-input" value="{{ $sampai_tanggal }}">
                </div>
                <div class="filter-group">
                    <label>departemen (jabatan)</label>
                    <input type="text" name="departemen" class="filter-input" placeholder="Cari divisi..." value="{{ $departemen }}">
                </div>
                <button type="submit" class="btn-filter">filter</button>
            </form>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>NIK/nama lengkap</th>
                        <th>Hadir</th>
                        <th>Telat</th>
                        <th>Izin Cuti</th>
                        <th>Alpha</th>
                        <th>Total Jam Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekap_data as $data)
                    <tr>
                        <td>
                            <strong>{{ $data->nama }}</strong><br>
                            <span style="font-size: 12px; color: #666;">{{ $data->nik }}</span>
                        </td>
                        <td class="text-hijau">{{ $data->hadir }}</td>
                        <td class="{{ $data->telat > 0 ? 'text-merah' : '' }}">{{ $data->telat }}</td>
                        <td>{{ $data->cuti }}</td>
                        <td>{{ $data->alpha }}</td>
                        <td>{{ $data->total_jam }} Jam</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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