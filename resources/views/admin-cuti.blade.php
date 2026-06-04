<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Cuti - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fafafa; color: #333; }
        .header-top { display: flex; justify-content: space-between; align-items: center; background-color: #2c3e50; color: white; padding: 15px 30px; }
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0; background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2); overflow-x: hidden; transition: 0.4s; padding-top: 60px; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 18px; color: #333; font-weight: bold; display: block; transition: 0.2s; }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; }
        #overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999; }

        .container { display: flex; gap: 30px; padding: 40px; max-width: 1400px; margin: 0 auto; }
        
        .kolom-kiri { width: 350px; }
        .card-kalender { background: #fff; border: 1px solid #666; border-radius: 10px; padding: 20px; }
        .blackout-form { margin-top: 20px; padding-top: 15px; border-top: 1px dashed #ccc; }
        .btn-blackout { background: #000; color: #fff; border: none; padding: 8px; width: 100%; border-radius: 5px; cursor: pointer; }

        .card-tabel { flex: 1; background: #fff; border: 1px solid #666; border-radius: 10px; padding: 30px; }
        .tabel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { background: #e0e0e0; padding: 12px; text-align: left; border: 1px solid #666; font-size: 13px; }
        .table-custom td { padding: 15px; border: 1px solid #666; vertical-align: middle; }

        .badge-izin { padding: 5px 12px; border-radius: 5px; font-weight: bold; font-size: 12px; }
        .bg-sakit { background: #fde2e2; color: #c62828; }
        .bg-cuti { background: #e3f2fd; color: #1976d2; border: 1px solid #1976d2; }

        .btn-setuju { background: #1e7145; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
        .btn-tolak { background: #c0392b; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<div class="header-top">
    <div style="display: flex; align-items: center;">
        <button onclick="bukaSidebar()" style="font-size: 24px; cursor: pointer; border: none; background: transparent; color: white; margin-right: 15px;">☰</button>
        <h2>PT SINAR SANJAYA</h2>
    </div>
    <div>👤 {{ Auth::user()->name }} ⌵</div>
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
        <div class="card-kalender">
            <h3 style="text-align: center; margin-bottom: 15px;">Data Blackout Date</h3>
            
            <div style="background: #f9f9f9; border: 1px solid #ccc; border-radius: 5px; max-height: 250px; overflow-y: auto; padding: 15px;">
                @forelse($blackouts as $b)
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: 8px; margin-bottom: 8px;">
                        <div>
                            <strong style="font-size: 14px; color: #c0392b;">{{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('d F Y') }}</strong><br>
                            <span style="font-size: 12px; color: #666;">{{ $b->keterangan }}</span>
                        </div>
                        <a href="/admin/blackout/{{ $b->id }}/hapus" style="color: red; text-decoration: none; font-weight: bold; font-size: 18px;" onclick="return confirm('Hapus tanggal blackout ini?')">✖</a>
                    </div>
                @empty
                    <p style="font-size: 13px; color: #888; text-align: center;">Belum ada tanggal yang dikunci.</p>
                @endforelse
            </div>

            <div class="blackout-form">
                <p style="font-weight: bold; font-size: 14px; margin-bottom: 10px;">Atur Blackout Baru 🚫</p>
                <form action="/admin/blackout" method="POST">
                    @csrf
                    <input type="date" name="tanggal" style="width: 100%; padding: 8px; margin-bottom: 8px;" required>
                    <input type="text" name="keterangan" placeholder="Alasan (Misal: Audit ISO)" style="width: 100%; padding: 8px; margin-bottom: 8px;" required>
                    <button type="submit" class="btn-blackout">Kunci Tanggal</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card-tabel">
        <div class="tabel-header">
            <h2>Kelola Pengajuan Cuti & Sakit</h2>
        </div>

        @if (session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">✅ {{ session('success') }}</div>
        @endif

        <table class="table-custom">
            <thead>
                <tr>
                    <th>KARYAWAN</th>
                    <th>JENIS IZIN</th>
                    <th>TANGGAL / ALASAN</th>
                    <th>BUKTI LAMPIRAN</th>
                    <th>AKSI/APPROVAL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuan_cuti as $cuti)
                <tr>
                    <td>
                        <strong>{{ $cuti->nama_pegawai }}</strong><br>
                        <small>{{ \Carbon\Carbon::parse($cuti->created_at)->format('d M Y') }}</small>
                    </td>
                    <td>
                        <span class="badge-izin {{ $cuti->jenis_izin == 'Sakit' ? 'bg-sakit' : 'bg-cuti' }}">
                            {{ $cuti->jenis_izin }}
                        </span>
                    </td>
                    <td>
                        <small>{{ $cuti->tanggal_mulai }} s/d {{ $cuti->tanggal_selesai }}</small><br>
                        <span style="font-style: italic;">"{{ $cuti->alasan }}"</span>
                    </td>
                    <td>
                        @if($cuti->file_bukti)
                            <a href="{{ asset('storage/'.$cuti->file_bukti) }}" target="_blank" style="color: #27ae60; font-size: 12px; font-weight: bold;">Lihat Bukti</a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <form action="/admin/cuti/{{ $cuti->id }}/setuju" method="POST" style="display:inline;"> @csrf <button class="btn-setuju">Setujui</button></form>
                        <form action="/admin/cuti/{{ $cuti->id }}/tolak" method="POST" style="display:inline;"> @csrf <button class="btn-tolak">Tolak</button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center;">Belum ada pengajuan baru.</td></tr>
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