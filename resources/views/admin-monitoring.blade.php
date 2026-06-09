<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kehadiran - Admin</title>
    
    <style>
        /* RESET & FONT */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        /* HEADER ATAS (Tema Gelap Admin) */
        .header-top {
            display: flex; justify-content: space-between; align-items: center;
            background-color: #2c3e50; color: white; padding: 15px 30px; border-bottom: 2px solid #1a252f;
        }
        .header-left { display: flex; align-items: center; }
        .header-right { display: flex; align-items: center; gap: 10px; font-weight: bold; }
        
        /* SIDEBAR (Pop-up Menu) */
        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0;
            background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2);
            overflow-x: hidden; transition: 0.4s; padding-top: 60px;
        }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 18px; color: #333; font-weight: bold; display: block; transition: 0.2s;
        }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; }
        #overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999;
        }

        /* LAYOUT UTAMA */
        .container {
            display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; max-width: 1400px; margin: 0 auto;
        }

        /* KOLOM KIRI (Profil & Statistik) */
        .kolom-kiri { width: 300px; min-width: 300px; display: flex; flex-direction: column; gap: 20px; }
        
        .card-profil { background: #fff; border: 1px solid #666; border-radius: 10px; overflow: hidden; }
        .card-profil-header { background: #d9d9d9; padding: 15px; font-weight: bold; border-bottom: 1px solid #666; color: #333; }
        .card-profil-body { padding: 30px 20px; text-align: center; }
        .ikon-profil {
            width: 100px; height: 100px; background: #2c3e50; border-radius: 50%; margin: 0 auto 15px auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 40px;
        }

        /* STATISTIK BOX */
        .card-statistik { background: #fff; border: 1px solid #666; border-radius: 10px; padding: 20px; }
        .card-statistik h4 { margin-bottom: 15px; font-size: 16px; font-weight: normal; }
        .grid-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .box-stat { background-color: #d9d9d9; padding: 15px; border-radius: 8px; text-align: center; border: 1px solid #aaa;}
        .box-stat span { display: block; margin-top: 5px; font-size: 22px; font-weight: bold; }
        .text-hijau { color: #2e7d32; }
        .text-merah { color: #c62828; }
        
        .box-pending { background-color: #d9d9d9; padding: 15px; border-radius: 8px; text-align: center; border: 1px solid #aaa; }
        .box-pending span { display: block; margin-top: 5px; font-size: 20px; font-weight: bold; color: #e65100; }

        /* KOLOM KANAN (Tabel Monitoring) */
        .card-tabel { flex: 1; background: #fff; border: 1px solid #666; border-radius: 15px; padding: 30px; overflow-x: auto;}
        .tabel-header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .tabel-header-area h2 { font-weight: normal; font-size: 26px; }
        
        .btn-export { background-color: #1e5c3e; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-export:hover { background-color: #15422b; }
        .btn-rekap { background-color: #6edbf7; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; width: 100%; }
        .btn-rekap:hover { background-color: #55c8e6; }

        /* TABEL DESAIN */
        .table-monitor { width: 100%; border-collapse: collapse; border-top: 1px solid #666; }
        .table-monitor th { background-color: #e0e0e0; padding: 15px; text-align: left; font-size: 13px; color: #333; border: 1px solid #666; }
        .table-monitor td { padding: 15px; border: 1px solid #666; border-top: none; vertical-align: middle; }
        
        .nama-karyawan { font-weight: bold; font-size: 15px; }
        .jabatan-karyawan { font-size: 12px; color: #666; }
        
        /* REKAP KECIL */
        .rekap-badge { font-size: 11px; background: #eee; padding: 3px 6px; border-radius: 4px; display: inline-block; margin: 2px; border: 1px solid #ccc;}
        
        /* BADGE STATUS */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; color: white; text-align: center; display: inline-block; }
        .bg-hijau { background-color: #2ecc71; }
        .bg-oren { background-color: #f39c12; }
        .bg-merah { background-color: #ff7675; color: white; }

        .btn-detail { background-color: #1e5c3e; color: white; padding: 5px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; transition: 0.3s; }
        .btn-detail:hover { background-color: #15422b; }

        /* DESAIN MODAL (POP-UP) FOTO */
        .modal {
            display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.7); justify-content: center; align-items: center;
        }
        .modal-content {
            background-color: #fff; padding: 25px; border-radius: 12px; width: 400px; text-align: center; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .modal-close { position: absolute; top: 10px; right: 15px; font-size: 28px; cursor: pointer; color: #666; transition: 0.2s; }
        .modal-close:hover { color: #f00; }
        .foto-absen { width: 100%; height: auto; max-height: 300px; object-fit: cover; border-radius: 8px; margin-top: 15px; border: 2px solid #ccc; }
    </style>
</head>
<body>

    <div class="header-top">
        <div class="header-left">
            <button onclick="bukaSidebar()" style="font-size: 24px; cursor: pointer; border: none; background: transparent; color: white; margin-right: 15px;">☰</button>
            <h2 style="letter-spacing: 1px;">PT SINAR SANJAYA</h2>
        </div>

        <div class="header-right">
            <a href="/admin/profil" style="text-decoration: none; color: white; display: flex; align-items: center; gap: 5px;">
                👤 {{ Auth::user()->name }} ⌵
            </a>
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
            <div class="card-profil">
                <div class="card-profil-header">Administrator</div>
                <div class="card-profil-body">
                    <div class="ikon-profil">👑</div>
                    <h3 style="margin-bottom: 5px;">{{ Auth::user()->name }}</h3>
                    <p style="color: #666; margin-bottom: 5px;">HRD Administrator</p>
                    <p style="color: #666;">NIK/NIP: ADMIN-01</p>
                </div>
            </div>

            <div class="card-statistik">
                <h4>Statistik Hari ini</h4>
                <div class="grid-stats">
                    <div class="box-stat">
                        Hadir
                        <span class="text-hijau">{{ $total_hadir }}</span>
                    </div>
                    <div class="box-stat">
                        Telat
                        <span class="text-merah">{{ $total_telat }}</span>
                    </div>
                </div>
                <div class="box-pending">
                    Pending Help desk
                    <span>{{ $pending_helpdesk }} Tiket</span>
                </div>
            </div>
        </div>

        <div class="card-tabel">
           <div class="tabel-header-area">
                <h2>Monitoring Kehadiran</h2>
                
                <div style="display: flex; flex-direction: column; gap: 10px; width: 140px;">
                    <a href="/admin/monitoring/export" class="btn-export" style="text-decoration: none; text-align: center; display: block;">Export Excel</a>
                    <a href="/admin/rekapitulasi" class="btn-rekap" style="text-decoration: none; text-align: center; display: block;">Rekapitulasi</a>
                </div>
            </div>

            <table class="table-monitor">
                <thead>
                    <tr>
                        <th>NAMA KARYAWAN</th>
                        <th>JAM MASUK</th>
                        <th>JAM PULANG</th>
                        <th>LOKASI & TIPE GPS</th>
                        <th>STATUS KEHADIRAN</th>
                        <th>REKAP BULAN INI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_monitoring as $data)
                    <tr>
                        <td>
                            <div class="nama-karyawan">{{ $data->nama_pegawai }}</div>
                            <div class="jabatan-karyawan">Karyawan</div>
                        </td>
                        
                        <td>{{ $data->jam_masuk ? $data->jam_masuk . ' WIB' : '--:--' }}</td>
                        <td>{{ $data->jam_pulang ? $data->jam_pulang . ' WIB' : '--:--' }}</td> 
                        
                        <td style="font-size: 13px; max-width: 150px;">
                            📍 {{ $data->lokasi ? $data->lokasi : '-' }}
                        </td>
                        
                        <td>
                            @if($data->status == 'Hadir')
                                <span class="badge bg-hijau">Hadir (Tepat Waktu)</span>
                            @elseif($data->status == 'Telat')
                                <span class="badge bg-oren">Telat</span>
                            @else
                                <span class="badge bg-merah">Belum Absen</span>
                            @endif
                        </td>
                        
                        <td style="max-width: 160px;">
                            <span class="rekap-badge">✅ Hadir: {{ $data->rekap_hadir }}</span>
                            <span class="rekap-badge">⚠️ Telat: {{ $data->rekap_telat }}</span>
                            <span class="rekap-badge">✈️ Izin: {{ $data->rekap_izin }}</span>
                            <span class="rekap-badge">🤒 Sakit: {{ $data->rekap_sakit }}</span>
                        </td>
                        
                        <td>
                            <button class="btn-detail" 
                                onclick="bukaModal(this)" 
                                data-nama="{{ $data->nama_pegawai }}" 
                                data-jam="{{ $data->jam_masuk }}" 
                                data-lokasi="{{ $data->lokasi }}" 
                                data-foto="{{ $data->foto }}"> Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px;">Belum ada pegawai yang terdaftar.</td>
                    </tr>
                    @endforelse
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

        // --- LOGIKA POP-UP DETAIL FOTO ---
        function bukaModal(btn) {
            let nama = btn.getAttribute('data-nama');
            let jam = btn.getAttribute('data-jam');
            let lokasi = btn.getAttribute('data-lokasi');
            let foto = btn.getAttribute('data-foto');

            document.getElementById('modalNama').innerText = nama;
            document.getElementById('modalJam').innerText = jam ? "Jam Absen: " + jam + " WIB" : "Belum Absen";
            document.getElementById('modalLokasi').innerText = lokasi ? "📍 " + lokasi : "Lokasi tidak diketahui";
            
            let img = document.getElementById('modalFoto');
            let noFoto = document.getElementById('modalNoFoto');
            
            if(foto && foto !== "") {
                img.src = foto;
                img.style.display = "block";
                noFoto.style.display = "none";
            } else {
                img.style.display = "none";
                noFoto.style.display = "block";
            }
            
            document.getElementById('modalDetail').style.display = "flex";
        }

        function tutupModal() {
            document.getElementById('modalDetail').style.display = "none";
        }
    </script>

    <div id="modalDetail" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="tutupModal()">&times;</span>
            <h2 id="modalNama" style="margin-bottom: 5px;">Nama Pegawai</h2>
            <p id="modalJam" style="color: #2e7d32; font-weight: bold;"></p>
            <p id="modalLokasi" style="color: #666; font-size: 13px; margin-top: 5px;"></p>
            
            <img id="modalFoto" src="" alt="Foto Absen" class="foto-absen" style="display: none;">
            
            <div id="modalNoFoto" style="padding: 40px 20px; background: #eee; border-radius: 8px; margin-top: 15px; color: #888; display: none;">
                📷<br>Belum ada foto absen hari ini.
            </div>
        </div>
    </div>
</body>
</html>