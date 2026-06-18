<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fafafa; color: #333; }
        .header-top { display: flex; justify-content: space-between; align-items: center; background-color: #e0e0e0; padding: 15px 30px; border-bottom: 2px solid #ccc; }
        .container { padding: 40px; max-width: 900px; margin: 0 auto; }
        
        .card-form { background: #fff; border: 1px solid #666; border-radius: 10px; padding: 30px; }
        .form-title { font-size: 20px; font-weight: bold; margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; margin-bottom: 8px; color: #333; font-weight: bold;}
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; outline: none; }
        .form-control:focus { border-color: #388e3c; }

        .btn-group { display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px; }
        .btn-batal { background-color: #ff0000; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .btn-simpan { background-color: #1e5c3e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }

        /* Icon Mata Password */
        .password-container { position: relative; }
        .toggle-password { position: absolute; right: 15px; top: 12px; cursor: pointer; font-size: 18px; user-select: none; }
    </style>
</head>
<body>

    <div class="header-top">
        <h2>PT SINAR SANJAYA</h2>
        <div>👤 {{ Auth::user()->name }} ⌵</div>
    </div>

    <div class="container">
        <h2 style="margin-bottom: 20px;">Tambahkan Karyawan</h2>
        
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <div class="card-form">
            <div class="form-title">Tambah Karyawan baru</div>
            
            <form action="/admin/pegawai/simpan" method="POST">
                @csrf
                <div class="grid-form">
                    <div class="form-group">
                        <label>NIK (Wajib Isi)</label>
                        <input type="text" name="nik" class="form-control" placeholder="Contoh: 19240001" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap (Wajib Isi)</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan (Ketik Bebas)</label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Contoh: SPV Marketing / OB" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih Role:</label>
                        <select name="role" class="form-control" required>
                             <option value="pegawai">Pegawai</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Akun</label>
                        <select name="status_akun" class="form-control">
                            <option value="Aktif">Aktif</option>
                            <option value="Resign">Resign</option>
                            <option value="Cuti">Cuti</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email Karyawan</label>
                        <input type="email" name="email_karyawan" class="form-control" placeholder="email@contoh.com">
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                    </div>
                    
                    <div class="form-group password-container">
                        <label>Password</label>
                        <input type="password" id="pass1" name="password" class="form-control" required>
                        <span class="toggle-password" onclick="togglePass('pass1', this)">👁️</span>
                    </div>
                    <div class="form-group password-container">
                        <label>Verifikasi Password</label>
                        <input type="password" id="pass2" name="konfirmasi_password" class="form-control" required>
                        <span class="toggle-password" onclick="togglePass('pass2', this)">👁️</span>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="/admin/pegawai" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">⊕ Tambahkan Karyawan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePass(inputId, icon) {
            let input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.innerText = "🙈";
            } else {
                input.type = "password";
                icon.innerText = "👁️";
            }
        }
    </script>
</body>
</html>