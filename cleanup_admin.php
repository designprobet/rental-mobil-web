<?php
/**
 * POST-MIGRATION CLEANUP
 * Script untuk membersihkan sisa file admin yang tidak ter-migrate
 * 
 * GUNAKAN SETELAH MIGRATE.PHP SELESAI
 * 
 * CARA PAKAI:
 * 1. Upload ke root folder rental
 * 2. Buka: http://localhost/rental/cleanup_admin.php
 */

$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Cleanup - Rental Mobil</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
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
        .content { padding: 40px; }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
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
        .info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .file-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        .file-item {
            padding: 5px;
            margin: 3px 0;
        }
        .exists { color: #28a745; }
        .missing { color: #dc3545; }
        form { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧹 Admin Files Cleanup</h1>
            <p>Membersihkan file admin yang tersisa</p>
        </div>
        <div class="content">

<?php
if (!$confirmed):
    $rootDir = __DIR__;
    
    // Check admin files
    $adminFiles = [
        'admin/login.php',
        'admin/logout.php', 
        'admin/profile.php',
        'admin/dashboard.php'
    ];
    
    echo '<div class="info">';
    echo '<strong>📋 Status File Admin:</strong>';
    echo '<div class="file-list">';
    
    $existingFiles = [];
    $missingFiles = [];
    
    foreach ($adminFiles as $file) {
        $fullPath = $rootDir . '/' . $file;
        if (file_exists($fullPath)) {
            echo '<div class="file-item exists">✓ ' . htmlspecialchars($file) . ' - EXISTS</div>';
            $existingFiles[] = $file;
        } else {
            echo '<div class="file-item missing">✗ ' . htmlspecialchars($file) . ' - MISSING</div>';
            $missingFiles[] = $file;
        }
    }
    
    echo '</div></div>';
    
    if (empty($missingFiles)) {
        echo '<div class="success">';
        echo '<strong>✅ Semua file admin sudah ada di lokasi yang benar!</strong><br>';
        echo 'Tidak perlu cleanup.';
        echo '</div>';
        
        echo '<div style="text-align: center; margin-top: 20px;">';
        echo '<a href="admin/login.php" class="btn">Ke Admin Panel</a>';
        echo '</div>';
    } else {
        echo '<div class="warning">';
        echo '<strong>⚠️ Ditemukan File yang Perlu Diperbaiki</strong><br>';
        echo 'Script ini akan:<br>';
        echo '<ul style="margin-left: 20px; margin-top: 10px;">';
        
        // Check if dashboard.php was renamed
        if (file_exists($rootDir . '/admin/dashboard.php')) {
            echo '<li>Membuat symlink admin/index.php → dashboard.php</li>';
        } else {
            echo '<li style="color: #dc3545;">⚠️ admin/dashboard.php tidak ditemukan!</li>';
        }
        
        echo '</ul>';
        echo '</div>';
        
        echo '<form method="POST">';
        echo '<input type="hidden" name="confirm" value="yes">';
        echo '<button type="submit" class="btn">Jalankan Cleanup</button>';
        echo '</form>';
    }

else:
    // Execute cleanup
    $rootDir = __DIR__;
    $fixed = 0;
    $errors = [];
    
    echo '<h3>🔧 Menjalankan Cleanup...</h3>';
    
    // Create index.php symlink/copy to dashboard.php
    if (file_exists($rootDir . '/admin/dashboard.php')) {
        $dashboardPath = $rootDir . '/admin/dashboard.php';
        $indexPath = $rootDir . '/admin/index.php';
        
        if (!file_exists($indexPath)) {
            if (copy($dashboardPath, $indexPath)) {
                echo '<div class="success">✓ Created admin/index.php from dashboard.php</div>';
                $fixed++;
            } else {
                $errors[] = 'Failed to create admin/index.php';
            }
        } else {
            echo '<div class="info">ℹ️ admin/index.php already exists</div>';
        }
    }
    
    // Verify critical admin files exist
    $criticalFiles = [
        'admin/login.php' => 'Admin login page',
        'admin/logout.php' => 'Admin logout handler',
        'admin/profile.php' => 'Admin profile page'
    ];
    
    echo '<div class="info">';
    echo '<strong>📋 Verification Results:</strong><br>';
    
    foreach ($criticalFiles as $file => $description) {
        $fullPath = $rootDir . '/' . $file;
        if (file_exists($fullPath)) {
            echo '<span style="color: #28a745;">✓</span> ' . $description . ' - OK<br>';
        } else {
            echo '<span style="color: #dc3545;">✗</span> ' . $description . ' - MISSING<br>';
            $errors[] = $file . ' is missing';
        }
    }
    echo '</div>';
    
    if (empty($errors)) {
        echo '<div class="success">';
        echo '<h3>✅ Cleanup Berhasil!</h3>';
        echo '<p>' . $fixed . ' file berhasil diperbaiki.</p>';
        echo '<p>Semua file admin sudah di lokasi yang benar.</p>';
        echo '</div>';
        
        echo '<div class="info">';
        echo '<strong>📌 Langkah Selanjutnya:</strong><br>';
        echo '<ol style="margin-left: 20px; margin-top: 10px; line-height: 2;">';
        echo '<li>Test admin login: <a href="admin/login.php">admin/login.php</a></li>';
        echo '<li>Test dashboard: <a href="admin/index.php">admin/index.php</a></li>';
        echo '<li>Jika semua OK, hapus file cleanup ini</li>';
        echo '</ol>';
        echo '</div>';
    } else {
        echo '<div class="warning">';
        echo '<h3>⚠️ Ada File yang Masih Missing</h3>';
        echo '<p>File-file berikut masih belum ditemukan:</p>';
        echo '<ul style="margin-left: 20px;">';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        echo '</div>';
        
        echo '<div class="info">';
        echo '<strong>💡 Solusi:</strong><br>';
        echo 'File admin yang missing kemungkinan:<br>';
        echo '<ol style="margin-left: 20px; margin-top: 10px;">';
        echo '<li>Tidak ada di folder asli (belum dibuat)</li>';
        echo '<li>Ada di backup folder: <code>rental_backup_*/admin/</code></li>';
        echo '<li>Perlu di-copy manual dari backup</li>';
        echo '</ol>';
        echo '</div>';
        
        // Show backup location
        $backupDirs = glob($rootDir . '_backup_*', GLOB_ONLYDIR);
        if (!empty($backupDirs)) {
            $latestBackup = end($backupDirs);
            echo '<div class="info">';
            echo '<strong>📦 Backup ditemukan:</strong><br>';
            echo 'Lokasi: <code>' . basename($latestBackup) . '</code><br>';
            echo 'Copy file yang missing dari folder backup tersebut.';
            echo '</div>';
        }
    }
    
    echo '<div style="text-align: center; margin-top: 30px;">';
    echo '<a href="admin/login.php" class="btn">Test Admin Login</a>';
    echo '</div>';
    
endif;
?>

        </div>
    </div>
</body>
</html>
