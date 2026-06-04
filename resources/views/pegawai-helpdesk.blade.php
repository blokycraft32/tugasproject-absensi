<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk Pegawai - PT Sinar Sanjaya</title>
    
    <style>
        /* RESET & FONT (SAMA DENGAN DASHBOARD) */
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

        /* LAYOUT UTAMA (2 KOLOM - DIKUNCI MATI) */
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

        /* KARTU FORM HELPDESK (KANAN) */
        .card-form {
            flex: 1; min-width: 350px; width: 100%; background: #fff; border: 1px solid #666; 
            border-radius: 5px; /* Sesuai desain Figma yang sudutnya tidak terlalu membulat */
            padding: 0; overflow: hidden;
        }
        .form-header {
            padding: 25px 30px; border-bottom: 1px solid #666;
        }
        .form-header h2 { font-weight: normal; margin-bottom: 5px; font-size: 26px; }
        .form-header p { color: #555; font-size: 16px; }
        
        .form-body { padding: 30px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #333; }
        
        .form-control {
            width: 100%; padding: 12px 15px; border: 1px solid #666; border-radius: 5px;
            font-size: 15px; background-color: #fff; outline: none;
        }
        .form-control:focus { border-color: #388e3c; }
        
        .flex-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .flex-row .col { flex: 1; }

        /* KOTAK UPLOAD BUKTI */
        .upload-box {
            border: 1px solid #666; border-radius: 5px; padding: 30px 20px;
            text-align: center; cursor: pointer; transition: 0.3s;
            background-color: #fafafa;
        }
        .upload-box:hover { background-color: #f0f0f0; border-color: #388e3c; }
        .upload-box i { font-size: 30px; margin-bottom: 10px; display: block; color: #333; }
        .upload-box p { font-size: 15px; margin-bottom: 5px; color: #333; }
        .upload-box small { font-size: 12px; color: #888; }

        /* TOMBOL SUBMIT (Tambahan agar form bisa dikirim) */
        .btn-submit {
            display: block; width: 100%; padding: 15px; background-color: #2d8a5e; color: white; 
            font-size: 18px; text-align: center; font-weight: bold; border: none; 
            border-radius: 5px; cursor: pointer; margin-top: 30px; transition: 0.3s;
        }
        .btn-submit:hover { background-color: #236d4a; }

        /* ALERT SUKSES (Tambahan CSS untuk notifikasi) */
        .alert-success {
            background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; 
            padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; 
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

    <div class="container">
        
        <div class="card-profil">
            <div class="card-profil-header">Karyawan</div>
            <div class="card-profil-body">
                <div class="ikon-profil">👤</div>
                <h3 style="margin-bottom: 5px;">{{ Auth::user()->name }}</h3>
                <p style="color: #666; margin-bottom: 5px;">Staff</p>
                <p style="color: #666;">NIK: {{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="card-form">
            <div class="form-header">
                <h2>Lapor kendala</h2>
                <p>Ada kendala dengan absensi anda ?</p>
            </div>
            
            <div class="form-body">
                @if (session('success'))
                    <div class="alert-success">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="/pegawai/helpdesk" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="flex-row">
                        <div class="col">
                            <label>Jenis Kendala</label>
                            <select name="jenis_kendala" class="form-control" required>
                                <option value="" disabled selected>Pilih jenis kendala...</option>
                                <option value="Lupa Absen Masuk">Lupa Absen Masuk/Pulang</option>
                                <option value="Sistem Error">Sistem Error / Bug</option>
                                <option value="GPS Tidak Akurat">Lokasi GPS Tidak Akurat</option>
                                <option value="Kamera Tidak Berfungsi">Kamera Tidak Berfungsi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col">
                            <label>Waktu Kejadian</label>
                            <input type="datetime-local" name="waktu_kejadian" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Detail Masalah</label>
                        <textarea name="detail_masalah" class="form-control" rows="5" placeholder="Tuliskan alasan atau kronologi Anda di sini..." required></textarea>
                    </div>

                    <div class="form-group">
                        <div class="upload-box" onclick="document.getElementById('file-upload').click()">
                            <i>☁️</i>
                            <p id="teks-upload">Klik untuk upload bukti ( Foto/screenshoot kendala )</p>
                            <small>Format: JPG, PNG, PDF (Maks 2MB)</small>
                            <input type="file" id="file-upload" name="bukti" style="display: none;" accept="image/png, image/jpeg, application/pdf" onchange="tampilkanNamaFile(this)">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Laporan</button>
                </form>
            </div>
        </div>

    </div>

    <script>
        // --- LOGIKA SIDEBAR ---
        function bukaSidebar() {
            document.getElementById("menuSamping").style.width = "250px";
            document.getElementById("overlay").style.display = "block";
        }
        function tutupSidebar() {
            document.getElementById("menuSamping").style.width = "0";
            document.getElementById("overlay").style.display = "none";
        }

        // --- UBAH TEKS SAAT FILE DIPILIH ---
        function tampilkanNamaFile(input) {
            let teksUpload = document.getElementById('teks-upload');
            if (input.files && input.files[0]) {
                teksUpload.innerText = "File dipilih: " + input.files[0].name;
                teksUpload.style.color = "#2d8a5e";
                teksUpload.style.fontWeight = "bold";
            }
        }
    </script>
</body>
</html>