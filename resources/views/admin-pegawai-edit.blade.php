<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan - Admin</title>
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
        .btn-group { display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px; }
        .btn-batal { background-color: #ff0000; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .btn-simpan { background-color: #f39c12; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        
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
        <h2 style="margin-bottom: 20px;">Edit Data Karyawan</h2>

        <div class="card-form">
            <div class="form-title">Update Data: {{ $pegawai->name }}</div>
            
            <form action="/admin/pegawai/{{ $pegawai->id }}/update" method="POST">
                @csrf
                <div class="grid-form">
                    <div class="form-group">
                        <label>NIK (Tidak bisa diubah)</label>
                        <input type="text" class="form-control" value="{{ $pegawai->email }}" disabled style="background: #eee;">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $pegawai->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan (Ketik Bebas)</label>
                        <input type="text" name="jabatan" class="form-control" value="{{ $pegawai->jabatan }}" required>
                    </div>
                    <div class="form-group">
                        <label>Status Akun</label>
                        <select name="status_akun" class="form-control">
                            <option value="Aktif" {{ $pegawai->status_akun == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Resign" {{ $pegawai->status_akun == 'Resign' ? 'selected' : '' }}>Resign</option>
                            <option value="Cuti" {{ $pegawai->status_akun == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email Karyawan</label>
                        <input type="email" name="email_karyawan" class="form-control" value="{{ $pegawai->email_karyawan }}">
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $pegawai->no_hp }}">
                    </div>
                    <div class="form-group password-container" style="grid-column: span 2;">
                        <label>Ganti Password Baru (Kosongkan jika tidak ingin ganti)</label>
                        <input type="password" id="passEdit" name="password" class="form-control" placeholder="Ketik password baru...">
                        <span class="toggle-password" onclick="togglePass('passEdit', this)">👁️</span>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="/admin/pegawai" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">💾 Update Data Karyawan</button>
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