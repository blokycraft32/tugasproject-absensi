<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti & Izin - PT Sinar Sanjaya</title>
    
    <style>
        /* RESET & FONT */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        /* HEADER & SIDEBAR (SAMA) */
        .header-top {
            display: flex; justify-content: space-between; align-items: center;
            background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc;
        }
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-right { display: flex; align-items: center; gap: 10px; font-weight: bold; }
        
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
            display: flex; flex-wrap: nowrap; gap: 30px; padding: 40px; max-width: 1200px; margin: 0 auto;
        }

        /* KARTU PROFIL (KIRI) */
        .card-profil {
            width: 280px; min-width: 280px; background: #fff; border: 1px solid #666; border-radius: 10px; overflow: hidden; height: fit-content;
        }
        .card-profil-header { background: #d9d9d9; padding: 15px; font-weight: bold; border-bottom: 1px solid #666; }
        .card-profil-body { padding: 30px 20px; text-align: center; }
        .ikon-profil {
            width: 100px; height: 100px; background: #333; border-radius: 50%; margin: 0 auto 15px auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 40px;
        }

        /* KARTU FORM CUTI (KANAN) */
        .card-form {
            flex: 1; min-width: 350px; width: 100%; background: #fff; border: 1px solid #666; border-radius: 5px; padding: 0; overflow: hidden;
        }
        .form-header {
            padding: 25px 30px; border-bottom: 1px solid #666; display: flex; justify-content: space-between; align-items: center;
        }
        .form-header h2 { font-weight: normal; margin-bottom: 5px; font-size: 26px; }
        .form-header p { color: #555; font-size: 16px; }
        
        /* INDIKATOR JATAH CUTI */
        .badge-cuti {
            background-color: #e3f2fd; color: #1565c0; padding: 10px 15px; border-radius: 8px; border: 1px solid #90caf9; font-weight: bold; text-align: center;
        }

        .form-body { padding: 30px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #333; font-weight: bold; }
        
        .form-control {
            width: 100%; padding: 12px 15px; border: 1px solid #666; border-radius: 5px; font-size: 15px; background-color: #fff; outline: none;
        }
        .form-control:focus { border-color: #388e3c; }
        
        .flex-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .flex-row .col { flex: 1; }

        /* KOTAK UPLOAD BUKTI */
        .upload-box {
            border: 1px dashed #666; border-radius: 5px; padding: 25px 20px; text-align: center; cursor: pointer; transition: 0.3s; background-color: #fafafa;
        }
        .upload-box:hover { background-color: #f0f0f0; border-color: #388e3c; }
        .upload-box p { font-size: 15px; margin-bottom: 5px; color: #333; }
        .upload-box small { font-size: 12px; color: #888; }

        .btn-submit {
            display: block; width: 100%; padding: 15px; background-color: #2d8a5e; color: white; font-size: 18px; text-align: center; font-weight: bold; border: none; border-radius: 5px; cursor: pointer; margin-top: 30px; transition: 0.3s;
        }
        .btn-submit:hover { background-color: #236d4a; }

        .peringatan-info {
            display: none; padding: 12px; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; border-radius: 5px; font-size: 13px; margin-top: 10px;
        }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; }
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

        <div class="card-form">
            <div class="form-header">
                <div>
                    <h2>Pengajuan Cuti & Izin</h2>
                    <p>Silakan isi form untuk mengajukan ketidakhadiran.</p>
                </div>
                <!-- BAGIAN YANG DIUBAH: Menampilkan Sisa Cuti Dinamis -->
                <div class="badge-cuti">
                    Sisa Cuti Tahunan<br>
                    <span style="font-size: 24px;">{{ $sisa_cuti ?? 12 }} Hari</span>
                </div>
            </div>
            
            <div class="form-body">
                @if (session('success'))
                    <div class="alert-success">✅ {{ session('success') }}</div>
                @endif
                
                @if ($errors->any())
                    <div class="alert-error">❌ {{ $errors->first() }}</div>
                @endif

                <form action="/pegawai/cuti" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label>Jenis Pengajuan</label>
                        <select name="jenis_izin" id="jenis_pengajuan" class="form-control" onchange="cekJenisIzin()" required>
                            <option value="" disabled selected>Pilih jenis...</option>
                            <option value="Cuti Tahunan">Cuti Tahunan (Memotong Jatah)</option>
                            <option value="Sakit">Izin Sakit</option>
                            <option value="Izin Penting">Izin Keperluan Mendesak/Keluarga</option>
                        </select>
                        <div id="info-sakit" class="peringatan-info">
                            ⚠️ <b>Perhatian:</b> Izin sakit wajib melampirkan foto Surat Keterangan Dokter di kolom lampiran bawah.
                        </div>
                    </div>

                    <div class="flex-row">
                        <div class="col">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required onchange="cekBlackout(this)">
                        </div>
                        <div class="col">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required onchange="cekBlackout(this)">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan / Alasan</label>
                        <textarea name="alasan" class="form-control" rows="4" placeholder="Jelaskan alasan pengajuan Anda..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Lampiran Dokumen (Opsional / Wajib untuk Sakit)</label>
                        <div class="upload-box" onclick="document.getElementById('file-upload').click()">
                            <p id="teks-upload">📎 Klik untuk upload bukti (Surat Dokter / Bukti lainnya)</p>
                            <small>Format: JPG, PNG, PDF (Maks 2MB)</small>
                            <input type="file" id="file-upload" name="file_bukti" style="display: none;" accept="image/*,.pdf" onchange="tampilkanNamaFile(this)">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pengajuan</button>
                </form>
            </div>
        </div>

    </div>

    <script>
        // Tangkap data blackout dari controller
        const blackoutDates = @json($blackouts);

        function bukaSidebar() {
            document.getElementById("menuSamping").style.width = "250px";
            document.getElementById("overlay").style.display = "block";
        }
        function tutupSidebar() {
            document.getElementById("menuSamping").style.width = "0";
            document.getElementById("overlay").style.display = "none";
        }

        // Tampilkan peringatan jika milih Sakit
        function cekJenisIzin() {
            let jenis = document.getElementById('jenis_pengajuan').value;
            let infoSakit = document.getElementById('info-sakit');
            
            if(jenis === 'Sakit') {
                infoSakit.style.display = 'block';
            } else {
                infoSakit.style.display = 'none';
            }
        }

        // Fungsi Validasi Blackout Date
        function cekBlackout(input) {
            let jenis = document.getElementById('jenis_pengajuan').value;
            
            // JIKA SAKIT, ABAIKAN BLACKOUT!
            if (jenis === 'Sakit') {
                return; 
            }

            let tanggalDipilih = input.value;
            if (blackoutDates.includes(tanggalDipilih)) {
                alert("⛔ Maaf, tanggal " + tanggalDipilih + " sedang dikunci oleh HRD (Blackout Date). Anda tidak bisa mengajukan cuti di tanggal ini.");
                input.value = ""; // Kosongkan kembali inputnya
            }
        }

        function tampilkanNamaFile(input) {
            let teksUpload = document.getElementById('teks-upload');
            if (input.files && input.files[0]) {
                teksUpload.innerHTML = "<b>File dipilih:</b> " + input.files[0].name;
                teksUpload.style.color = "#1565c0";
            }
        }
    </script>
</body>
</html>