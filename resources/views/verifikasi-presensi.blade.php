<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kehadiran - PT SINAR SANJAYA</title>
    <style>
        /* 1. CSS DASAR & SIDEBAR (Sama dengan Dashboard) */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fafafa; color: #333; }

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
            padding: 15px 25px; text-decoration: none; font-size: 18px;
            color: #333; font-weight: bold; display: block; transition: 0.2s;
        }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; cursor: pointer;}
        #overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); z-index: 999;
        }

        /* 2. LAYOUT KONTEN VERIFIKASI (Sesuai Desain Figma) */
        .main-container { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .flex-layout { display: flex; gap: 30px; align-items: flex-start; margin-top: 20px; }

        .sidebar-left {
            width: 320px; background: white; border: 1px solid #666; border-radius: 20px; padding: 25px;
        }
        .btn-lokasi {
            width: 100%; padding: 25px; border-radius: 20px; border: 1px solid #ccc;
            margin-top: 15px; cursor: pointer; text-align: center; transition: 0.3s;
            background: #e0e0e0; display: flex; flex-direction: column; align-items: center; gap: 10px;
        }
        .btn-lokasi.active { background: #60d38d; border-color: #388e3c; }

        .main-card {
            flex: 1; background: white; border: 1px solid #666; border-radius: 20px;
            padding: 30px; display: flex; flex-direction: column; align-items: center;
        }
        .preview-wrapper { display: flex; gap: 20px; width: 100%; margin-bottom: 25px; }
        
        .box-preview {
            flex: 1; height: 280px; border: 2px solid #666; border-radius: 20px;
            display: flex; flex-direction: column; align-items: center; justify-content: center; overflow: hidden;
            background: #fff; position: relative; padding: 15px; text-align: center;
        }
        .box-preview video { width: 100%; height: 100%; object-fit: cover; }

        .btn-konfirmasi {
            width: 80%; padding: 18px; background: #2d8a5e; color: white;
            border: none; border-radius: 40px; font-size: 20px; font-weight: bold;
            cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.2); transition: 0.3s;
        }
        .btn-konfirmasi:hover { background: #236d4a; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .flex-layout { flex-direction: column; }
            .sidebar-left, .main-card { width: 100%; }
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

    <div class="main-container">
        <h1>Verifikasi Kehadiran</h1>

        <div class="flex-layout">
            <div class="sidebar-left">
                <p><strong>Langkah 1:</strong> Pilih Lokasi Presensi</p>
                
                <div class="btn-lokasi" id="btn-office" onclick="pilihTipe('office')">
                    <span style="font-size: 40px;">🏢</span>
                    <strong>Absensi Office</strong>
                </div>

                <div class="btn-lokasi" id="btn-anywhere" onclick="pilihTipe('anywhere')">
                    <span style="font-size: 40px;">🌐</span>
                    <strong>Absensi Anywhere</strong>
                </div>
            </div>

            <div class="main-card">
                <form action="/pegawai/absen-masuk" method="POST" id="form-absen" style="width: 100%; text-align: center;">
                    @csrf
                    <input type="hidden" name="tipe_lokasi" id="tipe_lokasi">
                    <input type="hidden" name="lat_long" id="lat_long">
                    <input type="hidden" name="foto" id="input_foto">

                    <div class="preview-wrapper">
                        <div class="box-preview" id="container-kamera">
                            <span id="icon-cam" style="font-size: 60px;">📷</span>
                            <video id="video" style="display:none;" autoplay></video>
                        </div>
                        <div class="box-preview">
                            <span id="icon-map" style="font-size: 60px;">📍</span>
                            
                            <div id="status-gps" style="display:none;">
                                <div style="font-weight: bold; color: #27ae60; margin-bottom: 8px; font-size: 16px;">
                                    ✅ Lokasi Berhasil Dikunci!
                                </div>
                                <div style="background-color: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; border-radius: 10px; font-size: 13px; font-family: monospace; color: #334155;">
                                    <p><strong>Latitude:</strong> <span id="txt-lat">-</span></p>
                                    <p><strong>Longitude:</strong> <span id="txt-lng">-</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <canvas id="canvas" style="display:none;"></canvas>
                    <button type="submit" class="btn-konfirmasi">Konfirmasi Absensi</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // --- Fungsi Sidebar ---
        function bukaSidebar() {
            document.getElementById("menuSamping").style.width = "250px";
            document.getElementById("overlay").style.display = "block";
        }
        function tutupSidebar() {
            document.getElementById("menuSamping").style.width = "0";
            document.getElementById("overlay").style.display = "none";
        }

        // --- Logika Kamera & GPS ---
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');

        function pilihTipe(tipe) {
            document.getElementById('btn-office').classList.remove('active');
            document.getElementById('btn-anywhere').classList.remove('active');
            document.getElementById('btn-' + tipe).classList.add('active');
            
            document.getElementById('tipe_lokasi').value = tipe;

            mulaiKamera();
            mulaiGPS();
        }

        function mulaiKamera() {
            navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
                video.style.display = 'block';
                document.getElementById('icon-cam').style.display = 'none';
            })
            .catch(err => alert("Kamera tidak diizinkan atau tidak terdeteksi"));
        }

        function mulaiGPS() {
            if (navigator.geolocation) {
                // Teks loading selagi mencari koordinat
                document.getElementById('icon-map').style.display = 'none';
                document.getElementById('status-gps').style.display = 'block';
                document.getElementById('txt-lat').innerText = "Mencari...";
                document.getElementById('txt-lng').innerText = "Mencari...";

                navigator.geolocation.getCurrentPosition(pos => {
                    let latitude = pos.coords.latitude;
                    let longitude = pos.coords.longitude;

                    // 1. Simpan ke input hidden untuk dikirim ke database
                    document.getElementById('lat_long').value = latitude + "," + longitude;
                    
                    // 2. Munculkan teks koordinat asli di layar browser pegawai
                    document.getElementById('txt-lat').innerText = latitude.toFixed(7);
                    document.getElementById('txt-lng').innerText = longitude.toFixed(7);
                }, err => {
                    alert("Gagal mengunci GPS. Pastikan izin lokasi browser Anda aktif!");
                    document.getElementById('icon-map').style.display = 'block';
                    document.getElementById('status-gps').style.display = 'none';
                }, {
                    enableHighAccuracy: true // Memaksa akurasi GPS paling tinggi (Akurat)
                });
            } else {
                alert("Browser Anda tidak mendukung deteksi lokasi (Geolocation).");
            }
        }

        // --- SATPAM GALAK (Validasi Sebelum Submit) ---
        document.getElementById('form-absen').onsubmit = function(event) {
            let tipe = document.getElementById('tipe_lokasi').value;
            if (!tipe || tipe === "") {
                event.preventDefault();
                alert("⚠️ Anda belum memilih tipe absen (Office / Anywhere)!");
                return;
            }

            let lokasi = document.getElementById('lat_long').value;
            if (!lokasi || lokasi === "" || document.getElementById('txt-lat').innerText === "Mencari...") {
                event.preventDefault();
                alert("⏳ Tunggu sebentar, GPS sedang mengunci titik koordinat presisi Anda!");
                return;
            }

            if (video.videoWidth === 0) {
                event.preventDefault();
                alert("📷 Kamera belum siap. Pastikan wajah Anda terlihat di kamera!");
                return;
            }

            // AMBIL FOTO JEP RET!
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            document.getElementById('input_foto').value = canvas.toDataURL('image/jpeg');
        };
    </script>
</body>
</html>