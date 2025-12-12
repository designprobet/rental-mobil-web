<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/upload_handler.php';


// Check if user logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php?redirect=payment.php");
    exit();
}

// Check if booking data exists in session
if (!isset($_SESSION['booking_data'])) {
    header("Location: mobil.php");
    exit();
}

$booking_data = $_SESSION['booking_data'];
$user_id = $_SESSION['user_id'];

$success = '';
$error = '';
$pesanan_created = false;
$booking_id = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    if (empty($_POST['metode_pembayaran'])) {
        $error = 'Metode pembayaran harus dipilih!';
    } else {
        // Prepare pesanan data
        $pesanan_data = [
            'user_id' => $user_id,
            'mobil_id' => $booking_data['mobil_id'],
            'supir_id' => $booking_data['supir_id'] ?? null,
            'tanggal_mulai' => $booking_data['tanggal_mulai'],
            'tanggal_selesai' => $booking_data['tanggal_selesai'],
            'total_hari' => $booking_data['total_hari'],
            'lokasi_pengambilan' => $booking_data['lokasi_pengambilan'],
            'layanan' => $booking_data['layanan'],
            'tipe_sewa' => $booking_data['tipe_sewa'],
            'harga_sewa' => $booking_data['harga_sewa'],
            'biaya_sopir' => $booking_data['biaya_sopir'] ?? 0,
            'biaya_antar' => $booking_data['biaya_antar'] ?? 0,
            'biaya_overtime' => $booking_data['biaya_overtime'] ?? 0,
            'diskon' => $booking_data['diskon'] ?? 0,
            'deposit' => $booking_data['deposit'] ?? 0,
            'total_harga' => $booking_data['total_harga'],
            'request_khusus' => clean_input($_POST['request_khusus'] ?? '')
        ];
        
        // Create pesanan
        $result = create_pesanan($pesanan_data);
        
        if ($result['success']) {
            $pesanan_id = $result['pesanan_id'];
            $booking_id = $result['booking_id'];
            
            // Handle file uploads
            $upload_errors = [];
            
            // Upload KTP
            if (isset($_FILES['ktp']) && $_FILES['ktp']['error'] == 0) {
                $ktp_result = upload_file($_FILES['ktp'], $pesanan_id, 'ktp');
                if (!$ktp_result['success']) {
                    $upload_errors[] = 'KTP: ' . $ktp_result['message'];
                }
            } else {
                $upload_errors[] = 'KTP wajib diupload!';
            }
            
            // Upload SIM
            if (isset($_FILES['sim']) && $_FILES['sim']['error'] == 0) {
                $sim_result = upload_file($_FILES['sim'], $pesanan_id, 'sim');
                if (!$sim_result['success']) {
                    $upload_errors[] = 'SIM: ' . $sim_result['message'];
                }
            } else {
                $upload_errors[] = 'SIM wajib diupload!';
            }
            
            // Create transaksi
            $transaksi_data = [
                'pesanan_id' => $pesanan_id,
                'metode_pembayaran' => clean_input($_POST['metode_pembayaran']),
                'bank_tujuan' => clean_input($_POST['bank_tujuan'] ?? ''),
                'jumlah_dibayar' => floatval($_POST['jumlah_dibayar']),
                'tipe_pembayaran' => clean_input($_POST['tipe_pembayaran'])
            ];
            
            $transaksi_result = create_transaksi($transaksi_data);
            
            // Upload Bukti Bayar
            if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] == 0) {
                $bukti_result = upload_file($_FILES['bukti_bayar'], $pesanan_id, 'bukti_bayar');
                if (!$bukti_result['success']) {
                    $upload_errors[] = 'Bukti Bayar: ' . $bukti_result['message'];
                }
            } else {
                $upload_errors[] = 'Bukti pembayaran wajib diupload!';
            }
            
            if (count($upload_errors) > 0) {
                $error = 'Pesanan berhasil dibuat, tapi ada masalah upload: ' . implode(', ', $upload_errors);
            } else {
                $success = 'Pesanan berhasil dibuat! Booking ID: ' . $booking_id;
            }
            
            $pesanan_created = true;
            
            // Clear booking data from session
            unset($_SESSION['booking_data']);
            
        } else {
            $error = $result['message'];
        }
    }
}

// Get mobil info
$mobil = get_mobil_by_id($booking_data['mobil_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .payment-container {
      padding-top: 100px;
      padding-bottom: 50px;
    }

    .section-title {
      font-size: 2rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 30px;
    }

    .payment-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      padding: 25px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .payment-card:hover {
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
    }

    .card-header-custom {
      font-size: 1.2rem;
      font-weight: 600;
      color: #360303;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #360303;
    }

    .form-label {
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }

    .form-control, .form-select {
      border-radius: 8px;
      border: 1.5px solid #ddd;
      padding: 10px 15px;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: #360303;
      box-shadow: 0 0 0 0.2rem rgba(54, 3, 3, 0.15);
    }

    .btn-primary-custom {
      background-color: #360303;
      color: white;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
      width: 100%;
    }

    .btn-primary-custom:hover {
      background-color: #6a0b0b;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }

    .btn-success-custom {
      background-color: #28a745;
      color: white;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-success-custom:hover {
      background-color: #218838;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .price-summary {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      padding: 25px;
      position: sticky;
      top: 100px;
    }

    .price-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #eee;
    }

    .price-row:last-child {
      border-bottom: none;
    }

    .price-total {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
      padding-top: 15px;
      border-top: 2px solid #360303;
    }

    .alert-custom {
      border-radius: 10px;
      border: none;
      padding: 15px 20px;
    }

    .info-box {
      background-color: #e7f3ff;
      border-left: 4px solid #0066cc;
      padding: 15px;
      border-radius: 8px;
      margin: 15px 0;
    }

    .file-upload-label {
      cursor: pointer;
      display: block;
      padding: 10px 15px;
      background-color: #f8f9fa;
      border: 2px dashed #ddd;
      border-radius: 8px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .file-upload-label:hover {
      border-color: #360303;
      background-color: #fff;
    }

    .required-star {
      color: #dc3545;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container payment-container">
    <h1 class="section-title">Pembayaran & Upload Dokumen</h1>

    <?php if ($error): ?>
      <div class="alert alert-danger alert-custom alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success alert-custom">
        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
        <div class="mt-3">
          <a href="booking-detail.php?id=<?php echo $booking_id; ?>" class="btn btn-success-custom me-2">
            <i class="bi bi-receipt me-2"></i>Lihat Detail Pesanan
          </a>
          <a href="pesanan.php" class="btn btn-primary-custom">
            <i class="bi bi-list-ul me-2"></i>Daftar Pesanan
          </a>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!$pesanan_created): ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
          <!-- Booking Summary -->
          <div class="payment-card">
            <div class="card-header-custom">
              <i class="bi bi-info-circle me-2"></i>Ringkasan Pesanan
            </div>
            <div class="row">
              <div class="col-md-6">
                <p><strong>Mobil:</strong> <?php echo $mobil['brand'] . ' ' . $mobil['nama_mobil']; ?></p>
                <p><strong>Layanan:</strong> <?php echo $booking_data['layanan'] == 'driver' ? 'Dengan Supir' : 'Tanpa Supir'; ?></p>
                <p><strong>Lokasi:</strong> <?php echo $booking_data['lokasi_pengambilan'] == 'deliver' ? 'Antar ke Lokasi' : 'Ambil di Office'; ?></p>
              </div>
              <div class="col-md-6">
                <p><strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($booking_data['tanggal_mulai'])); ?></p>
                <p><strong>s/d:</strong> <?php echo date('d M Y', strtotime($booking_data['tanggal_selesai'])); ?></p>
                <p><strong>Durasi:</strong> <?php echo $booking_data['total_hari']; ?> hari</p>
              </div>
            </div>
          </div>

          <!-- Upload Documents -->
          <div class="payment-card">
            <div class="card-header-custom">
              <i class="bi bi-upload me-2"></i>Upload Dokumen <span class="required-star">*Wajib</span>
            </div>
            
            <div class="mb-4">
              <label class="form-label">Upload Foto KTP <span class="required-star">*</span></label>
              <input type="file" name="ktp" class="form-control" accept="image/*,application/pdf" required>
              <small class="text-muted">Format: JPG, PNG, atau PDF (Max 5MB)</small>
            </div>

            <div class="mb-4">
              <label class="form-label">Upload Foto SIM <span class="required-star">*</span></label>
              <input type="file" name="sim" class="form-control" accept="image/*,application/pdf" required>
              <small class="text-muted">Format: JPG, PNG, atau PDF (Max 5MB)</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Request Khusus (Opsional)</label>
              <textarea name="request_khusus" class="form-control" rows="4" 
                        placeholder="Tuliskan permintaan khusus Anda, seperti waktu pengambilan spesifik, lokasi detail, atau kebutuhan tambahan lainnya..."></textarea>
            </div>
          </div>

          <!-- Payment Method -->
          <div class="payment-card">
            <div class="card-header-custom">
              <i class="bi bi-credit-card me-2"></i>Metode Pembayaran
            </div>
            
            <div class="mb-3">
              <label class="form-label">Pilih Metode Pembayaran <span class="required-star">*</span></label>
              <select name="metode_pembayaran" class="form-select" id="metodeBayar" required>
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="bank_transfer">Transfer Bank</option>
                <option value="cash_office">Cash di Office</option>
              </select>
            </div>

            <div id="bankInfo" style="display:none;">
              <div class="info-box">
                <h6 class="fw-bold mb-2">Informasi Rekening Transfer</h6>
                <p class="mb-1"><strong>Bank BCA:</strong> 1234567890 a.n. PT Sovereign Rental</p>
                <p class="mb-0"><strong>Bank Mandiri:</strong> 0987654321 a.n. PT Sovereign Rental</p>
              </div>
              <div class="mb-3">
                <label class="form-label">Bank Tujuan Transfer</label>
                <select name="bank_tujuan" class="form-select" id="bankTujuan">
                  <option value="">-- Pilih Bank Tujuan --</option>
                  <option value="BCA">BCA</option>
                  <option value="Mandiri">Mandiri</option>
                  <option value="BNI">BNI</option>
                  <option value="BRI">BRI</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Tipe Pembayaran <span class="required-star">*</span></label>
              <select name="tipe_pembayaran" class="form-select" id="tipeBayar" required>
                <option value="">-- Pilih Tipe Pembayaran --</option>
                <option value="deposit">Deposit - Rp 500.000 (Sisa dibayar saat pengambilan)</option>
                <option value="full">Full Payment - Bayar Penuh</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Jumlah yang Dibayar <span class="required-star">*</span></label>
              <input type="number" name="jumlah_dibayar" class="form-control" id="jumlahBayar" 
                     placeholder="Masukkan jumlah yang akan dibayar" required readonly>
              <small class="text-muted">Jumlah akan terisi otomatis sesuai tipe pembayaran</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Upload Bukti Pembayaran <span class="required-star">*</span></label>
              <input type="file" name="bukti_bayar" class="form-control" accept="image/*,application/pdf" required>
              <small class="text-muted">Format: JPG, PNG, atau PDF (Max 5MB)</small>
            </div>
          </div>
        </div>

        <!-- Right Column - Price Summary -->
        <div class="col-lg-4">
          <div class="price-summary">
            <div class="card-header-custom">
              <i class="bi bi-receipt-cutoff me-2"></i>Rincian Biaya
            </div>
            
            <div class="price-row">
              <span>Harga Sewa (<?php echo $booking_data['total_hari']; ?> hari)</span>
              <span><?php echo format_rupiah($booking_data['harga_sewa']); ?></span>
            </div>
            
            <?php if ($booking_data['biaya_sopir'] > 0): ?>
            <div class="price-row">
              <span>Biaya Sopir</span>
              <span><?php echo format_rupiah($booking_data['biaya_sopir']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($booking_data['biaya_antar'] > 0): ?>
            <div class="price-row">
              <span>Biaya Antar</span>
              <span><?php echo format_rupiah($booking_data['biaya_antar']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($booking_data['biaya_overtime'] > 0): ?>
            <div class="price-row">
              <span>Biaya Overtime</span>
              <span><?php echo format_rupiah($booking_data['biaya_overtime']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if ($booking_data['diskon'] > 0): ?>
            <div class="price-row text-success">
              <span>Diskon</span>
              <span>- <?php echo format_rupiah($booking_data['diskon']); ?></span>
            </div>
            <?php endif; ?>
            
            <div class="price-row">
              <span>Deposit</span>
              <span><?php echo format_rupiah($booking_data['deposit']); ?></span>
            </div>
            
            <div class="price-row price-total">
              <span>TOTAL</span>
              <span><?php echo format_rupiah($booking_data['total_harga']); ?></span>
            </div>

            <button type="submit" class="btn-primary-custom mt-4">
              <i class="bi bi-send me-2"></i>Konfirmasi Pembayaran
            </button>
          </div>
        </div>
      </div>
    </form>
    <?php endif; ?>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show/hide bank info
    document.getElementById('metodeBayar').addEventListener('change', function() {
      const bankInfo = document.getElementById('bankInfo');
      const bankTujuan = document.getElementById('bankTujuan');
      if (this.value === 'bank_transfer') {
        bankInfo.style.display = 'block';
        bankTujuan.required = true;
      } else {
        bankInfo.style.display = 'none';
        bankTujuan.required = false;
      }
    });

    // Auto-fill jumlah bayar based on tipe
    document.getElementById('tipeBayar').addEventListener('change', function() {
      const jumlahBayar = document.getElementById('jumlahBayar');
      const totalHarga = <?php echo $booking_data['total_harga']; ?>;
      const deposit = 500000;
      
      if (this.value === 'deposit') {
        jumlahBayar.value = deposit;
      } else if (this.value === 'full') {
        jumlahBayar.value = totalHarga;
      } else {
        jumlahBayar.value = '';
      }
    });
  </script>
</body>
</html>