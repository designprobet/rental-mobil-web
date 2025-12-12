<?php
/**
 * SOVEREIGN CAR RENTAL - Booking Detail Page
 * VERSION: 2.0
 */

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get pesanan ID
if (!isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit();
}

$pesanan_id = intval($_GET['id']);

// Verify pesanan belongs to user
$pesanan = get_pesanan_by_id($pesanan_id);
if (!$pesanan || $pesanan['user_id'] != $user_id) {
    header("Location: pesanan.php");
    exit();
}

// Get transaksi info
$transaksi = get_single_row("SELECT * FROM transaksi WHERE pesanan_id = $pesanan_id ORDER BY created_at DESC LIMIT 1");

// Get uploaded files
$uploads = get_uploaded_files($pesanan_id);

// Get peminjaman info if exists
$peminjaman = get_single_row("SELECT * FROM peminjaman WHERE pesanan_id = $pesanan_id");

// Get review if exists
$review = get_single_row("SELECT * FROM review WHERE pesanan_id = $pesanan_id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - <?php echo $pesanan['booking_id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
    
    <!-- ✅ SOVEREIGN UNIFIED THEME -->
    <link href="css/sovereign-theme.css" rel="stylesheet">
    
    <style>
        /* Page-specific styles only */
        .info-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1rem;
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 15px;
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
            background: var(--border-color);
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
            border-radius: var(--radius-full);
            background: var(--sovereign-primary);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--sovereign-primary);
        }
        
        .timeline-item.completed::before {
            background: var(--status-success);
            box-shadow: 0 0 0 2px var(--status-success);
        }
        
        .file-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition-normal);
        }
        
        .file-preview:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }
    </style>
</head>
<body>
    <!-- ✅ Navbar with Unified Theme -->
    <nav class="navbar navbar-expand-lg navbar-light sovereign-navbar">
        <div class="container">
            <a class="navbar-brand sovereign-logo" href="index.php">SOVEREIGN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="pesanan.php">Pesanan Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="riwayat.php">Riwayat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="profile.php">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_nama']; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Detail Booking</h3>
                <p class="text-muted mb-0">Booking ID: <strong><?php echo $pesanan['booking_id']; ?></strong></p>
            </div>
            <div>
                <!-- ✅ Updated Status Badge -->
                <span class="sovereign-badge sovereign-badge-<?php 
                    echo $pesanan['status'] == 'completed' ? 'success' : 
                         ($pesanan['status'] == 'ongoing' ? 'info' : 
                         ($pesanan['status'] == 'confirmed' ? 'primary' : 'warning')); 
                ?>">
                    <?php echo ucfirst($pesanan['status']); ?>
                </span>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Car Info -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-car-front me-2"></i>Informasi Mobil
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Mobil</div>
                            <div class="info-value">
                                <strong><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></strong><br>
                                <small class="text-muted"><?php echo $pesanan['plat_nomor']; ?></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Supir</div>
                            <div class="info-value">
                                <?php echo $pesanan['supir_nama'] ? $pesanan['supir_nama'] : '<span class="text-muted">Tanpa Supir</span>'; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Tanggal Rental</div>
                            <div class="info-value">
                                <?php echo format_tanggal($pesanan['tanggal_mulai'], 'd M Y H:i'); ?><br>
                                <small class="text-muted">s/d <?php echo format_tanggal($pesanan['tanggal_selesai'], 'd M Y H:i'); ?></small>
                                <br><span class="sovereign-badge sovereign-badge-info"><?php echo $pesanan['total_hari']; ?> hari</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Tipe Sewa</div>
                            <div class="info-value"><?php echo ucwords(str_replace('_', ' ', $pesanan['tipe_sewa'])); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Pricing Details -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-receipt-cutoff me-2"></i>Rincian Biaya
                    </div>
                    <table class="sovereign-table">
                        <tbody>
                            <tr>
                                <td>Harga Sewa (<?php echo $pesanan['total_hari']; ?> hari)</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['harga_sewa']); ?></td>
                            </tr>
                            <?php if ($pesanan['biaya_sopir'] > 0): ?>
                            <tr>
                                <td>Biaya Sopir</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['biaya_sopir']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($pesanan['biaya_antar'] > 0): ?>
                            <tr>
                                <td>Biaya Antar</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['biaya_antar']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($pesanan['diskon'] > 0): ?>
                            <tr class="text-success">
                                <td>Diskon</td>
                                <td class="text-end">- <?php echo format_rupiah($pesanan['diskon']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Deposit</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['deposit']); ?></td>
                            </tr>
                            <tr class="fw-bold" style="background: var(--sovereign-secondary);">
                                <td><strong>TOTAL</strong></td>
                                <td class="text-end" style="color: var(--sovereign-primary); font-size: 1.2rem;">
                                    <?php echo format_rupiah($pesanan['total_harga']); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Uploaded Files -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-paperclip me-2"></i>Dokumen
                    </div>
                    <?php 
                    $file_types = ['ktp' => 'KTP', 'sim' => 'SIM', 'bukti_bayar' => 'Bukti Bayar'];
                    foreach ($file_types as $type => $label):
                        $files = array_filter($uploads, function($u) use ($type) {
                            return $u['jenis_file'] == $type;
                        });
                    ?>
                        <div class="mb-3">
                            <strong><?php echo $label; ?>:</strong><br>
                            <?php if (count($files) > 0): ?>
                                <?php foreach ($files as $file): ?>
                                    <a href="uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
                                       target="_blank" class="d-inline-block mt-2">
                                        <?php if (in_array(pathinfo($file['filename'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                                            <img src="uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
                                                 class="file-preview" alt="<?php echo $label; ?>">
                                        <?php else: ?>
                                            <div class="file-preview d-flex align-items-center justify-content-center bg-light">
                                                <i class="bi bi-file-earmark-pdf" style="font-size: 3rem; color: #dc3545;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <br>
                                        <small class="text-muted"><?php echo format_file_size($file['ukuran_file']); ?></small>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">Belum diupload</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Payment Info -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-credit-card me-2"></i>Pembayaran
                    </div>
                    <?php if ($transaksi): ?>
                        <div class="info-label">Status Pembayaran</div>
                        <div class="mb-3">
                            <?php if ($transaksi['status_bayar'] == 'verified'): ?>
                                <span class="sovereign-badge sovereign-badge-success">✓ Verified</span>
                            <?php elseif ($transaksi['status_bayar'] == 'pending'): ?>
                                <span class="sovereign-badge sovereign-badge-warning">⏳ Pending</span>
                            <?php else: ?>
                                <span class="sovereign-badge sovereign-badge-danger">✗ Rejected</span>
                            <?php endif; ?>
                        </div>

                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">
                            <?php 
                            if ($transaksi['metode_pembayaran'] == 'bank_transfer') {
                                echo '<i class="bi bi-bank me-1"></i>Bank Transfer';
                                if ($transaksi['bank_tujuan']) {
                                    echo '<br><small>' . $transaksi['bank_tujuan'] . '</small>';
                                }
                            } else {
                                echo '<i class="bi bi-cash-stack me-1"></i>Cash (Office)';
                            }
                            ?>
                        </div>

                        <div class="info-label">Jumlah Dibayar</div>
                        <div class="info-value">
                            <strong><?php echo format_rupiah($transaksi['jumlah_dibayar']); ?></strong><br>
                            <small class="text-muted"><?php echo $transaksi['tipe_pembayaran'] == 'full' ? 'Full Payment' : 'Deposit'; ?></small>
                        </div>

                        <?php if ($transaksi['status_bayar'] == 'verified'): ?>
                            <!-- ✅ Download Invoice Button -->
                            <a href="download-invoice.php?id=<?php echo $pesanan_id; ?>" 
                               class="btn btn-sovereign w-100 mt-2">
                                <i class="bi bi-download me-1"></i>Download Invoice
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Belum ada transaksi pembayaran</p>
                        <!-- ✅ Upload Payment Button -->
                        <a href="payment.php?booking_id=<?php echo $pesanan['booking_id']; ?>" 
                           class="btn btn-sovereign w-100">
                            <i class="bi bi-upload me-1"></i>Upload Bukti Bayar
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </div>
                    <div class="d-grid gap-2">
                        <?php if ($pesanan['status'] == 'confirmed' || $pesanan['status'] == 'ongoing'): ?>
                            <a href="armada-tracking.php" class="btn btn-sovereign-light">
                                <i class="bi bi-geo-alt me-1"></i>Track Armada
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($pesanan['status'] == 'completed' && !$review): ?>
                            <a href="review.php?pesanan_id=<?php echo $pesanan_id; ?>" class="btn btn-sovereign-outline">
                                <i class="bi bi-star me-1"></i>Beri Review
                            </a>
                        <?php endif; ?>
                        
                        <a href="pesanan.php" class="btn btn-sovereign-outline">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="sovereign-card sovereign-shadow-md">
                    <div class="sovereign-card-header">
                        <i class="bi bi-clock-history me-2"></i>Timeline
                    </div>
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($pesanan['created_at'], 'd M Y H:i'); ?></div>
                            <div>Pesanan dibuat</div>
                        </div>
                        <?php if ($transaksi): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($transaksi['created_at'], 'd M Y H:i'); ?></div>
                            <div>Bukti pembayaran diupload</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($transaksi && $transaksi['verified_at']): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($transaksi['verified_at'], 'd M Y H:i'); ?></div>
                            <div>Pembayaran diverifikasi</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($peminjaman): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_ambil_aktual'], 'd M Y H:i'); ?></div>
                            <div>Mobil diambil</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($peminjaman && $peminjaman['tanggal_kembali_aktual']): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_kembali_aktual'], 'd M Y H:i'); ?></div>
                            <div>Mobil dikembalikan</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($review): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($review['created_at'], 'd M Y H:i'); ?></div>
                            <div>Review diberikan (<?php echo $review['rating']; ?> ⭐)</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
ENDOFFILE
cat /mnt/user-data/outputs/booking-detail-FIXED.php
Output

<?php
/**
 * SOVEREIGN CAR RENTAL - Booking Detail Page
 * Detail informasi pesanan untuk user
 * VERSION: 2.0 - Updated with Unified UI Theme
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

// Get pesanan ID
if (!isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit();
}

$pesanan_id = intval($_GET['id']);

// Verify pesanan belongs to user
$pesanan = get_pesanan_by_id($pesanan_id);
if (!$pesanan || $pesanan['user_id'] != $user_id) {
    header("Location: pesanan.php");
    exit();
}

// Get transaksi info
$transaksi = get_single_row("SELECT * FROM transaksi WHERE pesanan_id = $pesanan_id ORDER BY created_at DESC LIMIT 1");

// Get uploaded files
$uploads = get_uploaded_files($pesanan_id);

// Get peminjaman info if exists
$peminjaman = get_single_row("SELECT * FROM peminjaman WHERE pesanan_id = $pesanan_id");

// Get review if exists
$review = get_single_row("SELECT * FROM review WHERE pesanan_id = $pesanan_id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - <?php echo $pesanan['booking_id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
    
    <!-- ✅ SOVEREIGN UNIFIED THEME -->
    <link href="css/sovereign-theme.css" rel="stylesheet">
    
    <style>
        /* Page-specific styles only */
        .info-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1rem;
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 15px;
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
            background: var(--border-color);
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
            border-radius: var(--radius-full);
            background: var(--sovereign-primary);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--sovereign-primary);
        }
        
        .timeline-item.completed::before {
            background: var(--status-success);
            box-shadow: 0 0 0 2px var(--status-success);
        }
        
        .file-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition-normal);
        }
        
        .file-preview:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }
    </style>
</head>
<body>
    <!-- ✅ Navbar with Unified Theme -->
    <nav class="navbar navbar-expand-lg navbar-light sovereign-navbar">
        <div class="container">
            <a class="navbar-brand sovereign-logo" href="index.php">SOVEREIGN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="pesanan.php">Pesanan Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="riwayat.php">Riwayat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="profile.php">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_nama']; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item text-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Detail Booking</h3>
                <p class="text-muted mb-0">Booking ID: <strong><?php echo $pesanan['booking_id']; ?></strong></p>
            </div>
            <div>
                <!-- ✅ Updated Status Badge -->
                <span class="sovereign-badge sovereign-badge-<?php 
                    echo $pesanan['status'] == 'completed' ? 'success' : 
                         ($pesanan['status'] == 'ongoing' ? 'info' : 
                         ($pesanan['status'] == 'confirmed' ? 'primary' : 'warning')); 
                ?>">
                    <?php echo ucfirst($pesanan['status']); ?>
                </span>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Car Info -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-car-front me-2"></i>Informasi Mobil
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Mobil</div>
                            <div class="info-value">
                                <strong><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></strong><br>
                                <small class="text-muted"><?php echo $pesanan['plat_nomor']; ?></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Supir</div>
                            <div class="info-value">
                                <?php echo $pesanan['supir_nama'] ? $pesanan['supir_nama'] : '<span class="text-muted">Tanpa Supir</span>'; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Tanggal Rental</div>
                            <div class="info-value">
                                <?php echo format_tanggal($pesanan['tanggal_mulai'], 'd M Y H:i'); ?><br>
                                <small class="text-muted">s/d <?php echo format_tanggal($pesanan['tanggal_selesai'], 'd M Y H:i'); ?></small>
                                <br><span class="sovereign-badge sovereign-badge-info"><?php echo $pesanan['total_hari']; ?> hari</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Tipe Sewa</div>
                            <div class="info-value"><?php echo ucwords(str_replace('_', ' ', $pesanan['tipe_sewa'])); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Pricing Details -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-receipt-cutoff me-2"></i>Rincian Biaya
                    </div>
                    <table class="sovereign-table">
                        <tbody>
                            <tr>
                                <td>Harga Sewa (<?php echo $pesanan['total_hari']; ?> hari)</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['harga_sewa']); ?></td>
                            </tr>
                            <?php if ($pesanan['biaya_sopir'] > 0): ?>
                            <tr>
                                <td>Biaya Sopir</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['biaya_sopir']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($pesanan['biaya_antar'] > 0): ?>
                            <tr>
                                <td>Biaya Antar</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['biaya_antar']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($pesanan['diskon'] > 0): ?>
                            <tr class="text-success">
                                <td>Diskon</td>
                                <td class="text-end">- <?php echo format_rupiah($pesanan['diskon']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Deposit</td>
                                <td class="text-end"><?php echo format_rupiah($pesanan['deposit']); ?></td>
                            </tr>
                            <tr class="fw-bold" style="background: var(--sovereign-secondary);">
                                <td><strong>TOTAL</strong></td>
                                <td class="text-end" style="color: var(--sovereign-primary); font-size: 1.2rem;">
                                    <?php echo format_rupiah($pesanan['total_harga']); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Uploaded Files -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-paperclip me-2"></i>Dokumen
                    </div>
                    <?php 
                    $file_types = ['ktp' => 'KTP', 'sim' => 'SIM', 'bukti_bayar' => 'Bukti Bayar'];
                    foreach ($file_types as $type => $label):
                        $files = array_filter($uploads, function($u) use ($type) {
                            return $u['jenis_file'] == $type;
                        });
                    ?>
                        <div class="mb-3">
                            <strong><?php echo $label; ?>:</strong><br>
                            <?php if (count($files) > 0): ?>
                                <?php foreach ($files as $file): ?>
                                    <a href="uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
                                       target="_blank" class="d-inline-block mt-2">
                                        <?php if (in_array(pathinfo($file['filename'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                                            <img src="uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
                                                 class="file-preview" alt="<?php echo $label; ?>">
                                        <?php else: ?>
                                            <div class="file-preview d-flex align-items-center justify-content-center bg-light">
                                                <i class="bi bi-file-earmark-pdf" style="font-size: 3rem; color: #dc3545;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <br>
                                        <small class="text-muted"><?php echo format_file_size($file['ukuran_file']); ?></small>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">Belum diupload</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Payment Info -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-credit-card me-2"></i>Pembayaran
                    </div>
                    <?php if ($transaksi): ?>
                        <div class="info-label">Status Pembayaran</div>
                        <div class="mb-3">
                            <?php if ($transaksi['status_bayar'] == 'verified'): ?>
                                <span class="sovereign-badge sovereign-badge-success">✓ Verified</span>
                            <?php elseif ($transaksi['status_bayar'] == 'pending'): ?>
                                <span class="sovereign-badge sovereign-badge-warning">⏳ Pending</span>
                            <?php else: ?>
                                <span class="sovereign-badge sovereign-badge-danger">✗ Rejected</span>
                            <?php endif; ?>
                        </div>

                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">
                            <?php 
                            if ($transaksi['metode_pembayaran'] == 'bank_transfer') {
                                echo '<i class="bi bi-bank me-1"></i>Bank Transfer';
                                if ($transaksi['bank_tujuan']) {
                                    echo '<br><small>' . $transaksi['bank_tujuan'] . '</small>';
                                }
                            } else {
                                echo '<i class="bi bi-cash-stack me-1"></i>Cash (Office)';
                            }
                            ?>
                        </div>

                        <div class="info-label">Jumlah Dibayar</div>
                        <div class="info-value">
                            <strong><?php echo format_rupiah($transaksi['jumlah_dibayar']); ?></strong><br>
                            <small class="text-muted"><?php echo $transaksi['tipe_pembayaran'] == 'full' ? 'Full Payment' : 'Deposit'; ?></small>
                        </div>

                        <?php if ($transaksi['status_bayar'] == 'verified'): ?>
                            <!-- ✅ Download Invoice Button -->
                            <a href="download-invoice.php?id=<?php echo $pesanan_id; ?>" 
                               class="btn btn-sovereign w-100 mt-2">
                                <i class="bi bi-download me-1"></i>Download Invoice
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Belum ada transaksi pembayaran</p>
                        <!-- ✅ Upload Payment Button -->
                        <a href="payment.php?booking_id=<?php echo $pesanan['booking_id']; ?>" 
                           class="btn btn-sovereign w-100">
                            <i class="bi bi-upload me-1"></i>Upload Bukti Bayar
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="sovereign-card sovereign-shadow-md mb-3">
                    <div class="sovereign-card-header">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </div>
                    <div class="d-grid gap-2">
                        <?php if ($pesanan['status'] == 'confirmed' || $pesanan['status'] == 'ongoing'): ?>
                            <a href="armada-tracking.php" class="btn btn-sovereign-light">
                                <i class="bi bi-geo-alt me-1"></i>Track Armada
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($pesanan['status'] == 'completed' && !$review): ?>
                            <a href="review.php?pesanan_id=<?php echo $pesanan_id; ?>" class="btn btn-sovereign-outline">
                                <i class="bi bi-star me-1"></i>Beri Review
                            </a>
                        <?php endif; ?>
                        
                        <a href="pesanan.php" class="btn btn-sovereign-outline">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="sovereign-card sovereign-shadow-md">
                    <div class="sovereign-card-header">
                        <i class="bi bi-clock-history me-2"></i>Timeline
                    </div>
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($pesanan['created_at'], 'd M Y H:i'); ?></div>
                            <div>Pesanan dibuat</div>
                        </div>
                        <?php if ($transaksi): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($transaksi['created_at'], 'd M Y H:i'); ?></div>
                            <div>Bukti pembayaran diupload</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($transaksi && $transaksi['verified_at']): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($transaksi['verified_at'], 'd M Y H:i'); ?></div>
                            <div>Pembayaran diverifikasi</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($peminjaman): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_ambil_aktual'], 'd M Y H:i'); ?></div>
                            <div>Mobil diambil</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($peminjaman && $peminjaman['tanggal_kembali_aktual']): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_kembali_aktual'], 'd M Y H:i'); ?></div>
                            <div>Mobil dikembalikan</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($review): ?>
                        <div class="timeline-item completed">
                            <div class="small text-muted"><?php echo format_tanggal($review['created_at'], 'd M Y H:i'); ?></div>
                            <div>Review diberikan (<?php echo $review['rating']; ?> ⭐)</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>