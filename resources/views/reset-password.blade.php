<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - PT Sinar Sanjaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #fafafa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background-color: #fff; width: 450px; padding: 40px; border-radius: 10px; border: 1px solid #666; text-align: center; }
        h1 { font-size: 22px; margin-bottom: 20px; }
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #666; border-radius: 5px; outline: none; }
        .btn-submit { background-color: #1e5c3e; color: white; width: 100%; padding: 12px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; margin-top: 10px;}
    </style>
</head>
<body>
    <div class="card">
        <h1>Buat Password Baru</h1>
        
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <form action="/reset-password" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ketik ulang password baru" required>
            </div>
            
            <button type="submit" class="btn-submit">Simpan & Login</button>
        </form>
    </div>
</body>
</html>