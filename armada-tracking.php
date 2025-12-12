<?php
/**
 * SOVEREIGN CAR RENTAL - Armada Tracking (User Side)
 * Modul untuk user melihat status real-time mobil yang disewa
 */

session_start();
require_once 'koneksi.php';
require_once 'functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's active rentals with real-time tracking
$query = "SELECT 
          p.id as pesanan_id,
          p.booking_id,
          p.tanggal_mulai,
          p.tanggal_selesai,
          p.status as pesanan_status,
          m.id as mobil_id,
          m.brand,
          m.nama_mobil,
          m.plat_nomor,
          m.foto,
          m.status as mobil_status,
          pm.id as peminjaman_id,
          pm.tanggal_ambil_aktual,
          pm.tanggal_kembali_aktual,
          pm.kondisi_saat_ambil,
          pm.kondisi_saat_kembali,
          pm.km_awal,
          pm.km_akhir,
          pm.denda,
          pm.catatan,
          k.nama as supir_nama,
          k.foto as supir_foto
          FROM pesanan p
          JOIN mobil m ON p.mobil_id = m.id
          LEFT JOIN peminjaman pm ON p.id = pm.pesanan_id
          LEFT JOIN karyawan k ON p.supir_id = k.id
          WHERE p.user_id = $user_id
          AND p.status IN ('confirmed', 'ongoing', 'completed')
          ORDER BY p.created_at DESC";

$rentals = get_multiple_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Armada - Sovereign Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-family: 'Emblema One', cursive;
            font-size: 1.8rem;
            color: #360303 !important;
        }
        .tracking-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 25px;
        }
        .tracking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
        .status-ongoing {
            background: #cfe2ff;
            color: #084298;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
        }
        .info-label {
            font-size: 0.8rem;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
        }
        .timeline {
            position: relative;
            padding-left: 30px;
            margin-top: 20px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #360303;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #360303;
        }
        .timeline-item.completed::before {
            background: #28a745;
            box-shadow: 0 0 0 2px #28a745;
        }
        .timeline-item.pending::before {
            background: #ffc107;
            box-shadow: 0 0 0 2px #ffc107;
        }
        .km-indicator {
            background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-top: 15px;
        }
        .km-indicator h3 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: bold;
        }
        .km-indicator p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .driver-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
        }
        .driver-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #360303;
        }
        .condition-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .condition-good {
            background: #d4edda;
            color: #155724;
        }
        .condition-warning {
            background: #fff3cd;
            color: #856404;
        }
        .condition-bad {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SOVEREIGN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="armada-tracking.php">Tracking Armada</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="booking-history.php">Riwayat Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_nama']; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2 class="fw-bold">
                    <i class="bi bi-geo-alt-fill me-2" style="color: #360303;"></i>
                    Tracking Armada Real-Time
                </h2>
                <p class="text-muted">Monitor kondisi dan status mobil yang Anda sewa</p>
            </div>
        </div>

        <?php if (count($rentals) > 0): ?>
            <div class="row">
                <?php foreach ($rentals as $rental): ?>
                    <div class="col-md-12">
                        <div class="card tracking-card">
                            <div class="row g-0">
                                <!-- Car Image -->
                                <div class="col-md-4">
                                    <img src="Picture/<?php echo $rental['foto']; ?>" 
                                         class="car-image" 
                                         alt="<?php echo $rental['nama_mobil']; ?>"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
                                </div>

                                <!-- Car Details -->
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h4 class="fw-bold mb-1"><?php echo $rental['brand'] . ' ' . $rental['nama_mobil']; ?></h4>
                                                <p class="text-muted mb-0">
                                                    <i class="bi bi-credit-card me-1"></i>
                                                    <?php echo $rental['plat_nomor']; ?> | 
                                                    <i class="bi bi-ticket-detailed ms-2 me-1"></i>
                                                    <?php echo $rental['booking_id']; ?>
                                                </p>
                                            </div>
                                            <span class="status-badge status-<?php echo $rental['pesanan_status']; ?>">
                                                <?php echo ucfirst($rental['pesanan_status']); ?>
                                            </span>
                                        </div>

                                        <div class="row">
                                            <!-- Rental Period -->
                                            <div class="col-md-6">
                                                <div class="info-box">
                                                    <div class="info-label">
                                                        <i class="bi bi-calendar-event me-1"></i>
                                                        Periode Sewa
                                                    </div>
                                                    <div class="info-value">
                                                        <?php echo format_tanggal($rental['tanggal_mulai'], 'd M Y'); ?>
                                                        <br>
                                                        <small class="text-muted">s/d <?php echo format_tanggal($rental['tanggal_selesai'], 'd M Y'); ?></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Car Status -->
                                            <div class="col-md-6">
                                                <div class="info-box">
                                                    <div class="info-label">
                                                        <i class="bi bi-car-front me-1"></i>
                                                        Status Mobil
                                                    </div>
                                                    <div class="info-value">
                                                        <?php 
                                                        $mobil_status_text = [
                                                            'tersedia' => '✅ Tersedia',
                                                            'disewa' => '🚗 Sedang Disewa',
                                                            'maintenance' => '🔧 Maintenance'
                                                        ];
                                                        echo $mobil_status_text[$rental['mobil_status']] ?? $rental['mobil_status'];
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <?php if ($rental['peminjaman_id']): ?>
                                            <!-- Real-Time Tracking Info -->
                                            <hr class="my-3">
                                            <h6 class="fw-bold mb-3">
                                                <i class="bi bi-speedometer2 me-2"></i>
                                                Tracking Real-Time
                                            </h6>

                                            <div class="row">
                                                <!-- KM Indicator -->
                                                <div class="col-md-6">
                                                    <div class="km-indicator">
                                                        <p class="mb-1">Kilometer</p>
                                                        <h3>
                                                            <?php 
                                                            if ($rental['km_akhir']) {
                                                                echo number_format($rental['km_akhir']);
                                                                echo ' <small style="font-size: 1rem;">KM</small>';
                                                            } else {
                                                                echo number_format($rental['km_awal']);
                                                                echo ' <small style="font-size: 1rem;">KM</small>';
                                                            }
                                                            ?>
                                                        </h3>
                                                        <?php if ($rental['km_akhir']): ?>
                                                            <p>
                                                                <small>
                                                                    Total Jarak: <?php echo number_format($rental['km_akhir'] - $rental['km_awal']); ?> KM
                                                                </small>
                                                            </p>
                                                        <?php else: ?>
                                                            <p><small>KM Awal (saat pengambilan)</small></p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Condition -->
                                                <div class="col-md-6">
                                                    <div class="info-box h-100">
                                                        <div class="info-label">
                                                            <i class="bi bi-clipboard-check me-1"></i>
                                                            Kondisi Mobil
                                                        </div>
                                                        <div class="mt-2">
                                                            <strong>Saat Ambil:</strong><br>
                                                            <span class="condition-badge condition-good">
                                                                <?php echo $rental['kondisi_saat_ambil']; ?>
                                                            </span>
                                                        </div>
                                                        <?php if ($rental['kondisi_saat_kembali']): ?>
                                                            <div class="mt-2">
                                                                <strong>Saat Kembali:</strong><br>
                                                                <span class="condition-badge condition-good">
                                                                    <?php echo $rental['kondisi_saat_kembali']; ?>
                                                                </span>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="mt-2">
                                                                <span class="badge bg-warning text-dark">
                                                                    Belum dikembalikan
                                                                </span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Timeline -->
                                            <div class="timeline">
                                                <div class="timeline-item completed">
                                                    <strong>Mobil Diambil</strong><br>
                                                    <small class="text-muted">
                                                        <?php echo format_tanggal($rental['tanggal_ambil_aktual'], 'd M Y H:i'); ?>
                                                    </small>
                                                </div>
                                                
                                                <?php if ($rental['tanggal_kembali_aktual']): ?>
                                                <div class="timeline-item completed">
                                                    <strong>Mobil Dikembalikan</strong><br>
                                                    <small class="text-muted">
                                                        <?php echo format_tanggal($rental['tanggal_kembali_aktual'], 'd M Y H:i'); ?>
                                                    </small>
                                                </div>
                                                <?php else: ?>
                                                <div class="timeline-item pending">
                                                    <strong>Menunggu Pengembalian</strong><br>
                                                    <small class="text-muted">
                                                        Target: <?php echo format_tanggal($rental['tanggal_selesai'], 'd M Y'); ?>
                                                    </small>
                                                </div>
                                                <?php endif; ?>

                                                <?php if ($rental['denda'] > 0): ?>
                                                <div class="timeline-item">
                                                    <strong class="text-danger">Denda Keterlambatan</strong><br>
                                                    <span class="text-danger fw-bold">
                                                        <?php echo format_rupiah($rental['denda']); ?>
                                                    </span>
                                                </div>
                                                <?php endif; ?>
                                            </div>

                                            <?php if ($rental['catatan']): ?>
                                                <div class="alert alert-info mt-3 mb-0">
                                                    <strong><i class="bi bi-info-circle me-1"></i> Catatan:</strong><br>
                                                    <?php echo nl2br($rental['catatan']); ?>
                                                </div>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <!-- Belum Ada Tracking -->
                                            <div class="alert alert-warning mt-3 mb-0">
                                                <i class="bi bi-clock-history me-2"></i>
                                                <strong>Tracking belum tersedia</strong><br>
                                                <small>Tracking akan aktif setelah mobil diambil</small>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Driver Info (if exists) -->
                                        <?php if ($rental['supir_nama']): ?>
                                            <div class="driver-card">
                                                <?php if ($rental['supir_foto']): ?>
                                                    <img src="uploads/karyawan/<?php echo $rental['supir_foto']; ?>" 
                                                         class="driver-photo" 
                                                         alt="Driver"
                                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMzAiIGZpbGw9IiNlMGUwZTAiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm88L3RleHQ+PC9zdmc+'">
                                                <?php else: ?>
                                                    <div class="driver-photo d-flex align-items-center justify-content-center bg-light">
                                                        <i class="bi bi-person-circle" style="font-size: 2rem; color: #999;"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="info-label">Supir Professional</div>
                                                    <strong><?php echo $rental['supir_nama']; ?></strong>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Action Button -->
                                        <div class="mt-3">
                                            <a href="booking-detail.php?id=<?php echo $rental['pesanan_id']; ?>" 
                                               class="btn btn-sm" 
                                               style="background: #360303; color: white;">
                                                <i class="bi bi-eye me-1"></i>
                                                Lihat Detail Lengkap
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card tracking-card text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-car-front" style="font-size: 5rem; color: #ccc;"></i>
                            <h4 class="mt-3 mb-2">Belum Ada Rental Aktif</h4>
                            <p class="text-muted mb-4">Anda belum memiliki pesanan yang sedang berlangsung</p>
                            <a href="index.php" class="btn" style="background: #360303; color: white;">
                                <i class="bi bi-plus-circle me-2"></i>
                                Booking Mobil Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
