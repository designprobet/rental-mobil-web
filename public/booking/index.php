<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


// Check if user logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    // Save current page for redirect after login
    header("Location: login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

$error = '';
$mobil = null;
$mobil_id = 0;

// Get mobil ID from URL
if (isset($_GET['id'])) {
    $mobil_id = intval($_GET['id']);
    $mobil = get_mobil_by_id($mobil_id);
    
    if (!$mobil) {
        header("Location: mobil.php");
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mobil_id = intval($_POST['mobil_id']);
    $tanggal_mulai = clean_input($_POST['tanggal_mulai']);
    $tanggal_selesai = clean_input($_POST['tanggal_selesai']);
    $lokasi_pengambilan = clean_input($_POST['lokasi_pengambilan']);
    $layanan = clean_input($_POST['layanan']);
    $tipe_sewa = clean_input($_POST['tipe_sewa']);
    
    // Validate dates
    if (strtotime($tanggal_mulai) < strtotime(date('Y-m-d'))) {
        $error = 'Tanggal mulai tidak boleh di masa lalu!';
    } elseif (strtotime($tanggal_selesai) <= strtotime($tanggal_mulai)) {
        $error = 'Tanggal selesai harus setelah tanggal mulai!';
    } else {
        // Get mobil data
        $mobil = get_mobil_by_id($mobil_id);
        
        if (!$mobil) {
            $error = 'Mobil tidak ditemukan!';
        } else {
            // Calculate duration
            $total_hari = calculate_duration($tanggal_mulai, $tanggal_selesai);
            
            // Calculate costs
            $harga_per_hari = $mobil['harga_per_hari'];
            $harga_sewa = $harga_per_hari * $total_hari;
            
            $biaya_sopir = 0;
            $supir_id = null;
            if ($layanan == 'driver') {
                $biaya_sopir = 150000 * $total_hari; // Rp 150k per hari
                // Get available driver
                $supir = get_single_row("SELECT id FROM karyawan WHERE role = 'supir' AND status = 'active' LIMIT 1");
                $supir_id = $supir ? $supir['id'] : null;
            }
            
            $biaya_antar = 0;
            if ($lokasi_pengambilan == 'deliver') {
                $biaya_antar = 50000; // Flat fee
            }
            
            $biaya_overtime = 0;
            $diskon = 0;
            $deposit = 500000; // Fixed deposit
            
            $total_harga = $harga_sewa + $biaya_sopir + $biaya_antar + $biaya_overtime - $diskon + $deposit;
            
            // Save booking data to session
            $_SESSION['booking_data'] = [
                'mobil_id' => $mobil_id,
                'supir_id' => $supir_id,
                'tanggal_mulai' => $tanggal_mulai,
                'tanggal_selesai' => $tanggal_selesai,
                'total_hari' => $total_hari,
                'lokasi_pengambilan' => $lokasi_pengambilan,
                'layanan' => $layanan,
                'tipe_sewa' => $tipe_sewa,
                'harga_sewa' => $harga_sewa,
                'biaya_sopir' => $biaya_sopir,
                'biaya_antar' => $biaya_antar,
                'biaya_overtime' => $biaya_overtime,
                'diskon' => $diskon,
                'deposit' => $deposit,
                'total_harga' => $total_harga
            ];
            
            // Redirect to payment page
            header("Location: payment.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="driver-selector.css">
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .booking-container {
      padding-top: 100px;
      padding-bottom: 50px;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 30px;
    }

    .booking-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
      padding: 30px;
      margin-bottom: 20px;
    }

    .card-header-custom {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 25px;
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
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }

    .car-image {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }

    .car-name {
      font-size: 1.8rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 10px;
    }

    .car-price {
      font-size: 1.5rem;
      font-weight: 700;
      color: #dc3545;
      margin-bottom: 5px;
    }

    .car-specs {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 15px;
    }

    .spec-item {
      display: flex;
      align-items: center;
      background-color: #f8f9fa;
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 0.9rem;
    }

    .spec-item i {
      margin-right: 8px;
      color: #360303;
    }

    .radio-card {
      border: 2px solid #ddd;
      border-radius: 10px;
      padding: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 10px;
    }

    .radio-card:hover {
      border-color: #360303;
      background-color: #f8f9fa;
    }

    .radio-card input[type="radio"]:checked + label .radio-card {
      border-color: #360303;
      background-color: #fff3f3;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container booking-container">
    <h1 class="section-title">Booking Mobil</h1>

    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if ($mobil): ?>
    <form method="POST">
      <input type="hidden" name="mobil_id" value="<?php echo $mobil['id']; ?>">
      
      <div class="row">
        <!-- Left Column - Car Info -->
        <div class="col-lg-4">
          <div class="booking-card">
            <img src="Picture/<?php echo $mobil['foto']; ?>" 
                 class="car-image" 
                 alt="<?php echo $mobil['nama_mobil']; ?>"
                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
            
            <div class="car-name"><?php echo $mobil['brand'] . ' ' . $mobil['nama_mobil']; ?></div>
            <div class="car-price"><?php echo format_rupiah($mobil['harga_per_hari']); ?></div>
            <small class="text-muted">per hari</small>

            <div class="car-specs">
              <div class="spec-item">
                <i class="bi bi-calendar3"></i>
                <?php echo $mobil['tahun']; ?>
              </div>
              <div class="spec-item">
                <i class="bi bi-gear"></i>
                <?php echo $mobil['transmisi']; ?>
              </div>
              <div class="spec-item">
                <i class="bi bi-people"></i>
                <?php echo $mobil['kapasitas_penumpang']; ?> Orang
              </div>
              <div class="spec-item">
                <i class="bi bi-fuel-pump"></i>
                <?php echo $mobil['jenis_bahan_bakar']; ?>
              </div>
              <div class="spec-item">
                <i class="bi bi-credit-card"></i>
                <?php echo $mobil['plat_nomor']; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Booking Form -->
        <div class="col-lg-8">
          <div class="booking-card">
            <div class="card-header-custom">
              <i class="bi bi-calendar-check me-2"></i>Detail Booking
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" 
                       min="<?php echo date('Y-m-d'); ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_selesai" class="form-control" 
                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Layanan <span class="text-danger">*</span></label>
              <div class="row">
                <div class="col-md-6">
                  <input type="radio" name="layanan" value="self_drive" id="layanan_self" class="d-none" required>
                  <label for="layanan_self" class="w-100">
                    <div class="radio-card">
                      <div class="d-flex align-items-center">
                        <i class="bi bi-person me-3" style="font-size: 2rem; color: #360303;"></i>
                        <div>
                          <h6 class="mb-1">Tanpa Supir</h6>
                          <small class="text-muted">Anda mengemudi sendiri</small>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
                <div class="col-md-6">
                  <input type="radio" name="layanan" value="driver" id="layanan_driver" class="d-none" required>
                  <label for="layanan_driver" class="w-100">
                    <div class="radio-card">
                      <div class="d-flex align-items-center">
                        <i class="bi bi-person-badge me-3" style="font-size: 2rem; color: #360303;"></i>
                        <div>
                          <h6 class="mb-1">Dengan Supir</h6>
                          <small class="text-muted">+Rp 150.000/hari</small>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
              </div>
            </div>

            <!-- Tambah section ini setelah input layanan -->
            <div id="driver-selection-section" style="display: none;">
                <h5>Pilih Supir Profesional</h5>
                <div id="driver-list-container"></div>
                <input type="hidden" name="supir_id" id="supir_id">
            </div>

            <div class="mb-4">
              <label class="form-label">Lokasi Pengambilan <span class="text-danger">*</span></label>
              <div class="row">
                <div class="col-md-6">
                  <input type="radio" name="lokasi_pengambilan" value="office" id="lokasi_office" class="d-none" required>
                  <label for="lokasi_office" class="w-100">
                    <div class="radio-card">
                      <div class="d-flex align-items-center">
                        <i class="bi bi-building me-3" style="font-size: 2rem; color: #360303;"></i>
                        <div>
                          <h6 class="mb-1">Ambil di Office</h6>
                          <small class="text-muted">Gratis</small>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
                <div class="col-md-6">
                  <input type="radio" name="lokasi_pengambilan" value="deliver" id="lokasi_deliver" class="d-none" required>
                  <label for="lokasi_deliver" class="w-100">
                    <div class="radio-card">
                      <div class="d-flex align-items-center">
                        <i class="bi bi-truck me-3" style="font-size: 2rem; color: #360303;"></i>
                        <div>
                          <h6 class="mb-1">Antar ke Lokasi</h6>
                          <small class="text-muted">+Rp 50.000</small>
                        </div>
                      </div>
                    </div>
                  </label>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Tipe Sewa <span class="text-danger">*</span></label>
              <select name="tipe_sewa" class="form-select" required>
                <option value="">-- Pilih Tipe Sewa --</option>
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan">Bulanan</option>
              </select>
            </div>

            <button type="submit" class="btn-primary-custom">
              <i class="bi bi-arrow-right-circle me-2"></i>Lanjut ke Pembayaran
            </button>
          </div>
        </div>
      </div>
    </form>
    <?php else: ?>
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Mobil tidak ditemukan atau sudah tidak tersedia.
        <a href="mobil.php" class="alert-link">Kembali ke Daftar Mobil</a>
      </div>
    <?php endif; ?>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Radio card visual selection
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
      radio.addEventListener('change', function() {
        // Remove active class from all cards in the same group
        const groupName = this.name;
        document.querySelectorAll(`input[name="${groupName}"]`).forEach(r => {
          const card = r.nextElementSibling.querySelector('.radio-card');
          if (card) {
            card.style.borderColor = '#ddd';
            card.style.backgroundColor = 'white';
          }
        });
        
        // Add active class to selected card
        const selectedCard = this.nextElementSibling.querySelector('.radio-card');
        if (selectedCard) {
          selectedCard.style.borderColor = '#360303';
          selectedCard.style.backgroundColor = '#fff3f3';
        }
      });
    });
  </script>
  <script src="driver-selector.js"></script>
</body>
</html>