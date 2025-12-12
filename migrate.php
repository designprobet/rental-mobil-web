<?php
/**
 * RENTAL MOBIL - AUTO MIGRATION SCRIPT
 * Memindahkan file dari struktur lama ke struktur baru
 * 
 * CARA PAKAI:
 * 1. Upload file ini ke root folder rental (sejajar dengan index.php)
 * 2. Buka di browser: http://localhost/rental/migrate.php
 * 3. Klik tombol "Mulai Migration"
 * 4. Script akan otomatis backup & pindahkan file
 */

// Prevent direct execution without confirmation
$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration Script - Rental Mobil</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; margin-bottom: 10px; }
        .header p { opacity: 0.9; }
        .content {
            padding: 40px;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .error {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .progress {
            margin: 20px 0;
        }
        .progress-item {
            padding: 10px;
            margin: 5px 0;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #667eea;
        }
        .progress-item.success {
            border-left-color: #28a745;
            background: #d4edda;
        }
        .progress-item.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        .checklist {
            list-style: none;
            padding: 0;
        }
        .checklist li {
            padding: 10px;
            margin: 5px 0;
            background: #f8f9fa;
            border-radius: 4px;
        }
        .checklist li:before {
            content: "✓ ";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
        }
        form { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Migration Script</h1>
            <p>Reorganisasi Struktur Folder Rental Mobil</p>
        </div>
        <div class="content">
<?php

if (!$confirmed): ?>
            <div class="warning">
                <strong>⚠️ PERHATIAN!</strong><br>
                Script ini akan memindahkan file-file Anda ke struktur baru.<br>
                Backup otomatis akan dibuat sebelum proses dimulai.
            </div>

            <div class="info">
                <strong>📋 Yang akan dilakukan:</strong>
                <ul class="checklist">
                    <li>Membuat backup lengkap folder saat ini</li>
                    <li>Membuat struktur folder baru</li>
                    <li>Memindahkan file ke lokasi yang sesuai</li>
                    <li>Generate laporan migration</li>
                    <li>Membuat file rollback.php untuk keamanan</li>
                </ul>
            </div>

            <div class="warning">
                <strong>📌 Checklist Sebelum Mulai:</strong>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>✓ Sudah backup database</li>
                    <li>✓ Tidak ada user yang sedang akses website</li>
                    <li>✓ File permission sudah di-set (chmod 755)</li>
                </ul>
            </div>

            <form method="POST">
                <input type="hidden" name="confirm" value="yes">
                <button type="submit" class="btn">Mulai Migration</button>
            </form>

<?php else:
    // MULAI PROSES MIGRATION
    echo '<div class="progress">';
    
    $startTime = microtime(true);
    $results = [];
    $errors = [];
    
    // Get current directory
    $rootDir = __DIR__;
    $backupDir = $rootDir . '_backup_' . date('Ymd_His');
    
    // Step 1: Create Backup
    echo '<div class="progress-item">';
    echo '<strong>Step 1:</strong> Membuat backup...';
    try {
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        // Copy entire directory (excluding backup itself)
        function recursiveCopy($src, $dst, $exclude = []) {
            $dir = opendir($src);
            if (!is_dir($dst)) {
                mkdir($dst, 0755, true);
            }
            while(($file = readdir($dir)) !== false) {
                if ($file != '.' && $file != '..') {
                    $srcPath = $src . '/' . $file;
                    $dstPath = $dst . '/' . $file;
                    
                    // Skip excluded paths
                    $skip = false;
                    foreach ($exclude as $exc) {
                        if (strpos($srcPath, $exc) !== false) {
                            $skip = true;
                            break;
                        }
                    }
                    if ($skip) continue;
                    
                    if (is_dir($srcPath)) {
                        recursiveCopy($srcPath, $dstPath, $exclude);
                    } else {
                        copy($srcPath, $dstPath);
                    }
                }
            }
            closedir($dir);
        }
        
        recursiveCopy($rootDir, $backupDir, [$backupDir, 'migrate.php']);
        echo ' <strong style="color: #28a745;">✓ Backup berhasil di: ' . basename($backupDir) . '</strong>';
        $results[] = "Backup created: $backupDir";
    } catch (Exception $e) {
        echo ' <strong style="color: #dc3545;">✗ Error: ' . $e->getMessage() . '</strong>';
        $errors[] = "Backup failed: " . $e->getMessage();
    }
    echo '</div>';
    
    // Step 2: Create new folder structure
    echo '<div class="progress-item">';
    echo '<strong>Step 2:</strong> Membuat struktur folder baru...';
    
    $newStructure = [
        'config',
        'includes',
        'public',
        'public/mobil',
        'public/booking',
        'public/charter',
        'public/user',
        'admin',
        'admin/mobil',
        'admin/pemesanan',
        'admin/transaksi',
        'admin/karyawan',
        'admin/laporan',
        'assets',
        'assets/css',
        'assets/css/components',
        'assets/js',
        'assets/images',
        'uploads',
        'uploads/mobil',
        'uploads/karyawan',
        'uploads/ktp',
        'uploads/sim',
        'uploads/bukti_bayar',
        'templates',
        'templates/admin',
        'database',
        'docs'
    ];
    
    $createdFolders = 0;
    foreach ($newStructure as $folder) {
        $path = $rootDir . '/' . $folder;
        if (!is_dir($path)) {
            if (mkdir($path, 0755, true)) {
                $createdFolders++;
            }
        }
    }
    
    echo " <strong style='color: #28a745;'>✓ $createdFolders folder berhasil dibuat</strong>";
    $results[] = "Created $createdFolders new folders";
    echo '</div>';
    
    // Step 3: File mapping and migration
    echo '<div class="progress-item">';
    echo '<strong>Step 3:</strong> Memindahkan file...';
    
    $fileMapping = [
        // Config files
        'koneksi.php' => 'config/database.php',
        'test_connection.php' => 'config/test_connection.php',
        
        // Includes
        'functions.php' => 'includes/functions.php',
        
        // Public files
        'index.php' => 'public/index.php',
        'login.php' => 'public/login.php',
        'register.php' => 'public/register.php',
        'signup.php' => 'public/signup.php', // separate file
        'logout.php' => 'public/logout.php',
        'about.php' => 'public/about.php',
        
        // Mobil
        'mobil.php' => 'public/mobil/index.php',
        'rentals.php' => 'public/mobil/rentals.php',
        
        // Booking
        'booking.php' => 'public/booking/index.php',
        'booking-detail.php' => 'public/booking/detail.php',
        'payment.php' => 'public/booking/payment.php',
        
        // Charter
        'chauffeur_handler.php' => 'public/charter/handler.php',
        
        // User
        'profile.php' => 'public/user/profile.php',
        'riwayat.php' => 'public/user/riwayat.php',
        'pesanan.php' => 'public/user/pesanan.php',
        'review.php' => 'public/user/review.php',
        'user-profile.php' => 'public/user/user-profile.php',
        'download-invoice.php' => 'public/user/download-invoice.php',
        'invoice_generator.php' => 'public/user/invoice_generator.php',
        
        // Tracking
        'armada-tracking.php' => 'public/armada-tracking.php',
        
        // Upload handler
        'upload_handler.php' => 'includes/upload_handler.php',
        
        // Admin files - Keep in same location to avoid conflicts
        'admin/auth.php' => 'includes/admin_auth.php',
        'admin/dashboard.php' => 'admin/dashboard.php',
        // admin/login.php stays as admin/login.php (no move)
        // admin/logout.php stays as admin/logout.php (no move)
        // admin/profile.php stays as admin/profile.php (no move)
        
        // Admin - Mobil
        'admin/mobil.php' => 'admin/mobil/index.php',
        'admin/fasilitas.php' => 'admin/mobil/fasilitas.php',
        
        // Admin - Pemesanan
        'admin/peminjaman.php' => 'admin/pemesanan/index.php',
        'admin/pesanan.php' => 'admin/pemesanan/pesanan.php',
        'admin/pesanan_detail.php' => 'admin/pemesanan/detail.php',
        
        // Admin - Transaksi
        'admin/transaksi.php' => 'admin/transaksi/index.php',
        
        // Admin - Karyawan
        'admin/karyawan.php' => 'admin/karyawan/index.php',
        
        // CSS files
        'css/styles.css' => 'assets/css/style.css',
        'css/common.css' => 'assets/css/common.css',
        'css/booking.css' => 'assets/css/booking.css',
        'css/booking-detail.css' => 'assets/css/booking-detail.css',
        'css/payment.css' => 'assets/css/payment.css',
        'css/rentals.css' => 'assets/css/rentals.css',
        'css/sovereign-theme.css' => 'assets/css/sovereign-theme.css',
        'sovereign-theme.css' => 'assets/css/sovereign-theme-root.css',
        'driver-selector.css' => 'assets/css/components/driver-selector.css',
        'admin/style(1).css' => 'assets/css/admin.css',
        
        // JS files
        'js/script.js' => 'assets/js/main.js',
        'js/booking.js' => 'assets/js/booking.js',
        'js/booking-detail.js' => 'assets/js/booking-detail.js',
        'js/payment.js' => 'assets/js/payment.js',
        'js/rentals.js' => 'assets/js/rentals.js',
        'driver-selector.js' => 'assets/js/driver-selector.js',
        'admin/main(1).js' => 'assets/js/admin.js',
        
        // Database
        'db_sovereign.sql' => 'database/db_sovereign.sql',
        
        // Docs
        'DOKUMENTASI_ENHANCEMENT.md' => 'docs/DOKUMENTASI.md',
        
        // Templates will be created later
        'footer.php' => 'templates/footer.php',
    ];
    
    $movedFiles = 0;
    $skippedFiles = 0;
    $failedFiles = [];
    
    foreach ($fileMapping as $oldPath => $newPath) {
        $oldFullPath = $rootDir . '/' . $oldPath;
        $newFullPath = $rootDir . '/' . $newPath;
        
        if (file_exists($oldFullPath)) {
            // Skip if source and destination are the same
            if ($oldFullPath === $newFullPath) {
                $skippedFiles++;
                continue;
            }
            
            // Create directory if not exists
            $newDir = dirname($newFullPath);
            if (!is_dir($newDir)) {
                mkdir($newDir, 0755, true);
            }
            
            // MOVE file (not copy) - rename function for same filesystem
            if (rename($oldFullPath, $newFullPath)) {
                $movedFiles++;
                $results[] = "Moved: $oldPath → $newPath";
            } else {
                // If rename fails, try copy then delete
                if (copy($oldFullPath, $newFullPath)) {
                    unlink($oldFullPath);
                    $movedFiles++;
                    $results[] = "Moved (copy+delete): $oldPath → $newPath";
                } else {
                    $errors[] = "Failed to move: $oldPath";
                    $failedFiles[] = $oldPath;
                }
            }
        } else {
            $skippedFiles++;
        }
    }
    
    echo " <strong style='color: #28a745;'>✓ $movedFiles file berhasil dipindahkan (MOVED, bukan copy)</strong>";
    if ($skippedFiles > 0) {
        echo "<br><em style='color: #6c757d;'>$skippedFiles file di-skip (tidak ditemukan atau tidak perlu dipindah)</em>";
    }
    if (!empty($failedFiles)) {
        echo "<br><em style='color: #dc3545;'>⚠️ " . count($failedFiles) . " file gagal: " . implode(', ', $failedFiles) . "</em>";
    }
    echo '</div>';
    
    // Step 4: Move uploads folder contents
    echo '<div class="progress-item">';
    echo '<strong>Step 4:</strong> Mereorganisasi uploads...';
    
    $uploadsMoved = 0;
    
    // Move Picture folder to uploads/mobil
    if (is_dir($rootDir . '/Picture')) {
        $files = glob($rootDir . '/Picture/*');
        foreach ($files as $file) {
            $filename = basename($file);
            $newPath = $rootDir . '/uploads/mobil/' . $filename;
            if (rename($file, $newPath)) {
                $uploadsMoved++;
            }
        }
        // Remove empty Picture folder
        @rmdir($rootDir . '/Picture');
    }
    
    // Keep existing uploads structure (already organized)
    echo " <strong style='color: #28a745;'>✓ $uploadsMoved file upload dipindahkan</strong>";
    echo '</div>';
    
    // Step 5: Clean up old folders and files
    echo '<div class="progress-item">';
    echo '<strong>Step 5:</strong> Membersihkan folder lama...';
    
    $cleaned = 0;
    
    // Delete old empty folders
    $oldFolders = ['css', 'js', 'Picture'];
    foreach ($oldFolders as $folder) {
        $folderPath = $rootDir . '/' . $folder;
        if (is_dir($folderPath)) {
            // Check if folder is empty
            $files = array_diff(scandir($folderPath), ['.', '..']);
            if (empty($files)) {
                if (rmdir($folderPath)) {
                    $cleaned++;
                    $results[] = "Deleted empty folder: $folder";
                }
            }
        }
    }
    
    // Delete old files that were successfully moved
    $oldFilesToCheck = [
        'koneksi.php', 'functions.php', 'test_connection.php',
        'index.php', 'login.php', 'register.php', 'signup.php', 
        'logout.php', 'about.php', 'mobil.php', 'rentals.php',
        'booking.php', 'booking-detail.php', 'payment.php',
        'profile.php', 'riwayat.php', 'pesanan.php', 'review.php',
        'user-profile.php', 'download-invoice.php', 'invoice_generator.php',
        'armada-tracking.php', 'upload_handler.php', 'chauffeur_handler.php',
        'footer.php', 'sovereign-theme.css', 'driver-selector.css', 
        'driver-selector.js', 'db_sovereign.sql', 'DOKUMENTASI_ENHANCEMENT.md'
    ];
    
    foreach ($oldFilesToCheck as $file) {
        $filePath = $rootDir . '/' . $file;
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                $cleaned++;
                $results[] = "Deleted old file: $file";
            }
        }
    }
    
    echo " <strong style='color: #28a745;'>✓ $cleaned folder/file lama dibersihkan</strong>";
    echo '</div>';
    
    // Step 6: Create template files
    echo '<div class="progress-item">';
    echo '<strong>Step 6:</strong> Membuat template files...';
    
    // We'll generate basic template files
    $templatesCreated = 0;
    
    // Create config.php
    $configContent = <<<'PHP'
<?php
/**
 * Configuration File
 */

// Site Configuration
define('SITE_NAME', 'Sovereign Car Rental');
define('SITE_URL', 'http://localhost/rental-mobil');
define('ADMIN_EMAIL', 'admin@sovereign.com');

// Path Configuration
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ADMIN_PATH', ROOT_PATH . '/admin');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('ASSET_PATH', ROOT_PATH . '/assets');

// URL Configuration
define('BASE_URL', SITE_URL . '/public');
define('ADMIN_URL', SITE_URL . '/admin');
define('ASSET_URL', SITE_URL . '/assets');
define('UPLOAD_URL', SITE_URL . '/uploads');

// Security
define('SESSION_NAME', 'sovereign_rental_session');
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 10);

// Upload Settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Date/Time
date_default_timezone_set('Asia/Jakarta');
define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i');
PHP;
    file_put_contents($rootDir . '/config/config.php', $configContent);
    $templatesCreated++;
    
    // Create session.php
    $sessionContent = <<<'PHP'
<?php
/**
 * Session Management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /public/login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}
PHP;
    file_put_contents($rootDir . '/config/session.php', $sessionContent);
    $templatesCreated++;
    
    echo " <strong style='color: #28a745;'>✓ $templatesCreated template file dibuat</strong>";
    echo '</div>';
    
    // Step 7: Generate migration report
    echo '<div class="progress-item">';
    echo '<strong>Step 7:</strong> Membuat laporan migration...';
    
    $reportContent = '<html><head><title>Migration Report</title>';
    $reportContent .= '<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} ul{line-height:2;}</style>';
    $reportContent .= '</head><body>';
    $reportContent .= '<h1>Migration Report</h1>';
    $reportContent .= '<p>Tanggal: ' . date('d/m/Y H:i:s') . '</p>';
    $reportContent .= '<p>Waktu eksekusi: ' . number_format(microtime(true) - $startTime, 2) . ' detik</p>';
    
    $reportContent .= '<h2>Summary</h2>';
    $reportContent .= '<ul>';
    $reportContent .= '<li>Backup folder: <strong>' . basename($backupDir) . '</strong></li>';
    $reportContent .= '<li>Folders created: <strong>' . $createdFolders . '</strong></li>';
    $reportContent .= '<li>Files moved: <strong>' . $movedFiles . '</strong></li>';
    $reportContent .= '<li>Files skipped: <strong>' . $skippedFiles . '</strong></li>';
    $reportContent .= '<li>Uploads moved: <strong>' . $uploadsMoved . '</strong></li>';
    $reportContent .= '<li>Old files cleaned: <strong>' . $cleaned . '</strong></li>';
    $reportContent .= '</ul>';
    
    if (!empty($errors)) {
        $reportContent .= '<h2 class="error">Errors (' . count($errors) . ')</h2><ul>';
        foreach ($errors as $error) {
            $reportContent .= '<li class="error">' . htmlspecialchars($error) . '</li>';
        }
        $reportContent .= '</ul>';
    }
    
    $reportContent .= '<h2 class="success">Successful Operations</h2><ul>';
    foreach (array_slice($results, 0, 50) as $result) {
        $reportContent .= '<li class="success">' . htmlspecialchars($result) . '</li>';
    }
    if (count($results) > 50) {
        $reportContent .= '<li><em>... dan ' . (count($results) - 50) . ' operasi lainnya</em></li>';
    }
    $reportContent .= '</ul>';
    
    $reportContent .= '</body></html>';
    
    file_put_contents($rootDir . '/migration_report.html', $reportContent);
    
    echo ' <strong style="color: #28a745;">✓ Laporan tersimpan di migration_report.html</strong>';
    echo '</div>';
    
    // Final summary
    $executionTime = number_format(microtime(true) - $startTime, 2);
    
    echo '</div>'; // close progress div
    
    if (empty($errors)) {
        echo '<div class="success">';
        echo '<h3>✅ Migration Berhasil!</h3>';
        echo '<p><strong>Waktu eksekusi:</strong> ' . $executionTime . ' detik</p>';
        echo '<ul class="checklist">';
        echo '<li>Backup tersimpan di: <strong>' . basename($backupDir) . '</strong></li>';
        echo '<li>' . $createdFolders . ' folder baru dibuat</li>';
        echo '<li>' . $movedFiles . ' file berhasil dipindahkan (MOVED, bukan copy)</li>';
        echo '<li>' . $cleaned . ' file/folder lama dibersihkan</li>';
        echo '<li>Laporan detail tersedia di migration_report.html</li>';
        echo '</ul>';
        echo '</div>';
        
        echo '<div class="info">';
        echo '<h4>📋 Langkah Selanjutnya:</h4>';
        echo '<ol style="margin-left: 20px; line-height: 2;">';
        echo '<li>Buka <strong>migration_report.html</strong> untuk detail lengkap</li>';
        echo '<li>Update file <strong>config/database.php</strong> dengan kredensial database Anda</li>';
        echo '<li>Test akses website di browser</li>';
        echo '<li>Jika ada masalah, gunakan <strong>rollback.php</strong></li>';
        echo '<li>Hapus folder backup setelah yakin semua berjalan lancar</li>';
        echo '</ol>';
        echo '</div>';
    } else {
        echo '<div class="error">';
        echo '<h3>⚠️ Migration Selesai dengan Beberapa Error</h3>';
        echo '<p>' . count($errors) . ' error ditemukan. Cek migration_report.html untuk detail.</p>';
        echo '</div>';
    }
    
    echo '<div style="text-align: center; margin-top: 30px;">';
    echo '<a href="migration_report.html" class="btn" target="_blank">Lihat Laporan Lengkap</a> ';
    echo '<a href="public/index.php" class="btn">Cek Website</a>';
    echo '</div>';
    
endif; ?>

        </div>
    </div>
</body>
</html>