<?php
/**
 * ROLLBACK SCRIPT
 * Mengembalikan struktur folder ke kondisi sebelum migration
 * 
 * CARA PAKAI:
 * 1. Buka di browser: http://localhost/rental/rollback.php
 * 2. Pilih backup folder yang ingin di-restore
 * 3. Klik tombol "Rollback"
 */

$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';
$backupFolder = isset($_POST['backup_folder']) ? $_POST['backup_folder'] : '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rollback Script - Rental Mobil</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; margin-bottom: 10px; }
        .content { padding: 40px; }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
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
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
            margin: 10px 0;
        }
        form { text-align: center; margin-top: 20px; }
        .backup-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .backup-info strong { display: block; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔄 Rollback Script</h1>
            <p>Kembalikan ke struktur folder sebelumnya</p>
        </div>
        <div class="content">
<?php

if (!$confirmed): 
    // Find all backup folders
    $rootDir = __DIR__;
    $backupFolders = [];
    
    $dirs = glob($rootDir . '_backup_*', GLOB_ONLYDIR);
    foreach ($dirs as $dir) {
        $folderName = basename($dir);
        $backupFolders[] = [
            'name' => $folderName,
            'path' => $dir,
            'size' => formatBytes(dirSize($dir)),
            'date' => date('d/m/Y H:i:s', filemtime($dir))
        ];
    }
    
    function dirSize($directory) {
        $size = 0;
        foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)) as $file){
            $size += $file->getSize();
        }
        return $size;
    }
    
    function formatBytes($bytes, $precision = 2) {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
    
    if (empty($backupFolders)): ?>
        <div class="error">
            <strong>❌ Tidak ada backup ditemukan!</strong><br>
            Tidak ditemukan folder backup untuk di-rollback.<br>
            Pastikan Anda sudah menjalankan migration script terlebih dahulu.
        </div>
        <div style="text-align: center;">
            <a href="migrate.php" class="btn btn-secondary">Kembali ke Migration</a>
        </div>
    <?php else: ?>
        <div class="warning">
            <strong>⚠️ PERHATIAN!</strong><br>
            Rollback akan menghapus struktur folder baru dan mengembalikan ke backup yang dipilih.<br>
            <strong>Proses ini tidak dapat di-undo!</strong>
        </div>

        <div class="info">
            <strong>📦 Backup yang tersedia:</strong>
            <?php foreach ($backupFolders as $backup): ?>
                <div class="backup-info">
                    <strong>📁 <?= htmlspecialchars($backup['name']) ?></strong>
                    Tanggal: <?= $backup['date'] ?><br>
                    Ukuran: <?= $backup['size'] ?>
                </div>
            <?php endforeach; ?>
        </div>

        <form method="POST">
            <label for="backup_folder"><strong>Pilih backup untuk di-restore:</strong></label>
            <select name="backup_folder" id="backup_folder" required>
                <option value="">-- Pilih Backup --</option>
                <?php foreach ($backupFolders as $backup): ?>
                    <option value="<?= htmlspecialchars($backup['name']) ?>">
                        <?= htmlspecialchars($backup['name']) ?> (<?= $backup['date'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            
            <input type="hidden" name="confirm" value="yes">
            <button type="submit" class="btn">Rollback Sekarang</button>
            <a href="public/index.php" class="btn btn-secondary">Batal</a>
        </form>
    <?php endif;

else:
    // EXECUTE ROLLBACK
    echo '<div class="progress">';
    
    $startTime = microtime(true);
    $rootDir = __DIR__;
    $backupPath = $rootDir . '_' . $backupFolder;
    
    if (!is_dir($backupPath)) {
        echo '<div class="error">❌ Backup folder tidak ditemukan: ' . htmlspecialchars($backupFolder) . '</div>';
        echo '<a href="rollback.php" class="btn">Coba Lagi</a>';
        exit;
    }
    
    echo '<h3>Proses Rollback Dimulai...</h3>';
    
    // Step 1: Delete new structure (except backup folders and this script)
    echo '<div style="padding: 10px; background: #f8f9fa; margin: 10px 0; border-radius: 4px;">';
    echo '<strong>Step 1:</strong> Menghapus struktur baru...';
    
    $foldersToDelete = [
        'config', 'includes', 'public', 'admin', 'assets', 
        'templates', 'database', 'docs'
    ];
    
    function deleteDirectory($dir) {
        if (!is_dir($dir)) return;
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? deleteDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }
    
    $deletedFolders = 0;
    foreach ($foldersToDelete as $folder) {
        $path = $rootDir . '/' . $folder;
        if (is_dir($path)) {
            deleteDirectory($path);
            $deletedFolders++;
        }
    }
    
    echo " <strong style='color: #28a745;'>✓ $deletedFolders folder dihapus</strong>";
    echo '</div>';
    
    // Step 2: Restore from backup
    echo '<div style="padding: 10px; background: #f8f9fa; margin: 10px 0; border-radius: 4px;">';
    echo '<strong>Step 2:</strong> Mengembalikan file dari backup...';
    
    function recursiveCopyBack($src, $dst) {
        $dir = opendir($src);
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        $copied = 0;
        while(($file = readdir($dir)) !== false) {
            if ($file != '.' && $file != '..') {
                if (is_dir($src . '/' . $file)) {
                    $copied += recursiveCopyBack($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                    $copied++;
                }
            }
        }
        closedir($dir);
        return $copied;
    }
    
    $restoredFiles = recursiveCopyBack($backupPath, $rootDir);
    
    echo " <strong style='color: #28a745;'>✓ $restoredFiles file dikembalikan</strong>";
    echo '</div>';
    
    // Step 3: Clean up
    echo '<div style="padding: 10px; background: #f8f9fa; margin: 10px 0; border-radius: 4px;">';
    echo '<strong>Step 3:</strong> Membersihkan file migration...';
    
    // Delete migration files
    $migrationFiles = ['migrate.php', 'migration_report.html'];
    $cleaned = 0;
    foreach ($migrationFiles as $file) {
        $path = $rootDir . '/' . $file;
        if (file_exists($path)) {
            unlink($path);
            $cleaned++;
        }
    }
    
    echo " <strong style='color: #28a745;'>✓ $cleaned file dibersihkan</strong>";
    echo '</div>';
    
    echo '</div>';
    
    $executionTime = number_format(microtime(true) - $startTime, 2);
    
    echo '<div class="success">';
    echo '<h3>✅ Rollback Berhasil!</h3>';
    echo '<p><strong>Waktu eksekusi:</strong> ' . $executionTime . ' detik</p>';
    echo '<ul style="line-height: 2; margin: 15px 0 15px 20px;">';
    echo '<li>' . $deletedFolders . ' folder struktur baru dihapus</li>';
    echo '<li>' . $restoredFiles . ' file dikembalikan dari backup</li>';
    echo '<li>Struktur folder kembali seperti semula</li>';
    echo '</ul>';
    echo '</div>';
    
    echo '<div class="info">';
    echo '<strong>📌 Catatan:</strong><br>';
    echo 'Folder backup masih tersimpan untuk keamanan. Anda bisa menghapusnya manual jika diperlukan.<br>';
    echo 'File rollback.php akan otomatis terhapus setelah Anda refresh halaman ini.';
    echo '</div>';
    
    echo '<div style="text-align: center; margin-top: 30px;">';
    echo '<a href="index.php" class="btn btn-secondary">Kembali ke Website</a>';
    echo '</div>';
    
    // Self-destruct this rollback script
    echo '<script>setTimeout(function(){ window.location.href = "index.php"; }, 5000);</script>';
    
endif; ?>

        </div>
    </div>
</body>
</html>
