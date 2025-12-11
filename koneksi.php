<?php
$host = "localhost";      // Server
$user = "root";           // User default XAMPP/Laragon
$pass = "";               // Password (kosong jika tidak diubah)
$db   = "db_sovereign";  // Ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil!"; // aktifkan untuk test
}
?>
