<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; color: #333; }

        /* HEADER & SIDEBAR */
        .header-top { display: flex; justify-content: space-between; align-items: center; background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc; }
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 1000; top: 0; left: 0; background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.2); overflow-x: hidden; transition: 0.4s; padding-top: 60px; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 18px; color: #333; font-weight: bold; display: block; transition: 0.2s; }
        .sidebar a:hover { background-color: #e2e8f0; }
        .sidebar .close-btn { position: absolute; top: 10px; right: 20px; font-size: 30px; color: #333; cursor: pointer; text-decoration: none;}
        #overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 999; }

        /* LAYOUT UTAMA */
        .container { padding: 40px; max-width: 900px; margin: 0 auto; }
        h1 { font-size: 24px; margin-bottom: 30px; }

        /* KARTU FORM */
        .card-form { background: #fff; border: 1px solid #666; border-radius: 8px; margin-bottom: 30px; overflow: hidden; }
        .card-header { padding: 15px 20px; border-bottom: 1px solid #666; font-weight: bold; font-size: 14px; background-color: #fff;}
        .card-body { padding: 20px; }

        /* BANNER PERINGATAN */
        .alert-orange { background-color: #f39c12; color: #111; padding: 15px; border-radius: 5px; border: 1px solid #e67e22; margin-bottom: 20px; font-size: 13px; line-height: 1.5; font-weight: 500;}
        .alert-red { background-color: #c0392b; color: #fff; padding: 15px; border-radius: 5px; border: 1px solid #a93226; margin-bottom: 20px; font-size: 13px; font-weight: 500;}

        /* FORM INPUT */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; margin-bottom: 5px; color: #333; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #666; border-radius: 5px; font-size: 14px; outline: none; }
        .form-control:focus { border-color: #1e5c3e; }

        /* INPUT PASSWORD + MATA */
        .password-container { position: relative; }
        .toggle-password { position: absolute; right: 10px; top: 8px; cursor: pointer; font-size: 16px; user-select: none; color: #666;}

        /* TOMBOL */
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn-update { background-color: #1e7145; color: white; border: none; padding: 8px 25px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 13px; }
        .btn-batal { background-color: #e74c3c; color: white; border: none; padding: 8px 25px; border-radius: 4px; cursor: pointer; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-block;}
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
        <h1>Profil User</h1>

        @if (session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; border: 1px solid #c3e6cb;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; border: 1px solid #f5c6cb;">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <div class="card-form">
            <div class="card-header">Form Update Password</div>
            <div class="card-body">
                <div class="alert-orange">
                    <strong>Perhatian! :</strong> Password baru harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta karakter khusus (misalnya @, $, %, ! *).
                </div>

                <form action="/admin/profil/password" method="POST">
                    @csrf
                    <div class="form-group password-container">
                        <label>Password Lama</label>
                        <input type="password" id="passLama" name="password_lama" class="form-control" required>
                        <span class="toggle-password" onclick="togglePass('passLama', this)">👁️</span>
                    </div>
                    
                    <div class="form-group password-container">
                        <label>Password Baru</label>
                        <input type="password" id="passBaru" name="password_baru" class="form-control" required>
                        <span class="toggle-password" onclick="togglePass('passBaru', this)">👁️</span>
                    </div>

                    <div class="form-group password-container">
                        <label>Konfirmasi Password</label>
                        <input type="password" id="passKonfirm" name="konfirmasi_password" class="form-control" required>
                        <span class="toggle-password" onclick="togglePass('passKonfirm', this)">👁️</span>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-update">Update</button>
                        <button type="reset" class="btn-batal">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-form">
            <div class="card-header">Form edit Profil</div>
            <div class="card-body">
                <div class="alert-red">
                    Pastikan email anda valid dan dapat dihubungi.
                </div>

                <form action="/admin/profil/update" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-update">Update</button>
                        <a href="/admin/dashboard" class="btn-batal">Batal</a>
                    </div>
                </form>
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
        
        // FUNGSI UNTUK MATA PASSWORD
        function togglePass(inputId, icon) {
            let input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.innerText = "🙈"; // Ikon mata tertutup
            } else {
                input.type = "password";
                icon.innerText = "👁️"; // Ikon mata terbuka
            }
        }
    </script>
</body>
</html>