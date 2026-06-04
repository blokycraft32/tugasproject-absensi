<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - PT Sinar Sanjaya</title>
    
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

        /* LAYOUT UTAMA PROFIL */
        .container {
            padding: 40px; max-width: 900px; margin: 0 auto;
        }
        .page-title {
            font-size: 28px; font-weight: bold; margin-bottom: 20px;
        }

        /* KOTAK BESAR (OUTLINE) */
        .profil-wrapper {
            border: 1px solid #666; background-color: #fff; padding: 30px; border-radius: 5px;
        }

        /* KOTAK FORM (DALAM) */
        .form-box {
            border: 1px solid #666; border-radius: 8px; overflow: hidden; margin-bottom: 30px;
        }
        .form-box:last-child { margin-bottom: 0; }
        
        .form-box-header {
            padding: 12px 20px; border-bottom: 1px solid #666; font-size: 16px; color: #333;
        }

        /* ALERT BOXES */
        .alert-orange {
            background-color: #f89c1e; color: #000; padding: 15px 20px; font-size: 14px; border-bottom: 1px solid #666;
        }
        .alert-red {
            background-color: #d32f2f; color: #fff; padding: 15px 20px; font-size: 14px; border-bottom: 1px solid #666;
        }

        /* ISI FORM */
        .form-body {
            padding: 20px;
        }
        .form-group {
            margin-bottom: 20px; position: relative;
        }
        .form-group label {
            display: block; margin-bottom: 8px; font-size: 14px; color: #333;
        }
        .form-control {
            width: 100%; padding: 10px 15px; border: 1px solid #666; border-radius: 5px; font-size: 15px; outline: none;
        }
        .form-control:focus { border-color: #388e3c; }

        /* ICON MATA UNTUK PASSWORD */
        .toggle-password {
            position: absolute; right: 15px; top: 38px; cursor: pointer; color: #666; font-size: 18px;
        }

        /* TOMBOL UPDATE & BATAL */
        .btn-group {
            display: flex; gap: 10px; margin-top: 10px;
        }
        .btn-update {
            background-color: #2d8a5e; color: white; padding: 8px 25px; border: 1px solid #1e5c3e; border-radius: 5px; cursor: pointer; font-size: 14px; transition: 0.2s;
        }
        .btn-update:hover { background-color: #236d4a; }
        
        .btn-batal {
            background-color: #ff0000; color: white; padding: 8px 25px; border: 1px solid #cc0000; border-radius: 5px; cursor: pointer; font-size: 14px; transition: 0.2s;
        }
        .btn-batal:hover { background-color: #cc0000; }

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
        <a href="/pegawai/profil">⚙️ Profil</a>
        <hr style="margin: 20px 0;">
        <a href="/logout" style="color: red;">🚪 Logout</a>
    </div>

    <div class="container">
        
        <h1 class="page-title">Profil User</h1>

        <div class="profil-wrapper">
            
            <div class="form-box">
                <div class="form-box-header">Form Update Password</div>
                <div class="alert-orange">
                    <b>Perhatian! :</b> Password baru harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta karakter khusus (misalnya @, $, %, ! *).
                </div>
                
                <div class="form-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" name="password_lama" id="pass_lama" class="form-control" required>
                            <span class="toggle-password" onclick="togglePassword('pass_lama')">👁️</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="password_baru" id="pass_baru" class="form-control" required>
                            <span class="toggle-password" onclick="togglePassword('pass_baru')">👁️</span>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="konfirmasi_password" id="pass_konfirm" class="form-control" required>
                            <span class="toggle-password" onclick="togglePassword('pass_konfirm')">👁️</span>
                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn-update">Update</button>
                            <button type="reset" class="btn-batal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="form-box">
                <div class="form-box-header">Form edit Profil</div>
                <div class="alert-red">
                    Pastikan email anda valid dan dapat dihubungi.
                </div>
                
                <div class="form-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn-update">Update</button>
                            <button type="reset" class="btn-batal">Batal</button>
                        </div>
                    </form>
                </div>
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

        // --- LOGIKA SHOW/HIDE PASSWORD ---
        function togglePassword(inputId) {
            var input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                // Mengubah icon menjadi dicoret (bisa diganti sesuai selera)
                event.target.innerText = "🫣"; 
            } else {
                input.type = "password";
                event.target.innerText = "👁️";
            }
        }
    </script>
</body>
</html>