<?php
session_start();
require_once 'koneksi.php';
require_once 'functions.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get pesanan ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: pesanan.php");
    exit();
}

$pesanan_id = intval($_GET['id']);

// Get pesanan details
$pesanan = get_pesanan_by_id($pesanan_id);

// Debug: Check if query returns data
if (!$pesanan) {
    die("Error: Pesanan dengan ID $pesanan_id tidak ditemukan!");
}

// Security: Check if pesanan belongs to current user
if ($pesanan['user_id'] != $user_id) {
    die("Error: Anda tidak memiliki akses ke pesanan ini!");
}

// Get uploaded files
$uploads = get_uploaded_files($pesanan_id);

// Get peminjaman details (if exists)
$peminjaman = get_single_row("SELECT * FROM peminjaman WHERE pesanan_id = $pesanan_id");

// Get review (if exists)
$review = get_single_row("SELECT * FROM review WHERE pesanan_id = $pesanan_id");

// Status badge colors
$status_colors = [
    'pending' => 'warning',
    'confirmed' => 'info',
    'ongoing' => 'primary',
    'completed' => 'success',
    'cancelled' => 'danger'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Pesanan - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .detail-container {
      padding-top: 100px;
      padding-bottom: 50px;
    }

    .detail-header {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      color: white;
      padding: 40px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 5px 20px rgba(54, 3, 3, 0.2);
    }

    .booking-id-large {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .booking-date {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .detail-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 20px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .card-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #f0f0f0;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #f0f0f0;
    }

    .info-row:last-child {
      border-bottom: none;
    }

    .info-label {
      color: #666;
      font-weight: 600;
    }

    .info-value {
      color: #333;
      font-weight: 500;
      text-align: right;
    }

    .car-image-large {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .price-breakdown {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 10px;
    }

    .price-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 0.95rem;
    }

    .price-total {
      display: flex;
      justify-content: space-between;
      padding-top: 15px;
      margin-top: 15px;
      border-top: 2px solid #ddd;
      font-size: 1.3rem;
      font-weight: 700;
      color: #dc3545;
    }

    .upload-preview {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid #ddd;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .upload-preview:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .pdf-icon {
      width: 150px;
      height: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f8f9fa;
      border-radius: 10px;
      border: 2px solid #ddd;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .pdf-icon:hover {
      background-color: #e9ecef;
      transform: scale(1.05);
    }

    .timeline {
      position: relative;
      padding-left: 30px;
    }

    .timeline::before {
      content: '';
      position: absolute;
      left: 10px;
      top: 0;
      bottom: 0;
      width: 2px;
      background-color: #ddd;
    }

    .timeline-item {
      position: relative;
      margin-bottom: 20px;
      padding-left: 20px;
    }

    .timeline-item::before {
      content: '';
      position: absolute;
      left: -24px;
      top: 5px;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: #360303;
      border: 3px solid white;
      box-shadow: 0 0 0 2px #360303;
    }

    .timeline-time {
      font-size: 0.85rem;
      color: #999;
      margin-bottom: 5px;
    }

    .timeline-content {
      font-weight: 600;
      color: #333;
    }

    .btn-back {
      background-color: #6c757d;
      color: white;
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-back:hover {
      background-color: #5a6268;
      color: white;
      transform: translateY(-2px);
    }

    .btn-print {
      background-color: #360303;
      color: white;
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-print:hover {
      background-color: #6a0b0b;
      transform: translateY(-2px);
    }

    .star-rating {
      color: #ffc107;
      font-size: 1.2rem;
    }

    @media print {
      .no-print {
        display: none !important;
      }
      .detail-container {
        padding-top: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <?php include 'navbar.php'; ?>
  </div>

  <div class="container detail-container">
    <!-- Header -->
    <div class="detail-header">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="booking-id-large"><?php echo $pesanan['booking_id']; ?></div>
          <div class="booking-date">
            <i class="bi bi-calendar3 me-2"></i>
            Dibuat pada <?php echo format_tanggal($pesanan['created_at'], 'd F Y, H:i'); ?> WIB
          </div>
        </div>
        <span class="badge bg-<?php echo $status_colors[$pesanan['status']]; ?>" style="font-size: 1.1rem; padding: 12px 20px;">
          <?php 
            $status_text = [
              'pending' => 'Menunggu',
              'confirmed' => 'Dikonfirmasi',
              'ongoing' => 'Berlangsung',
              'completed' => 'Selesai',
              'cancelled' => 'Dibatalkan'
            ];
            echo $status_text[$pesanan['status']];
          ?>
        </span>
      </div>
    </div>

    <div class="row">
      <!-- Left Column -->
      <div class="col-lg-8">
        <!-- Customer Info -->
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-person-circle me-2"></i>Informasi Penyewa</h5>
          <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-value"><?php echo $pesanan['user_nama']; ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value"><?php echo $pesanan['user_email']; ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Telepon</span>
            <span class="info-value"><?php echo $pesanan['user_phone']; ?></span>
          </div>
          <?php if (!empty($pesanan['user_alamat'])): ?>
          <div class="info-row">
            <span class="info-label">Alamat</span>
            <span class="info-value"><?php echo $pesanan['user_alamat']; ?></span>
          </div>
          <?php endif; ?>
        </div>

        <!-- Rental Info -->
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-car-front me-2"></i>Informasi Rental</h5>
          <div class="info-row">
            <span class="info-label">Mobil</span>
            <span class="info-value"><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Plat Nomor</span>
            <span class="info-value"><?php echo $pesanan['plat_nomor']; ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Layanan</span>
            <span class="info-value">
              <?php 
                echo $pesanan['layanan'] == 'driver' ? 'Dengan Supir' : 'Tanpa Supir';
                if ($pesanan['layanan'] == 'driver' && $pesanan['supir_nama']) {
                  echo ' (' . $pesanan['supir_nama'] . ')';
                }
              ?>
            </span>
          </div>
          <div class="info-row">
            <span class="info-label">Tanggal Mulai</span>
            <span class="info-value"><?php echo format_tanggal($pesanan['tanggal_mulai'], 'd F Y'); ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Tanggal Selesai</span>
            <span class="info-value"><?php echo format_tanggal($pesanan['tanggal_selesai'], 'd F Y'); ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Durasi</span>
            <span class="info-value"><?php echo $pesanan['total_hari']; ?> Hari</span>
          </div>
          <div class="info-row">
            <span class="info-label">Lokasi Pengambilan</span>
            <span class="info-value">
              <?php echo $pesanan['lokasi_pengambilan'] == 'office' ? 'Ambil di Office' : 'Antar ke Lokasi'; ?>
            </span>
          </div>
          <div class="info-row">
            <span class="info-label">Tipe Sewa</span>
            <span class="info-value"><?php echo ucfirst($pesanan['tipe_sewa']); ?></span>
          </div>
          <?php if (!empty($pesanan['request_khusus'])): ?>
          <div class="info-row">
            <span class="info-label">Request Khusus</span>
            <span class="info-value"><?php echo $pesanan['request_khusus']; ?></span>
          </div>
          <?php endif; ?>
        </div>

        <!-- Payment Info -->
        <?php if ($pesanan['transaksi_id']): ?>
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-credit-card me-2"></i>Informasi Pembayaran</h5>
          <div class="info-row">
            <span class="info-label">Status Pembayaran</span>
            <span class="info-value">
              <span class="badge bg-<?php echo $pesanan['status_bayar'] == 'verified' ? 'success' : ($pesanan['status_bayar'] == 'rejected' ? 'danger' : 'warning'); ?>">
                <?php 
                  $payment_status = [
                    'pending' => 'Menunggu Verifikasi',
                    'verified' => 'Terverifikasi',
                    'rejected' => 'Ditolak'
                  ];
                  echo $payment_status[$pesanan['status_bayar']];
                ?>
              </span>
            </span>
          </div>
          <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-value"><?php echo $pesanan['metode_pembayaran'] == 'transfer' ? 'Transfer Bank' : 'Cash di Office'; ?></span>
          </div>
          <?php if ($pesanan['bank_tujuan']): ?>
          <div class="info-row">
            <span class="info-label">Bank Tujuan</span>
            <span class="info-value"><?php echo strtoupper($pesanan['bank_tujuan']); ?></span>
          </div>
          <?php endif; ?>
          <div class="info-row">
            <span class="info-label">Jumlah Dibayar</span>
            <span class="info-value"><?php echo format_rupiah($pesanan['jumlah_dibayar']); ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Tipe Pembayaran</span>
            <span class="info-value"><?php echo $pesanan['tipe_pembayaran'] == 'deposit' ? 'Deposit' : 'Pembayaran Penuh'; ?></span>
          </div>
          <?php if ($pesanan['verified_at']): ?>
          <div class="info-row">
            <span class="info-label">Diverifikasi Pada</span>
            <span class="info-value">
              <?php echo format_tanggal($pesanan['verified_at'], 'd F Y, H:i'); ?> WIB
              <?php if ($pesanan['verified_by_nama']): ?>
                <br><small>oleh <?php echo $pesanan['verified_by_nama']; ?></small>
              <?php endif; ?>
            </span>
          </div>
          <?php endif; ?>
          <?php if ($pesanan['catatan_admin']): ?>
          <div class="info-row">
            <span class="info-label">Catatan Admin</span>
            <span class="info-value"><?php echo $pesanan['catatan_admin']; ?></span>
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Uploaded Documents -->
        <?php if (count($uploads) > 0): ?>
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-file-earmark-text me-2"></i>Dokumen Terupload</h5>
          <div class="row">
            <?php foreach ($uploads as $upload): ?>
              <div class="col-md-4 mb-3">
                <div class="text-center">
                  <p class="mb-2 fw-bold"><?php echo strtoupper($upload['jenis_file']); ?></p>
                  <?php if (strpos($upload['filename'], '.pdf') !== false): ?>
                    <a href="<?php echo $upload['filepath']; ?>" target="_blank">
                      <div class="pdf-icon">
                        <i class="bi bi-file-pdf" style="font-size: 4rem; color: #dc3545;"></i>
                      </div>
                    </a>
                  <?php else: ?>
                    <a href="<?php echo $upload['filepath']; ?>" target="_blank">
                      <img src="<?php echo $upload['filepath']; ?>" 
                           class="upload-preview" 
                           alt="<?php echo $upload['jenis_file']; ?>"
                           onerror="this.parentElement.innerHTML='<div class=\'pdf-icon\'><i class=\'bi bi-file-image\' style=\'font-size: 4rem; color: #666;\'></i></div>'">
                    </a>
                  <?php endif; ?>
                  <small class="text-muted d-block mt-2"><?php echo format_file_size($upload['ukuran_file']); ?></small>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Peminjaman Details -->
        <?php if ($peminjaman): ?>
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-clock-history me-2"></i>Detail Peminjaman</h5>
          <?php if ($peminjaman['tanggal_ambil']): ?>
          <div class="info-row">
            <span class="info-label">Tanggal Ambil</span>
            <span class="info-value"><?php echo format_tanggal($peminjaman['tanggal_ambil'], 'd F Y, H:i'); ?> WIB</span>
          </div>
          <div class="info-row">
            <span class="info-label">KM Awal</span>
            <span class="info-value"><?php echo number_format($peminjaman['km_awal']); ?> km</span>
          </div>
          <?php endif; ?>
          
          <?php if ($peminjaman['tanggal_kembali']): ?>
          <div class="info-row">
            <span class="info-label">Tanggal Kembali</span>
            <span class="info-value"><?php echo format_tanggal($peminjaman['tanggal_kembali'], 'd F Y, H:i'); ?> WIB</span>
          </div>
          <div class="info-row">
            <span class="info-label">KM Akhir</span>
            <span class="info-value"><?php echo number_format($peminjaman['km_akhir']); ?> km</span>
          </div>
          <div class="info-row">
            <span class="info-label">Total Jarak</span>
            <span class="info-value"><?php echo number_format($peminjaman['km_akhir'] - $peminjaman['km_awal']); ?> km</span>
          </div>
          <?php endif; ?>
          
          <?php if ($peminjaman['denda'] > 0): ?>
          <div class="info-row">
            <span class="info-label text-danger">Denda</span>
            <span class="info-value text-danger fw-bold"><?php echo format_rupiah($peminjaman['denda']); ?></span>
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Review -->
        <?php if ($review): ?>
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-star-fill me-2"></i>Review Anda</h5>
          <div class="star-rating mb-3">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>"></i>
            <?php endfor; ?>
            <span class="ms-2 text-muted">(<?php echo $review['rating']; ?>/5)</span>
          </div>
          <p class="mb-2"><?php echo $review['komentar']; ?></p>
          <small class="text-muted">
            <i class="bi bi-clock me-1"></i>
            <?php echo format_tanggal($review['created_at'], 'd F Y, H:i'); ?> WIB
          </small>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="no-print mb-4">
          <a href="pesanan.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i>Kembali
          </a>
          <button onclick="window.print()" class="btn-print ms-2">
            <i class="bi bi-printer me-2"></i>Cetak Invoice
          </button>
        </div>
      </div>

      <!-- Right Column -->
      <div class="col-lg-4">
        <!-- Car Photo -->
        <div class="detail-card">
          <img src="Picture/<?php echo $pesanan['mobil_foto']; ?>" 
               class="car-image-large" 
               alt="<?php echo $pesanan['nama_mobil']; ?>"
               onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
        </div>

        <!-- Price Breakdown -->
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-calculator me-2"></i>Rincian Harga</h5>
          <div class="price-breakdown">
            <div class="price-row">
              <span>Harga Sewa (<?php echo $pesanan['total_hari']; ?> hari)</span>
              <span><?php echo format_rupiah($pesanan['harga_sewa']); ?></span>
            </div>
            <?php if ($pesanan['biaya_sopir'] > 0): ?>
            <div class="price-row">
              <span>Biaya Supir</span>
              <span><?php echo format_rupiah($pesanan['biaya_sopir']); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($pesanan['biaya_antar'] > 0): ?>
            <div class="price-row">
              <span>Biaya Antar</span>
              <span><?php echo format_rupiah($pesanan['biaya_antar']); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($pesanan['biaya_overtime'] > 0): ?>
            <div class="price-row">
              <span>Biaya Overtime</span>
              <span><?php echo format_rupiah($pesanan['biaya_overtime']); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($pesanan['diskon'] > 0): ?>
            <div class="price-row text-success">
              <span>Diskon</span>
              <span>-<?php echo format_rupiah($pesanan['diskon']); ?></span>
            </div>
            <?php endif; ?>
            <div class="price-row">
              <span>Deposit</span>
              <span><?php echo format_rupiah($pesanan['deposit']); ?></span>
            </div>
            <div class="price-total">
              <span>Total</span>
              <span><?php echo format_rupiah($pesanan['total_harga']); ?></span>
            </div>
          </div>
        </div>

        <!-- Timeline -->
        <div class="detail-card">
          <h5 class="card-title"><i class="bi bi-clock-history me-2"></i>Timeline</h5>
          <div class="timeline">
            <div class="timeline-item">
              <div class="timeline-time"><?php echo format_tanggal($pesanan['created_at'], 'd M Y, H:i'); ?></div>
              <div class="timeline-content">Pesanan dibuat</div>
            </div>
            
            <?php if ($pesanan['status_bayar'] == 'verified'): ?>
            <div class="timeline-item">
              <div class="timeline-time"><?php echo format_tanggal($pesanan['verified_at'], 'd M Y, H:i'); ?></div>
              <div class="timeline-content">Pembayaran diverifikasi</div>
            </div>
            <?php endif; ?>
            
            <?php if ($peminjaman && $peminjaman['tanggal_ambil']): ?>
            <div class="timeline-item">
              <div class="timeline-time"><?php echo format_tanggal($peminjaman['tanggal_ambil'], 'd M Y, H:i'); ?></div>
              <div class="timeline-content">Mobil diambil</div>
            </div>
            <?php endif; ?>
            
            <?php if ($peminjaman && $peminjaman['tanggal_kembali']): ?>
            <div class="timeline-item">
              <div class="timeline-time"><?php echo format_tanggal($peminjaman['tanggal_kembali'], 'd M Y, H:i'); ?></div>
              <div class="timeline-content">Mobil dikembalikan</div>
            </div>
            <?php endif; ?>
            
            <?php if ($review): ?>
            <div class="timeline-item">
              <div class="timeline-time"><?php echo format_tanggal($review['created_at'], 'd M Y, H:i'); ?></div>
              <div class="timeline-content">Review diberikan</div>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="no-print">
    <?php include 'footer.php'; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>