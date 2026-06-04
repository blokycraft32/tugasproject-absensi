<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Karyawan - Admin</title>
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
        
        .kolom-kiri { width: 320px; min-width: 320px; }
        .card-ringkasan { background: #fff; border: 1px solid #666; border-radius: 10px; padding: 25px; }
        .card-ringkasan h3 { font-size: 18px; margin-bottom: 20px; color: #111; }
        .box-hijau { background-color: #e6f7eb; border: 1px solid #666; border-radius: 10px; padding: 25px 20px; margin-bottom: 20px; }
        .box-hijau h1 { font-size: 60px; color: #155d27; line-height: 1; margin-bottom: 5px; }
        .box-hijau p { font-size: 16px; font-weight: bold; color: #155d27; }
        .list-rincian { list-style: none; padding-left: 5px; }
        .list-rincian li { margin-bottom: 10px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .dot-kuning { width: 12px; height: 12px; background-color: #f1c40f; border-radius: 50%; display: inline-block; }
        .dot-merah { width: 12px; height: 12px; background-color: #e74c3c; border-radius: 50%; display: inline-block; }

        .card-tabel { flex: 1; background: #fff; border: 1px solid #666; border-radius: 15px; padding: 30px; }
        .tabel-header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .search-box { padding: 10px 15px; border: 1px solid #666; border-radius: 8px; width: 250px; outline: none; }
        .btn-search { background-color: #333; color: white; border: none; padding: 0 15px; border-radius: 8px; cursor: pointer; }
        .btn-tambah { background-color: #1e5c3e; color: white; padding: 10px 20px; border: none; border-radius: 20px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; margin-left: 10px;}
        
        .table-custom { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        .table-custom th { background-color: #e0e0e0; padding: 15px; text-align: left; font-size: 13px; color: #333; border: 1px solid #666; }
        .table-custom td { padding: 15px; border: 1px solid #666; vertical-align: middle; background: #fff; }
        
        .badge-status { padding: 5px 15px; border-radius: 5px; font-size: 12px; font-weight: bold; color: white; text-align: center; display: inline-block; width: 80px;}
        .bg-aktif { background-color: #2ecc71; }
        .bg-resign { background-color: #00bcd4; }

        .btn-edit { background-color: #f39c12; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-hapus { background-color: #ff7675; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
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
            <div class="card-ringkasan">
                <h3>Ringkasan Helpdesk</h3>
                <div class="box-hijau">
                    <h1>{{ $pending_helpdesk }}</h1>
                    <p>Tiket Belum Diproses</p>
                </div>
                <ul class="list-rincian">
                    <li><span class="dot-kuning"></span> {{ $lupa_absen }} Lupa Absen</li>
                    <li><span class="dot-merah"></span> {{ $gps_error }} GPS Error</li>
                </ul>
            </div>
        </div>

        <div class="card-tabel">
            
            <div class="tabel-header-area">
                <h2>Master Data Karyawan</h2>
                
                <div style="display: flex;">
                    <form action="/admin/pegawai" method="GET" style="display: flex; gap: 5px; margin: 0;">
                        <input type="text" name="search" class="search-box" placeholder="Cari NIP/Nama...." value="{{ request('search') }}">
                        <button type="submit" class="btn-search">🔍</button>
                    </form>
                    
                    <a href="/admin/pegawai/tambah" class="btn-tambah">+ Tambah Karyawan</a>
                </div>
            </div>

            @if (session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>NAMA LENGKAP</th>
                        <th>JABATAN</th>
                        <th style="text-align: center;">STATUS AKUN</th>
                        <th style="text-align: center;">PENGATURAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawai as $p)
                    <tr>
                        <td>{{ $p->email }}</td> 
                        <td style="font-weight: bold;">{{ $p->name }}</td>
                        <td>{{ $p->jabatan ?? 'Staff' }}</td>
                        <td style="text-align: center;">
                            <span class="badge-status {{ $p->status_akun == 'Resign' ? 'bg-resign' : 'bg-aktif' }}">
                                {{ $p->status_akun ?? 'Aktif' }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="/admin/pegawai/{{ $p->id }}/edit" class="btn-edit">✏️</a>
                            <a href="/admin/pegawai/{{ $p->id }}/hapus" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus akun {{ $p->name }}?')">⛔</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px;">
                            @if(request('search'))
                                Karyawan dengan nama/NIK "<b>{{ request('search') }}</b>" tidak ditemukan. <a href="/admin/pegawai">Tampilkan Semua</a>
                            @else
                                Belum ada data karyawan.
                            @endif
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