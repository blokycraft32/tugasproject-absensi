<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PT Sinarmas Sanjaya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f0f8ff;
            margin: 0;
        }
        .dashboard-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .btn-logout {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #b22222;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="dashboard-box">
        <h1>Selamat Datang di Dashboard!</h1>
        <p>Anda berhasil login dan melewati sistem verifikasi keamanan Laravel.</p>
        
        <a href="/logout" class="btn-logout">Logout</a>
    </div>
</body>
</html>