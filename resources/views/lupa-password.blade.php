<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - PT Sinar Sanjaya</title>
    
    <style>
        /* RESET & FONT */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* LAYOUT HALAMAN */
        body { 
            background-color: #fafafa; 
            color: #111;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            position: relative;
            overflow: hidden; /* Menyembunyikan hiasan yang keluar batas layar */
        }

        /* HIASAN BACKGROUND (Mirip desain Figma) */
        .hiasan-kuning {
            position: absolute;
            top: -20px;
            left: -20px;
            width: 200px;
            height: 200px;
            background-color: #fcdb5a;
            border: 2px solid #333;
            /* Membuat bentuk abstrak (blob) */
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            z-index: -1;
            transform: rotate(-15deg);
        }
        .hiasan-biru {
            position: absolute;
            bottom: -50px;
            left: -40px;
            width: 180px;
            height: 180px;
            background-color: #6edbf7;
            border: 2px solid #333;
            border-radius: 50%;
            z-index: -1;
        }

        /* KOTAK UTAMA FORM */
        .card-reset {
            background-color: #fff;
            border: 1px solid #888;
            border-radius: 12px;
            padding: 40px 50px;
            width: 100%;
            max-width: 550px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            z-index: 10;
        }

        .card-reset h1 { font-size: 28px; margin-bottom: 25px; letter-spacing: 1px; }
        .card-reset h2 { font-size: 20px; margin-bottom: 15px; }
        .card-reset p.deskripsi { font-size: 14px; margin-bottom: 25px; line-height: 1.5; color: #333; }

        /* KOTAK PERINGATAN ABU-ABU */
        .alert-box {
            background-color: #b5b5b5;
            border: 1px solid #333;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 15px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* INPUT EMAIL */
        .form-group { text-align: left; margin-bottom: 25px; }
        .form-group label { display: block; font-size: 14px; margin-bottom: 8px; text-transform: uppercase; }
        .form-control {
            width: 100%; padding: 12px 15px; border: 1px solid #666; border-radius: 5px; font-size: 15px; outline: none; background-color: #fff;
        }
        .form-control:focus { border-color: #388e3c; }

        /* TOMBOL KIRIM LINK */
        .btn-submit {
            /* Gradasi hijau mirip desain */
            background: linear-gradient(to right, #9af2b4, #94cf85); 
            border: 1px solid #888;
            padding: 14px; 
            width: 100%; 
            border-radius: 5px; 
            font-size: 16px; 
            cursor: pointer; 
            transition: 0.3s;
            color: #111;
        }
        .btn-submit:hover { opacity: 0.85; }

        /* LINK KEMBALI */
        .link-kembali {
            display: inline-block; margin-top: 25px; font-size: 12px; color: #333; text-decoration: none;
        }
        .link-kembali:hover { text-decoration: underline; }

    </style>
</head>
<body>

    <div class="hiasan-kuning"></div>
    <div class="hiasan-biru"></div>

    <div class="card-reset">
        <h1>PT SINAR SANJAYA</h1>
        <h2>Lupa Password?</h2>
        <p class="deskripsi">
            Masukkan email terdaftar Anda. Kami akan mengirimkan link untuk reset password.
        </p>

        <div class="alert-box">
            <span>⚠️</span> 
            <span>Cek Folder <b>Spam</b> Atau <b>Inbox</b> setelah mengirim</span>
        </div>

        <form action="/lupa-password" method="POST" onsubmit="document.getElementById('btnSubmit').disabled = true; document.getElementById('btnSubmit').innerText = 'Mengirim...';">
            @csrf
            <div class="form-group">
                <label>EMAIL KARYAWAN</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email asli yang terdaftar" required>
            </div>
            <button type="submit" id="btnSubmit" class="btn-kirim">Kirim Link Reset Password</button>
        </form>

        <a href="/" class="link-kembali">← Kembali ke halaman Login</a>
    </div>

</body>
</html>