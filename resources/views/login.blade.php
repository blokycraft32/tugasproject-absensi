<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT SINAR SANJAYA</title>
    <style>
        /* Reset & Base */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            background-color: #fff;
            color: #000;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden; /* Mencegah layar bisa digeser ke samping */
        }

        /* Ornamen Abstrak (Blob) */
        .blob-yellow {
            position: absolute;
            top: -60px;
            left: -60px;
            width: 300px;
            height: 300px;
            background-color: #FDE047; /* Kuning seperti gambar */
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            border: 2px solid #333;
            z-index: -1;
        }
        .blob-blue {
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 250px;
            height: 250px;
            background-color: #7DD3FC; /* Biru muda seperti gambar */
            border-radius: 60% 40% 30% 70% / 50% 60% 40% 50%;
            border: 2px solid #333;
            z-index: -1;
        }

        /* Teks Header */
        .header-text {
            text-align: center;
            margin-bottom: 25px;
            z-index: 1;
        }
        .header-text p { font-size: 18px; font-weight: 800; margin-bottom: 3px; }
        .header-text h2 { font-size: 20px; font-weight: 900; letter-spacing: 0.5px; }

        /* Kotak Form (Card) */
        .login-card {
            width: 85%;
            max-width: 400px; /* Supaya di PC tidak terlalu melar */
            background: transparent;
            border: 1px solid #333;
            border-radius: 15px;
            padding: 30px 20px;
            z-index: 1;
        }

        /* Elemen Input */
        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
            color: #000;
        }
        input[type="text"], input[type="password"], input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #333;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: transparent;
        }
        input:focus { border-color: #2d8a5e; border-width: 2px; }

        /* Lupa Password */
        .forgot-password {
            display: block;
            text-align: right;
            font-size: 12px;
            color: #333;
            text-decoration: none;
            margin-top: 5px;
            margin-bottom: 25px;
        }
        .forgot-password:hover { text-decoration: underline; }

        /* Tombol Masuk */
        .btn-login {
            width: 100%;
            padding: 12px;
            /* Gradient Hijau sesuai desain */
            background: linear-gradient(to right, #86efac, #bef264);
            color: #000;
            border: 1px solid #333;
            border-radius: 20px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-login:active { transform: translateY(2px); }

        /* Peringatan Error */
        .error-text {
            color: #e11d48;
            font-size: 12px;
            margin-top: 10px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="blob-yellow"></div>
    <div class="blob-blue"></div>

    <div class="header-text">
        <p>Selamat Datang</p>
        <p>Karyawan</p>
        <h2>PT SINAR SANJAYA</h2>
    </div>

    <div class="login-card">
        <form action="/login" method="POST">
            @csrf
            
            <div class="form-group">
                <label>NIK/NIP</label>
                <input type="text" name="email" value="{{ old('email') }}" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Verifikasi ({{ $soal_captcha }})</label>
                <input type="number" name="captcha" required>
            </div>

            <a href="#" class="forgot-password" onclick="alert('Silakan hubungi HRD atau Admin PT Sinar Sanjaya untuk mereset password Anda.')">Lupa Password?</a>

            <button type="submit" class="btn-login">Masuk</button>

            @if($errors->any())
                <div class="error-text">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif
        </form>
    </div>

</body>
</html>