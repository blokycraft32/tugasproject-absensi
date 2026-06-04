<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Helpdesk - Admin</title>
    
    <style>
        /* RESET & FONT */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        /* HEADER ATAS (Tema Gelap Admin) */
        .header-top {
            display: flex; justify-content: space-between; align-items: center;
            background-color: #2c3e50; color: white;
            padding: 15px 30px; border-bottom: 2px solid #1a252f;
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
            display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; max-width: 1300px; margin: 0 auto;
        }

        /* KOLOM KIRI (Ringkasan Helpdesk) */
        .kolom-kiri { width: 320px; min-width: 320px; }
        .card-ringkasan {
            background: #fff; border: 1px solid #666; border-radius: 10px; padding: 25px;
        }
        .card-ringkasan h3 { font-size: 18px; margin-bottom: 20px; color: #111; }
        
        .box-hijau {
            background-color: #e6f7eb; border: 1px solid #666; border-radius: 10px;
            padding: 25px 20px; margin-bottom: 20px;
        }
        .box-hijau h1 { font-size: 60px; color: #155d27; line-height: 1; margin-bottom: 5px; }
        .box-hijau p { font-size: 16px; font-weight: bold; color: #155d27; }

        .list-rincian { list-style: none; padding-left: 5px; }
        .list-rincian li { margin-bottom: 10px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .dot-kuning { width: 12px; height: 12px; background-color: #f1c40f; border-radius: 50%; display: inline-block; }
        .dot-merah { width: 12px; height: 12px; background-color: #e74c3c; border-radius: 50%; display: inline-block; }

        /* KOLOM KANAN (Tabel Helpdesk) */
        .card-tabel {
            flex: 1; background: #fff; border: 1px solid #666; border-radius: 15px; padding: 30px;
        }
        .tabel-header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .tabel-header-area h2 { font-weight: normal; font-size: 26px; }
        .search-box {
            padding: 10px 15px; border: 1px solid #666; border-radius: 8px; width: 250px; outline: none;
        }

        /* TABEL DESAIN */
        .table-helpdesk { width: 100%; border-collapse: collapse; border-top: 1px solid #666; }
        .table-helpdesk th { background-color: #e0e0e0; padding: 15px; text-align: left; font-size: 13px; color: #333; border: 1px solid #666; }
        .table-helpdesk td { padding: 15px; border: 1px solid #666; border-top: none; vertical-align: middle; }
        
        .nama-karyawan { font-weight: bold; font-size: 15px; }
        .tgl-karyawan { font-size: 12px; color: #666; }
        
        /* BADGE KENDALA */
        .badge-kendala { padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; text-align: center; display: inline-block; }
        .bg-lupa { background-color: #fcd5b4; color: #d35400; }
        .bg-gps { background-color: #aed6f1; color: #2980b9; }

        /* LINK FILE */
        .deskripsi-teks { font-size: 13px; font-style: italic; color: #333; margin-bottom: 5px; }
        .link-file { font-size: 12px; color: #27ae60; text-decoration: none; font-weight: bold; }
        .link-file:hover { text-decoration: underline; }

        /* TOMBOL AKSI */
        .btn-setuju { background-color: #1e7145; color: white; padding: 6px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; transition: 0.3s; margin-right: 5px;}
        .btn-setuju:hover { background-color: #154d2f; }
        .btn-tolak { background-color: #c0392b; color: white; padding: 6px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; transition: 0.3s; }
        .btn-tolak:hover { background-color: #962d22; }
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
            <div class="card-ringkasan">
                <h3>Ringkasan Helpdesk</h3>
                
                <div class="box-hijau">
                    <h1>{{ $total_pending }}</h1>
                    <p>Tiket Belum Diproses</p>
                </div>

                <ul class="list-rincian">
                    <li><span class="dot-kuning"></span> {{ $lupa_absen }} Lupa Absen</li>
                    <li><span class="dot-merah"></span> {{ $gps_error }} GPS Error</li>
                </ul>
            </div>
        </div>

        <div class="card-tabel">
            @if (session('success'))
                <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">
                    ✅ {{ session('success') }}
                </div>
            @endif
            <div class="tabel-header-area">
                <h2>Kelola Laporan kendala</h2>
                <input type="text" class="search-box" placeholder="Cari NIP/Nama.......">
            </div>

            <table class="table-helpdesk">
                <thead>
                    <tr>
                        <th>KARYAWAN</th>
                        <th>JENIS KENDALA</th>
                        <th>DETAIL/ BUKTI</th>
                        <th>AKSI/APPROVAL</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tiket_pending as $tiket)
                    <tr>
                        <td>
                            <div class="nama-karyawan">{{ $tiket->nama_pegawai }}</div>
                            <div class="tgl-karyawan">{{ \Carbon\Carbon::parse($tiket->created_at)->translatedFormat('d M Y') }}</div>
                        </td>
                        <td>
                            @if($tiket->jenis_kendala == 'Lupa Absen Masuk')
                                <span class="badge-kendala bg-lupa">{{ $tiket->jenis_kendala }}</span>
                            @else
                                <span class="badge-kendala bg-gps">{{ $tiket->jenis_kendala }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="deskripsi-teks">"{{ Str::limit($tiket->deskripsi, 40) }}"</div>
                            @if($tiket->file_bukti)
                                <a href="{{ asset('storage/' . $tiket->file_bukti) }}" target="_blank" class="link-file">Lihat Bukti Lampiran</a>
                            @else
                                <span style="font-size: 12px; color: #999;">Tidak ada lampiran</span>
                            @endif
                        </td>
                        <td>
                            <form action="/admin/helpdesk/{{ $tiket->id }}/setuju" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-setuju">Setujui</button>
                            </form>
                            
                            <form action="/admin/helpdesk/{{ $tiket->id }}/tolak" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-tolak">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: #666;">
                            Belum ada tiket kendala baru 🎉
                        </td>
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
    </script>
</body>
</html>