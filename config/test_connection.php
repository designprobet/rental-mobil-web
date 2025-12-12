<?php
/**
 * SOVEREIGN CAR RENTAL - Database Connection Test
 * Script untuk test koneksi database dan functions
 */

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test - Sovereign</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #360303;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.2rem;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }
        
        .test-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #360303;
        }
        
        .test-section h2 {
            color: #360303;
            font-size: 1.3rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .status.success {
            background: #d4edda;
            color: #155724;
        }
        
        .status.error {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status.info {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        table th,
        table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        table th {
            background: #360303;
            color: white;
            font-weight: 600;
        }
        
        table tr:last-child td {
            border-bottom: none;
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
        }
        
        .info-box strong {
            color: #1976D2;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #360303;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn:hover {
            background: #6a0b0b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚗 SOVEREIGN CAR RENTAL</h1>
        <p class="subtitle">Database Connection & Functions Test</p>

        <!-- TEST 1: Database Connection -->
        <div class="test-section">
            <h2>
                1. Database Connection
                <?php if ($conn): ?>
                    <span class="status success">✓ Connected</span>
                <?php else: ?>
                    <span class="status error">✗ Failed</span>
                <?php endif; ?>
            </h2>
            
            <?php if ($conn): ?>
                <div class="info-box">
                    <strong>Connection Details:</strong><br>
                    Host: <?php echo DB_HOST; ?><br>
                    Database: <?php echo DB_NAME; ?><br>
                    Charset: utf8mb4<br>
                    Status: Active
                </div>
            <?php else: ?>
                <p style="color: #721c24;">Failed to connect to database. Please check your credentials in koneksi.php</p>
            <?php endif; ?>
        </div>

        <!-- TEST 2: Tables Check -->
        <div class="test-section">
            <h2>2. Database Tables</h2>
            
            <?php
            $tables = [
                'users', 'karyawan', 'mobil', 'fasilitas_master', 'mobil_fasilitas',
                'pesanan', 'uploads', 'transaksi', 'peminjaman', 'review'
            ];
            
            $table_status = [];
            foreach ($tables as $table) {
                $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
                $exists = mysqli_num_rows($check) > 0;
                $count = 0;
                
                if ($exists) {
                    $count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
                    $count_row = mysqli_fetch_assoc($count_result);
                    $count = $count_row['total'];
                }
                
                $table_status[] = [
                    'name' => $table,
                    'exists' => $exists,
                    'count' => $count
                ];
            }
            ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Table Name</th>
                        <th>Status</th>
                        <th>Records</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($table_status as $status): ?>
                        <tr>
                            <td><strong><?php echo $status['name']; ?></strong></td>
                            <td>
                                <?php if ($status['exists']): ?>
                                    <span class="status success">✓ Exists</span>
                                <?php else: ?>
                                    <span class="status error">✗ Not Found</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $status['count']; ?> rows</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- TEST 3: Sample Data -->
        <div class="test-section">
            <h2>3. Sample Data Check</h2>
            
            <?php
            $mobil_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mobil"))['total'];
            $users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
            $pesanan_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan"))['total'];
            ?>
            
            <div class="info-box">
                <strong>Data Summary:</strong><br>
                - Mobil: <?php echo $mobil_count; ?> unit<br>
                - Users: <?php echo $users_count; ?> registered<br>
                - Pesanan: <?php echo $pesanan_count; ?> orders<br>
            </div>
            
            <?php if ($mobil_count > 0): ?>
                <h3 style="margin-top: 20px; color: #360303;">Sample Mobil Data:</h3>
                <?php
                $sample_mobil = get_multiple_rows("SELECT * FROM mobil LIMIT 3");
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>Brand</th>
                            <th>Nama Mobil</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sample_mobil as $mobil): ?>
                            <tr>
                                <td><?php echo $mobil['brand']; ?></td>
                                <td><?php echo $mobil['nama_mobil']; ?></td>
                                <td><?php echo format_rupiah($mobil['harga_per_hari']); ?></td>
                                <td>
                                    <?php if ($mobil['status'] == 'tersedia'): ?>
                                        <span class="status success"><?php echo ucfirst($mobil['status']); ?></span>
                                    <?php else: ?>
                                        <span class="status info"><?php echo ucfirst($mobil['status']); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- TEST 4: Functions Test -->
        <div class="test-section">
            <h2>4. Helper Functions Test</h2>
            
            <?php
            // Test format_rupiah
            $test_price = 5700000;
            $formatted = format_rupiah($test_price);
            
            // Test calculate_duration
            $start = '2024-12-15 09:00:00';
            $end = '2024-12-17 15:00:00';
            $duration = calculate_duration($start, $end);
            
            // Test get_available_cars
            $available_cars = get_available_cars();
            ?>
            
            <div class="info-box">
                <strong>Function Tests:</strong><br>
                ✓ format_rupiah(<?php echo $test_price; ?>) = <?php echo $formatted; ?><br>
                ✓ calculate_duration() = <?php echo $duration['days']; ?> hari, <?php echo $duration['hours']; ?> jam<br>
                ✓ get_available_cars() = <?php echo count($available_cars); ?> mobil tersedia<br>
            </div>
        </div>

        <!-- Navigation -->
        <div style="text-align: center;">
            <a href="index.php" class="btn">← Kembali ke Home</a>
            <a href="admin/login.php" class="btn" style="background: #6c757d; margin-left: 10px;">Admin Panel →</a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Sovereign Car Rental</strong> - Database Test Script</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">
                Jika semua test <span class="status success">✓ Success</span>, 
                database siap digunakan!
            </p>
        </div>
    </div>
</body>
</html>