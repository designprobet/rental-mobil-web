<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/upload_handler.php';
require_once __DIR__ . '/../../includes/admin_auth.php';


require_admin_login();
check_session_timeout();

$success = '';
$error = '';

// Get pesanan ID
if (!isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit();
}

$pesanan_id = intval($_GET['id']);
$pesanan = get_pesanan_by_id($pesanan_id);

if (!$pesanan) {
    header("Location: pesanan.php");
    exit();
}

// Get transaksi
$transaksi = get_single_row("SELECT t.*, k.nama as verified_by_nama FROM transaksi t LEFT JOIN karyawan k ON t.verified_by = k.id WHERE t.pesanan_id = $pesanan_id");

// Get peminjaman
$peminjaman = get_single_row("SELECT * FROM peminjaman WHERE pesanan_id = $pesanan_id");

// Get uploaded files
$uploads = get_uploaded_files($pesanan_id);

// Get review
$review = get_single_row("SELECT * FROM review WHERE pesanan_id = $pesanan_id");

// Handle status update
if (isset($_POST['update_status'])) {
    $new_status = clean_input($_POST['new_status']);
    if (update_pesanan_status($pesanan_id, $new_status)) {
        $success = 'Status pesanan berhasil diupdate!';
        $pesanan['status'] = $new_status;
    } else {
        $error = 'Gagal mengupdate status!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesanan <?php echo $pesanan['booking_id']; ?> - Sovereign Administrator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      width: 230px; background-color: #360303; position: fixed;
      top: 0; left: 0; height: 100%; color: white; padding-top: 20px;
      display: flex; flex-direction: column; justify-content: space-between;
      transition: transform 0.3s ease; z-index: 1000;
    }
    .sidebar a { 
      color: white; padding: 10px 20px; text-decoration: none; 
      display: block; transition: all 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active { 
      background-color: white; color: #360303; 
      border-radius: 20px; margin: 5px 10px; padding: 10px 15px; 
    }
    .sidebar.collapsed { transform: translateX(-240px); }
    .content { 
      margin-left: 240px; padding: 20px; 
      transition: margin-left 0.3s ease; 
    }
    .content.expanded { margin-left: 0; }
    .navbar { 
      background-color: #fff; border-bottom: 1px solid #ddd; 
      transition: margin-left 0.3s ease; 
    }
    .navbar.expanded { margin-left: 0 !important; }
    .btn-maroon { background-color: #360303; color: white; }
    .btn-maroon:hover { background-color: #6a0b0b; color: white; }
    .info-card { 
      border-left: 4px solid #360303; 
      background: white;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .info-label {
      font-weight: 600;
      color: #666;
      font-size: 0.85rem;
      margin-bottom: 5px;
    }
    .info-value {
      font-size: 1.1rem;
      color: #333;
      margin-bottom: 15px;
    }
    .timeline {
      position: relative;
      padding-left: 40px;
    }
    .timeline-item {
      position: relative;
      padding-bottom: 20px;
    }
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -28px;
      top: 0;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #360303;
      border: 3px solid white;
      box-shadow: 0 0 0 2px #360303;
    }
    .timeline-item::after {
      content: '';
      position: absolute;
      left: -23px;
      top: 12px;
      width: 2px;
      height: calc(100% + 8px);
      background: #ddd;
    }
    .timeline-item:last-child::after {
      display: none;
    }
    .status-badge {
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      display: inline-block;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-confirmed { background: #d1ecf1; color: #0c5460; }
    .status-ongoing { background: #cfe2ff; color: #084298; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .file-preview {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .file-preview:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div>
      <h5 class="text-center mb-4 fw-bold" style="font-family: 'Emblema One', cursive;">
        <span style="font-size: 2rem;">Sovereign</span><br>
        <span style="font-size: 1rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Administrator</span>
      </h5>
      <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a href="mobil.php"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
      <a href="fasilitas.php"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
      <a href="pesanan.php" class="active"><i class="bi bi-receipt me-2"></i>Pesanan</a>
      <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
      <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
      <a href="karyawan.php"><i class="bi bi-people me-2"></i>Karyawan</a>
    </div>
    <div class="p-3">
      <a href="logout.php" class="btn btn-outline-light btn-sm w-100">
        <i class="bi bi-box-arrow-left me-1"></i>Logout
      </a>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top bg-white border-bottom" style="margin-left:240px;" id="navbar">
    <div class="container-fluid">
      <button class="btn btn-outline-secondary me-2" id="toggleSidebarBtn">
        <i class="bi bi-list"></i>
      </button>
      <a href="pesanan.php" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
      </a>
      <div class="ms-auto dropdown me-3">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['admin_nama']; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-lines-fill me-2"></i>Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="content mt-5 pt-3" id="mainContent">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold mb-1">Detail Pesanan</h3>
        <p class="text-muted mb-0">Booking ID: <strong><?php echo $pesanan['booking_id']; ?></strong></p>
      </div>
      <div>
        <span class="status-badge status-<?php echo $pesanan['status']; ?>">
          <?php echo ucfirst($pesanan['status']); ?>
        </span>
      </div>
    </div>

    <!-- Alert Messages -->
    <?php if ($success): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="row">
      <!-- Left Column -->
      <div class="col-lg-8">
        <!-- Customer Info -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-person-circle me-2"></i>Informasi Customer
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="info-label">Nama Lengkap</div>
                <div class="info-value"><?php echo $pesanan['user_nama']; ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo $pesanan['user_email']; ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">No. Telepon</div>
                <div class="info-value"><?php echo $pesanan['user_phone'] ?: '-'; ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Alamat</div>
                <div class="info-value"><?php echo $pesanan['user_alamat'] ?: '-'; ?></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Mobil & Rental Info -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-car-front me-2"></i>Informasi Rental
          </div>
          <div class="card-body">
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
                  <br><span class="badge bg-info"><?php echo $pesanan['total_hari']; ?> hari</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Tipe Sewa</div>
                <div class="info-value"><?php echo ucwords(str_replace('_', ' ', $pesanan['tipe_sewa'])); ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Layanan</div>
                <div class="info-value">
                  <?php echo $pesanan['layanan'] == 'driver' ? 'Dengan Supir' : 'Basic (Tanpa Supir)'; ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Lokasi Pengambilan</div>
                <div class="info-value">
                  <?php echo $pesanan['lokasi_pengambilan'] == 'deliver' ? '📍 Antar ke Lokasi' : '🏢 Ambil di Office'; ?>
                </div>
              </div>
            </div>
            <?php if ($pesanan['request_khusus']): ?>
              <div class="alert alert-info mt-3 mb-0">
                <strong>Request Khusus:</strong><br>
                <?php echo nl2br($pesanan['request_khusus']); ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Pricing Details -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-receipt-cutoff me-2"></i>Rincian Biaya
          </div>
          <div class="card-body">
            <table class="table table-sm mb-0">
              <tr>
                <td>Harga Sewa (<?php echo $pesanan['total_hari']; ?> hari × <?php echo format_rupiah($pesanan['harga_sewa'] / $pesanan['total_hari']); ?>)</td>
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
              <?php if ($pesanan['biaya_overtime'] > 0): ?>
              <tr>
                <td>Biaya Overtime</td>
                <td class="text-end"><?php echo format_rupiah($pesanan['biaya_overtime']); ?></td>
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
              <tr class="fw-bold border-top">
                <td><strong>TOTAL</strong></td>
                <td class="text-end" style="color: #360303; font-size: 1.2rem;">
                  <?php echo format_rupiah($pesanan['total_harga']); ?>
                </td>
              </tr>
            </table>
          </div>
        </div>

        <!-- Peminjaman Info (if exists) -->
        <?php if ($peminjaman): ?>
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-clock-history me-2"></i>Informasi Peminjaman
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="info-label">Tanggal Ambil (Aktual)</div>
                <div class="info-value"><?php echo format_tanggal($peminjaman['tanggal_ambil_aktual'], 'd M Y H:i'); ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Tanggal Kembali (Aktual)</div>
                <div class="info-value">
                  <?php echo $peminjaman['tanggal_kembali_aktual'] ? format_tanggal($peminjaman['tanggal_kembali_aktual'], 'd M Y H:i') : '<span class="badge bg-warning text-dark">Belum Kembali</span>'; ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Kilometer</div>
                <div class="info-value">
                  <?php echo number_format($peminjaman['km_awal']); ?> KM
                  <?php if ($peminjaman['km_akhir']): ?>
                    → <?php echo number_format($peminjaman['km_akhir']); ?> KM
                    <br><small class="text-muted">(Total: <?php echo number_format($peminjaman['km_akhir'] - $peminjaman['km_awal']); ?> KM)</small>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Denda</div>
                <div class="info-value">
                  <?php echo $peminjaman['denda'] > 0 ? '<span class="text-danger fw-bold">' . format_rupiah($peminjaman['denda']) . '</span>' : '-'; ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Kondisi Saat Ambil</div>
                <div class="info-value"><?php echo $peminjaman['kondisi_saat_ambil']; ?></div>
              </div>
              <div class="col-md-6">
                <div class="info-label">Kondisi Saat Kembali</div>
                <div class="info-value"><?php echo $peminjaman['kondisi_saat_kembali'] ?: '-'; ?></div>
              </div>
            </div>
            <?php if ($peminjaman['catatan']): ?>
              <div class="alert alert-secondary mt-2 mb-0">
                <strong>Catatan:</strong> <?php echo $peminjaman['catatan']; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Review (if exists) -->
        <?php if ($review): ?>
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-star-fill me-2"></i>Review Customer
          </div>
          <div class="card-body">
            <div class="mb-2">
              <strong>Rating:</strong> 
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>" style="color: #ffc107;"></i>
              <?php endfor; ?>
              (<?php echo $review['rating']; ?>/5)
            </div>
            <div>
              <strong>Komentar:</strong><br>
              <?php echo nl2br($review['komentar']); ?>
            </div>
            <small class="text-muted">
              <i class="bi bi-calendar3 me-1"></i>
              <?php echo format_tanggal($review['created_at'], 'd M Y H:i'); ?>
            </small>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Right Column -->
      <div class="col-lg-4">
        <!-- Payment Info -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-credit-card me-2"></i>Informasi Pembayaran
          </div>
          <div class="card-body">
            <?php if ($transaksi): ?>
              <div class="info-label">Status Pembayaran</div>
              <div class="mb-3">
                <?php if ($transaksi['status_bayar'] == 'verified'): ?>
                  <span class="badge bg-success">✓ Verified</span>
                <?php elseif ($transaksi['status_bayar'] == 'pending'): ?>
                  <span class="badge bg-warning text-dark">⏳ Pending</span>
                <?php else: ?>
                  <span class="badge bg-danger">✗ Rejected</span>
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

              <?php if ($transaksi['verified_by_nama']): ?>
              <div class="info-label">Verified By</div>
              <div class="info-value">
                <?php echo $transaksi['verified_by_nama']; ?><br>
                <small class="text-muted"><?php echo format_tanggal($transaksi['verified_at'], 'd M Y H:i'); ?></small>
              </div>
              <?php endif; ?>

              <?php if ($transaksi['catatan_admin']): ?>
              <div class="alert alert-warning mb-0">
                <strong>Catatan Admin:</strong><br>
                <?php echo $transaksi['catatan_admin']; ?>
              </div>
              <?php endif; ?>

              <?php if ($transaksi['status_bayar'] == 'pending'): ?>
                <div class="d-grid gap-2 mt-3">
                  <a href="transaksi.php?action=verify&id=<?php echo $transaksi['id']; ?>" 
                     class="btn btn-success btn-sm"
                     onclick="return confirm('Verifikasi pembayaran ini?')">
                    <i class="bi bi-check-circle me-1"></i>Verifikasi Pembayaran
                  </a>
                  <button type="button" class="btn btn-danger btn-sm"
                          onclick="alert('Fitur reject ada di halaman Transaksi')">
                    <i class="bi bi-x-circle me-1"></i>Tolak Pembayaran
                  </button>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <p class="text-muted text-center">Belum ada transaksi pembayaran</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- Uploaded Files -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-paperclip me-2"></i>Dokumen
          </div>
          <div class="card-body">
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
                    <a href="../uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
                       target="_blank" class="d-inline-block mt-2">
                      <?php if (in_array(pathinfo($file['filename'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                        <img src="../uploads/<?php echo $type; ?>/<?php echo $file['filename']; ?>" 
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

        <!-- Quick Actions -->
        <div class="card mb-3 shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-lightning me-2"></i>Quick Actions
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Update Status Pesanan</label>
                <select name="new_status" class="form-select form-select-sm" required>
                  <option value="">-- Pilih Status --</option>
                  <option value="pending" <?php echo $pesanan['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                  <option value="confirmed" <?php echo $pesanan['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                  <option value="ongoing" <?php echo $pesanan['status'] == 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                  <option value="completed" <?php echo $pesanan['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                  <option value="cancelled" <?php echo $pesanan['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
              </div>
              <button type="submit" name="update_status" class="btn btn-maroon btn-sm w-100">
                <i class="bi bi-check2-circle me-1"></i>Update Status
              </button>
            </form>

            <hr>

            <div class="d-grid gap-2">
              <?php if (!$peminjaman && $pesanan['status'] == 'confirmed'): ?>
                <a href="peminjaman.php" class="btn btn-info btn-sm">
                  <i class="bi bi-plus-circle me-1"></i>Buat Data Peminjaman
                </a>
              <?php elseif ($peminjaman): ?>
                <a href="peminjaman.php?edit=<?php echo $peminjaman['id']; ?>" class="btn btn-info btn-sm">
                  <i class="bi bi-pencil me-1"></i>Edit Peminjaman
                </a>
              <?php endif; ?>
              
              <a href="transaksi.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-wallet2 me-1"></i>Lihat Transaksi
              </a>
            </div>
          </div>
        </div>

        <!-- Timeline -->
        <div class="card shadow-sm">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-clock-history me-2"></i>Timeline
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($pesanan['created_at'], 'd M Y H:i'); ?></div>
                <div>Pesanan dibuat</div>
              </div>
              <?php if ($transaksi): ?>
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($transaksi['created_at'], 'd M Y H:i'); ?></div>
                <div>Bukti pembayaran diupload</div>
              </div>
              <?php endif; ?>
              <?php if ($transaksi && $transaksi['verified_at']): ?>
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($transaksi['verified_at'], 'd M Y H:i'); ?></div>
                <div>Pembayaran diverifikasi oleh <?php echo $transaksi['verified_by_nama']; ?></div>
              </div>
              <?php endif; ?>
              <?php if ($peminjaman): ?>
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_ambil_aktual'], 'd M Y H:i'); ?></div>
                <div>Mobil diambil</div>
              </div>
              <?php endif; ?>
              <?php if ($peminjaman && $peminjaman['tanggal_kembali_aktual']): ?>
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($peminjaman['tanggal_kembali_aktual'], 'd M Y H:i'); ?></div>
                <div>Mobil dikembalikan</div>
              </div>
              <?php endif; ?>
              <?php if ($review): ?>
              <div class="timeline-item">
                <div class="small text-muted"><?php echo format_tanggal($review['created_at'], 'd M Y H:i'); ?></div>
                <div>Customer memberikan review (<?php echo $review['rating']; ?> ⭐)</div>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const navbar = document.getElementById('navbar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      navbar.classList.toggle('expanded');
    });

    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);
  </script>
</body>
</html>