<?php
/**
 * PATH UPDATER SCRIPT
 * Script untuk otomatis update include/require paths setelah migration
 * 
 * CARA PAKAI:
 * 1. Upload ke root folder rental
 * 2. Buka di browser: http://localhost/rental/update_paths.php
 * 3. Klik "Scan & Update Paths"
 */

$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';
$dryRun = isset($_POST['dry_run']) && $_POST['dry_run'] === 'yes';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Path Updater - Rental Mobil</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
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
            margin: 5px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #6c757d;
        }
        .file-changes {
            max-height: 500px;
            overflow-y: auto;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        .change-item {
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-left: 3px solid #667eea;
            border-radius: 3px;
        }
        .old-code {
            color: #dc3545;
            text-decoration: line-through;
        }
        .new-code {
            color: #28a745;
            font-weight: bold;
        }
        .file-path {
            color: #007bff;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border-top: 4px solid #667eea;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #6c757d;
            margin-top: 5px;
        }
        form { text-align: center; }
        label {
            display: inline-block;
            margin: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 Path Updater</h1>
            <p>Otomatis update include/require paths</p>
        </div>
        <div class="content">

<?php
if (!$confirmed):
?>
            <div class="info">
                <strong>ℹ️ Apa yang dilakukan script ini?</strong>
                <ul style="margin-left: 20px; margin-top: 10px; line-height: 2;">
                    <li>Scan semua file PHP di folder <code>public/</code> dan <code>admin/</code></li>
                    <li>Deteksi path lama (koneksi.php, functions.php, dll)</li>
                    <li>Update otomatis ke path baru sesuai struktur</li>
                    <li>Update path CSS, JS, dan image</li>
                    <li>Buat backup sebelum update</li>
                </ul>
            </div>

            <div class="warning">
                <strong>⚠️ Mode Operasi:</strong><br>
                <strong>Dry Run:</strong> Hanya preview perubahan, tidak mengubah file<br>
                <strong>Live Update:</strong> Benar-benar mengubah file (ada backup)
            </div>

            <form method="POST">
                <label>
                    <input type="radio" name="dry_run" value="yes" checked>
                    <strong>Dry Run</strong> (Preview only)
                </label>
                <label>
                    <input type="radio" name="dry_run" value="no">
                    <strong>Live Update</strong> (Ubah file)
                </label>
                <br><br>
                <input type="hidden" name="confirm" value="yes">
                <button type="submit" class="btn">Scan & Update Paths</button>
            </form>

<?php
else:
    $rootDir = __DIR__;
    $changes = [];
    $filesProcessed = 0;
    $pathsUpdated = 0;
    
    echo '<h3>' . ($dryRun ? '🔍 DRY RUN MODE (Preview)' : '✏️ LIVE UPDATE MODE') . '</h3>';
    
    // Path replacement rules
    $replacements = [
        // PHP includes - untuk public files
        [
            'pattern' => "/require_once\s+['\"]koneksi\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../config/database.php'",
            'folders' => ['public']
        ],
        [
            'pattern' => "/require_once\s+['\"]functions\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../includes/functions.php'",
            'folders' => ['public']
        ],
        [
            'pattern' => "/include_once\s+['\"]koneksi\.php['\"]/",
            'replacement' => "include_once __DIR__ . '/../config/database.php'",
            'folders' => ['public']
        ],
        
        // PHP includes - untuk admin files (1 level deep)
        [
            'pattern' => "/require_once\s+['\"]\.\.\/koneksi\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../config/database.php'",
            'folders' => ['admin']
        ],
        [
            'pattern' => "/require_once\s+['\"]\.\.\/functions\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../includes/functions.php'",
            'folders' => ['admin']
        ],
        
        // PHP includes - untuk nested admin files (2 levels deep)
        [
            'pattern' => "/require_once\s+['\"]\.\.\/\.\.\/koneksi\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../../config/database.php'",
            'folders' => ['admin']
        ],
        [
            'pattern' => "/require_once\s+['\"]\.\.\/\.\.\/functions\.php['\"]/",
            'replacement' => "require_once __DIR__ . '/../../includes/functions.php'",
            'folders' => ['admin']
        ],
        
        // CSS paths
        [
            'pattern' => "/href=['\"]css\/([^'\"]+)['\"]/",
            'replacement' => "href=\"/rental/assets/css/$1\"",
            'folders' => ['public', 'admin']
        ],
        [
            'pattern' => "/href=['\"]\.\.\/css\/([^'\"]+)['\"]/",
            'replacement' => "href=\"/rental/assets/css/$1\"",
            'folders' => ['admin']
        ],
        
        // JS paths
        [
            'pattern' => "/src=['\"]js\/([^'\"]+)['\"]/",
            'replacement' => "src=\"/rental/assets/js/$1\"",
            'folders' => ['public', 'admin']
        ],
        [
            'pattern' => "/src=['\"]\.\.\/js\/([^'\"]+)['\"]/",
            'replacement' => "src=\"/rental/assets/js/$1\"",
            'folders' => ['admin']
        ],
        
        // Image paths
        [
            'pattern' => "/src=['\"]Picture\/([^'\"]+)['\"]/",
            'replacement' => "src=\"/rental/uploads/mobil/$1\"",
            'folders' => ['public', 'admin']
        ],
        [
            'pattern' => "/src=['\"]uploads\/([^'\"]+)['\"]/",
            'replacement' => "src=\"/rental/uploads/$1\"",
            'folders' => ['public', 'admin']
        ],
    ];
    
    // Function to scan and update files
    function scanAndUpdate($dir, $replacements, $dryRun, &$changes, &$filesProcessed, &$pathsUpdated) {
        if (!is_dir($dir)) return;
        
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        
        foreach ($files as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $filePath = $file->getPathname();
                $content = file_get_contents($filePath);
                $originalContent = $content;
                $fileChanges = [];
                
                $folderName = basename(dirname(dirname($filePath)));
                
                foreach ($replacements as $rule) {
                    if (!in_array($folderName, $rule['folders'])) {
                        continue;
                    }
                    
                    if (preg_match_all($rule['pattern'], $content, $matches)) {
                        $newContent = preg_replace($rule['pattern'], $rule['replacement'], $content);
                        
                        if ($newContent !== $content) {
                            foreach ($matches[0] as $match) {
                                $fileChanges[] = [
                                    'old' => $match,
                                    'new' => preg_replace($rule['pattern'], $rule['replacement'], $match)
                                ];
                                $pathsUpdated++;
                            }
                            $content = $newContent;
                        }
                    }
                }
                
                if (!empty($fileChanges)) {
                    $relativePath = str_replace(__DIR__ . '/', '', $filePath);
                    $changes[$relativePath] = $fileChanges;
                    
                    if (!$dryRun) {
                        // Create backup
                        $backupPath = $filePath . '.backup';
                        copy($filePath, $backupPath);
                        
                        // Write updated content
                        file_put_contents($filePath, $content);
                    }
                }
                
                $filesProcessed++;
            }
        }
    }
    
    // Scan public folder
    if (is_dir($rootDir . '/public')) {
        scanAndUpdate($rootDir . '/public', $replacements, $dryRun, $changes, $filesProcessed, $pathsUpdated);
    }
    
    // Scan admin folder
    if (is_dir($rootDir . '/admin')) {
        scanAndUpdate($rootDir . '/admin', $replacements, $dryRun, $changes, $filesProcessed, $pathsUpdated);
    }
    
    // Display statistics
    echo '<div class="stats">';
    echo '<div class="stat-card">';
    echo '<div class="stat-number">' . $filesProcessed . '</div>';
    echo '<div class="stat-label">File di-scan</div>';
    echo '</div>';
    
    echo '<div class="stat-card">';
    echo '<div class="stat-number">' . count($changes) . '</div>';
    echo '<div class="stat-label">File dengan perubahan</div>';
    echo '</div>';
    
    echo '<div class="stat-card">';
    echo '<div class="stat-number">' . $pathsUpdated . '</div>';
    echo '<div class="stat-label">Path di-update</div>';
    echo '</div>';
    echo '</div>';
    
    if (empty($changes)) {
        echo '<div class="success">';
        echo '<strong>✅ Tidak ada perubahan diperlukan!</strong><br>';
        echo 'Semua path sudah sesuai dengan struktur baru.';
        echo '</div>';
    } else {
        if ($dryRun) {
            echo '<div class="warning">';
            echo '<strong>⚠️ Ini adalah PREVIEW. File belum diubah.</strong><br>';
            echo 'Jalankan dalam Live Update mode untuk benar-benar mengubah file.';
            echo '</div>';
        } else {
            echo '<div class="success">';
            echo '<strong>✅ Update berhasil!</strong><br>';
            echo 'File backup dibuat dengan extensi .backup';
            echo '</div>';
        }
        
        echo '<div class="info"><strong>📝 Detail Perubahan:</strong></div>';
        echo '<div class="file-changes">';
        
        foreach ($changes as $file => $fileChanges) {
            echo '<div class="change-item">';
            echo '<div class="file-path">📄 ' . htmlspecialchars($file) . '</div>';
            
            foreach ($fileChanges as $change) {
                echo '<div style="margin-left: 15px; margin-top: 5px;">';
                echo '<div class="old-code">- ' . htmlspecialchars($change['old']) . '</div>';
                echo '<div class="new-code">+ ' . htmlspecialchars($change['new']) . '</div>';
                echo '</div>';
            }
            
            echo '</div>';
        }
        
        echo '</div>';
        
        if (!$dryRun) {
            echo '<div class="info">';
            echo '<strong>💾 Backup Files:</strong><br>';
            echo 'Semua file yang diubah memiliki backup dengan extensi .backup<br>';
            echo 'Contoh: <code>index.php.backup</code><br><br>';
            echo 'Untuk mengembalikan (rollback) file tertentu:<br>';
            echo '<code>cp file.php.backup file.php</code>';
            echo '</div>';
        }
    }
    
    echo '<div style="text-align: center; margin-top: 30px;">';
    if ($dryRun) {
        echo '<form method="POST" style="display: inline;">';
        echo '<input type="hidden" name="confirm" value="yes">';
        echo '<input type="hidden" name="dry_run" value="no">';
        echo '<button type="submit" class="btn">Jalankan Live Update</button>';
        echo '</form> ';
    }
    echo '<a href="public/index.php" class="btn btn-secondary">Cek Website</a>';
    echo '</div>';
    
endif;
?>

        </div>
    </div>
</body>
</html>