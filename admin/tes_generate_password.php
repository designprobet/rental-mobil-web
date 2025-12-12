<?php
/**
 * Script untuk generate password hash
 * Gunakan sekali untuk update password, lalu hapus file ini
 */

require_once __DIR__ . '/../config/database.php';


// Password yang ingin di-set
$password_baru = 'admin123';

// Generate hash
$password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> $password_baru</p>";
echo "<p><strong>Hash:</strong> $password_hash</p>";

// Update ke database langsung
$username = 'admin';
$query = "UPDATE karyawan SET password = ? WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ss", $password_hash, $username);

if (mysqli_stmt_execute($stmt)) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; color: #155724;'>";
    echo "✅ <strong>SUCCESS!</strong> Password untuk user '$username' berhasil diupdate ke '<strong>$password_baru</strong>'";
    echo "</div>";
    
    echo "<hr>";
    echo "<h3>Test Login:</h3>";
    echo "<ul>";
    echo "<li>Username: <code>admin</code></li>";
    echo "<li>Password: <code>$password_baru</code></li>";
    echo "</ul>";
    echo "<a href='login.php' style='display: inline-block; background: #360303; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Login Sekarang</a>";
    echo "<hr>";
    echo "<p style='color: red;'><strong>⚠️ PENTING:</strong> Hapus file ini setelah selesai untuk keamanan!</p>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; color: #721c24;'>";
    echo "❌ <strong>ERROR!</strong> Gagal update password: " . mysqli_error($conn);
    echo "</div>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Tampilkan semua admin yang ada untuk verifikasi
echo "<hr>";
echo "<h3>Daftar Admin di Database:</h3>";
$conn2 = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = mysqli_query($conn2, "SELECT id, nama, username, role, status FROM karyawan WHERE role = 'admin'");
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin-top: 10px;'>";
echo "<tr style='background: #360303; color: white;'><th>ID</th><th>Nama</th><th>Username</th><th>Role</th><th>Status</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['nama']}</td>";
    echo "<td>{$row['username']}</td>";
    echo "<td>{$row['role']}</td>";
    echo "<td>{$row['status']}</td>";
    echo "</tr>";
}
echo "</table>";
mysqli_close($conn2);
?>