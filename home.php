<?php
session_start();

// Ambil email jika ada
$email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : "Tidak diketahui";

// Hapus session
session_unset();
session_destroy();

echo "
<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Login Gagal</title>
    <meta http-equiv='refresh' content='3;url=index.html'>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            width: 360px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1877f2;
            margin-bottom: 10px;
        }
        h2 {
            color: #1c1e21;
            font-size: 20px;
            margin-bottom: 10px;
        }
        p {
            color: #606770;
            font-size: 14px;
            margin: 5px 0 15px 0;
        }
        .btn-back {
            background-color: #1877f2;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back:hover {
            background-color: #165cdb;
        }
        .small {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class='container'>
        <div class='logo'>facebook</div>
        <h2>Login Gagal</h2>
        <p>Akses ditolak untuk email: <b>{$email}</b></p>
        <a href='index.html' class='btn-back'>Kembali ke Login</a>
        <p class='small'>Mengalihkan otomatis dalam 3 detik...</p>
    </div>
</body>
</html>
";
exit();
?>
