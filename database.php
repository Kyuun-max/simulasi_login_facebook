<?php
$servername = "localhost";
$username   = "root";
$password   = "";  // default XAMPP
$dbname     = "facebook_clone"; // ini yang benar

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
