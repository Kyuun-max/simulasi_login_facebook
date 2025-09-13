<?php
session_start();
require 'database.php';   // koneksi $conn

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO logins (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->close();

    // Set session (opsional)
    $_SESSION['user_id']    = uniqid();
    $_SESSION['email']      = $email;
    $_SESSION['login_time'] = time();

    // Arahkan ke home.php (selalu gagal login tampilan)
    header("Location: home.php");
    exit();
} else {
    echo "<h2>⚠️ Akses langsung ke halaman login.php tidak diizinkan.</h2>";
}

$conn->close();
?>
