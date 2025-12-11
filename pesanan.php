<?php
session_start();
require_once 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=pesanan.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil semua pesanan user yang aktif (pending, confirmed, ongoing)
$query = "SELECT p.*, m.nama_mobil, m.brand, m.foto, m.harga_per_hari 
          FROM pesanan p 
          JOIN mobil m ON p.mobil_id = m.id 
          WHERE p.user_id = $user_id 
          AND p.status IN ('pending', 'confirmed', 'ongoing')
          ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Sovereign</title>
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

        .pesanan-container {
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

        .page-header p {
            opacity: 0.9;
        }

        .pesanan-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 200px 1fr auto;
            gap: 25px;
            align-items: center;
        }

        .car-image {
            width: 200px;
            height: 130px;
            object-fit: cover;
            border-radius: 10px;
        }

        .pesanan-info h3 {
            color: #360303;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .pesanan-info .brand {
            color: #777;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.95rem;
        }

        .info-row i {
            color: #360303;
            font-size: 18px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 10px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-ongoing {
            background: #d4edda;
            color: #155724;
        }

        .pesanan-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .btn-detail {
            background: #360303;
            color: white;
        }

        .btn-detail:hover {
            background: #6a0b0b;
        }

        .btn-cancel {
            background: white;
            color: #e53935;
            border: 2px solid #e53935;
        }

        .btn-cancel:hover {
            background: #e53935;
            color: white;
        }

        .price-info {
            text-align: right;
        }

        .price-info .total {
            font-size: 1.5rem;
            color: #360303;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .price-info .days {
            color: #777;
            font-size: 0.9rem;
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
            .pesanan-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .car-image {
                width: 100%;
                height: 200px;
            }

            .price-info {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="pesanan-container">
        <div class="page-header">
            <h1><i class='bx bx-car'></i> Pesanan Saya</h1>
            <p>Kelola pesanan rental mobil Anda</p>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>
                <div class="pesanan-card">
                    <img src="Picture/<?php echo $pesanan['foto']; ?>" alt="<?php echo $pesanan['nama_mobil']; ?>" class="car-image">
                    
                    <div class="pesanan-info">
                        <h3><?php echo $pesanan['nama_mobil']; ?></h3>
                        <div class="brand"><?php echo $pesanan['brand']; ?></div>
                        
                        <div class="info-row">
                            <i class='bx bx-calendar'></i>
                            <span><?php echo date('d M Y', strtotime($pesanan['tanggal_mulai'])); ?> - <?php echo date('d M Y', strtotime($pesanan['tanggal_selesai'])); ?></span>
                        </div>
                        
                        <div class="info-row">
                            <i class='bx bx-time'></i>
                            <span><?php echo $pesanan['total_hari']; ?> Hari</span>
                        </div>
                        
                        <div class="info-row">
                            <i class='bx bx-id-card'></i>
                            <span>Order ID: #<?php echo str_pad($pesanan['id'], 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        
                        <?php
                        $status_class = 'status-' . $pesanan['status'];
                        $status_text = ucfirst($pesanan['status']);
                        if ($pesanan['status'] == 'pending') $status_text = 'Menunggu Konfirmasi';
                        if ($pesanan['status'] == 'confirmed') $status_text = 'Dikonfirmasi';
                        if ($pesanan['status'] == 'ongoing') $status_text = 'Sedang Berlangsung';
                        ?>
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                    </div>
                    
                    <div class="pesanan-actions">
                        <div class="price-info">
                            <div class="total">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></div>
                            <div class="days"><?php echo $pesanan['total_hari']; ?> hari</div>
                        </div>
                        <a href="booking-detail.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-detail">Lihat Detail</a>
                        <?php if ($pesanan['status'] == 'pending'): ?>
                            <button onclick="cancelOrder(<?php echo $pesanan['id']; ?>)" class="btn btn-cancel">Batalkan</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class='bx bx-car'></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Anda belum memiliki pesanan aktif. Mulai rental mobil sekarang!</p>
                <a href="rentals.php" class="btn-primary">Lihat Mobil</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function cancelOrder(id) {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Pesanan yang dibatalkan tidak dapat dikembalikan",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e53935',
                cancelButtonColor: '#999',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'cancel-order.php?id=' + id;
                }
            });
        }
    </script>
</body>
</html>