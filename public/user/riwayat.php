<?php
session_start();

require_once __DIR__ . '/../../config/database.php';


// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=riwayat.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil riwayat pesanan (completed & cancelled)
$query = "SELECT p.*, m.nama_mobil, m.brand, m.foto, m.harga_per_hari 
          FROM pesanan p 
          JOIN mobil m ON p.mobil_id = m.id 
          WHERE p.user_id = $user_id 
          AND p.status IN ('completed', 'cancelled')
          ORDER BY p.updated_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - Sovereign</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Emblema+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
            padding-top: 100px;
            padding-bottom: 50px;
        }

        .riwayat-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-header {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .riwayat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 180px 1fr auto;
            gap: 25px;
            align-items: center;
        }

        .car-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
        }

        .riwayat-info h3 {
            color: #360303;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .riwayat-info .brand {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            color: #555;
            font-size: 0.9rem;
        }

        .info-row i {
            color: #360303;
            font-size: 16px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 8px;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .riwayat-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-end;
        }

        .price-info {
            text-align: right;
            margin-bottom: 10px;
        }

        .price-info .total {
            font-size: 1.3rem;
            color: #360303;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .price-info .days {
            color: #777;
            font-size: 0.85rem;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 8px;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .btn-review {
            background: #360303;
            color: white;
        }

        .btn-review:hover {
            background: #6a0b0b;
        }

        .btn-reorder {
            background: white;
            color: #360303;
            border: 2px solid #360303;
        }

        .btn-reorder:hover {
            background: #360303;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
        }

        .empty-state i {
            font-size: 80px;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #360303;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #777;
            margin-bottom: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        @media (max-width: 768px) {
            .riwayat-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .car-image {
                width: 100%;
                height: 200px;
            }

            .price-info, .riwayat-actions {
                text-align: center;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="riwayat-container">
        <div class="page-header">
            <h1><i class='bx bx-history'></i> Riwayat Pesanan</h1>
            <p>Lihat riwayat rental mobil Anda</p>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($riwayat = mysqli_fetch_assoc($result)): ?>
                <div class="riwayat-card">
                    <img src="Picture/<?php echo $riwayat['foto']; ?>" alt="<?php echo $riwayat['nama_mobil']; ?>" class="car-image">
                    
                    <div class="riwayat-info">
                        <h3><?php echo $riwayat['nama_mobil']; ?></h3>
                        <div class="brand"><?php echo $riwayat['brand']; ?></div>
                        
                        <div class="info-row">
                            <i class='bx bx-calendar'></i>
                            <span><?php echo date('d M Y', strtotime($riwayat['tanggal_mulai'])); ?> - <?php echo date('d M Y', strtotime($riwayat['tanggal_selesai'])); ?></span>
                        </div>
                        
                        <div class="info-row">
                            <i class='bx bx-time'></i>
                            <span><?php echo $riwayat['total_hari']; ?> Hari</span>
                        </div>
                        
                        <div class="info-row">
                            <i class='bx bx-id-card'></i>
                            <span>Order ID: #<?php echo str_pad($riwayat['id'], 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        
                        <?php
                        $status_class = 'status-' . $riwayat['status'];
                        $status_text = $riwayat['status'] == 'completed' ? 'Selesai' : 'Dibatalkan';
                        ?>
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                    </div>
                    
                    <div class="riwayat-actions">
                        <div class="price-info">
                            <div class="total">Rp <?php echo number_format($riwayat['total_harga'], 0, ',', '.'); ?></div>
                            <div class="days"><?php echo $riwayat['total_hari']; ?> hari</div>
                        </div>
                        
                        <?php if ($riwayat['status'] == 'completed'): ?>
                            <?php
                            // Cek apakah sudah ada review
                            $check_review = "SELECT id FROM review WHERE pesanan_id = {$riwayat['id']} LIMIT 1";
                            $review_result = mysqli_query($conn, $check_review);
                            $has_review = mysqli_num_rows($review_result) > 0;
                            ?>
                            
                            <?php if (!$has_review): ?>
                                <a href="review.php?pesanan_id=<?php echo $riwayat['id']; ?>" class="btn btn-review">
                                    <i class='bx bx-star'></i> Beri Review
                                </a>
                            <?php else: ?>
                                <span style="color: #28a745; font-size: 0.9rem;">
                                    <i class='bx bx-check-circle'></i> Sudah direview
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <a href="booking.php?mobil_id=<?php echo $riwayat['mobil_id']; ?>" class="btn btn-reorder">
                            <i class='bx bx-revision'></i> Pesan Lagi
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class='bx bx-history'></i>
                <h3>Belum Ada Riwayat</h3>
                <p>Riwayat pesanan Anda akan muncul di sini setelah selesai atau dibatalkan.</p>
                <a href="rentals.php" class="btn-primary">Lihat Mobil</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>