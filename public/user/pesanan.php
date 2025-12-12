<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


// Check if user logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php?redirect=pesanan.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get filter from URL
$filter = isset($_GET['filter']) ? clean_input($_GET['filter']) : 'active';

// Get pesanan based on filter
$pesanan_list = get_user_pesanan($user_id, $filter);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesanan Saya - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .pesanan-container {
      padding-top: 100px;
      padding-bottom: 50px;
    }

    .page-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 10px;
    }

    .page-subtitle {
      font-size: 1.1rem;
      color: #666;
      margin-bottom: 30px;
    }

    /* Filter Tabs */
    .filter-tabs {
      background: white;
      border-radius: 15px;
      padding: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .filter-tab {
      padding: 12px 25px;
      border-radius: 25px;
      background-color: #f8f9fa;
      color: #666;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .filter-tab:hover {
      background-color: #e9ecef;
      color: #360303;
    }

    .filter-tab.active {
      background-color: #360303;
      color: white;
      border-color: #360303;
    }

    /* Pesanan Cards */
    .pesanan-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      padding: 25px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .pesanan-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 30px rgba(54, 3, 3, 0.15);
    }

    .booking-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #f0f0f0;
    }

    .booking-id {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
    }

    .booking-date {
      font-size: 0.9rem;
      color: #999;
    }

    .status-badge {
      padding: 6px 15px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .status-pending {
      background-color: #fff3cd;
      color: #856404;
    }

    .status-confirmed {
      background-color: #d1ecf1;
      color: #0c5460;
    }

    .status-ongoing {
      background-color: #cce5ff;
      color: #004085;
    }

    .status-completed {
      background-color: #d4edda;
      color: #155724;
    }

    .status-cancelled {
      background-color: #f8d7da;
      color: #721c24;
    }

    .car-info {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .car-image {
      width: 150px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
      flex-shrink: 0;
    }

    .car-details {
      flex: 1;
    }

    .car-name {
      font-size: 1.2rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 8px;
    }

    .car-spec {
      display: flex;
      align-items: center;
      gap: 5px;
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 5px;
    }

    .car-spec i {
      color: #360303;
    }

    .price-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 2px solid #f0f0f0;
    }

    .total-price {
      font-size: 1.5rem;
      font-weight: 700;
      color: #dc3545;
    }

    .payment-status {
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .payment-pending {
      background-color: #fff3cd;
      color: #856404;
    }

    .payment-verified {
      background-color: #d4edda;
      color: #155724;
    }

    .btn-primary-custom {
      background-color: #360303;
      color: white;
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary-custom:hover {
      background-color: #6a0b0b;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
      font-size: 6rem;
      color: #ddd;
      margin-bottom: 20px;
    }

    .empty-state h5 {
      color: #666;
      margin-bottom: 15px;
    }

    .empty-state p {
      color: #999;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container pesanan-container">
    <h1 class="page-title">Pesanan Saya</h1>
    <p class="page-subtitle">Kelola dan pantau semua pesanan rental mobil Anda</p>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <a href="pesanan.php?filter=active" class="filter-tab <?php echo $filter == 'active' ? 'active' : ''; ?>">
        <i class="bi bi-clock-history me-2"></i>Aktif
      </a>
      <a href="pesanan.php?filter=history" class="filter-tab <?php echo $filter == 'history' ? 'active' : ''; ?>">
        <i class="bi bi-archive me-2"></i>Riwayat
      </a>
      <a href="pesanan.php" class="filter-tab <?php echo $filter == '' || $filter == 'all' ? 'active' : ''; ?>">
        <i class="bi bi-list-ul me-2"></i>Semua
      </a>
    </div>

    <!-- Pesanan List -->
    <?php if (count($pesanan_list) > 0): ?>
      <div class="row">
        <?php foreach ($pesanan_list as $pesanan): ?>
          <div class="col-lg-6 mb-4">
            <div class="pesanan-card">
              <!-- Booking Header -->
              <div class="booking-header">
                <div>
                  <div class="booking-id"><?php echo $pesanan['booking_id']; ?></div>
                  <div class="booking-date">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo format_tanggal($pesanan['created_at'], 'd M Y H:i'); ?>
                  </div>
                </div>
                <span class="status-badge status-<?php echo $pesanan['status']; ?>">
                  <?php
                  $status_labels = [
                    'pending' => 'Menunggu',
                    'confirmed' => 'Dikonfirmasi',
                    'ongoing' => 'Berlangsung',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan'
                  ];
                  echo $status_labels[$pesanan['status']] ?? $pesanan['status'];
                  ?>
                </span>
              </div>

              <!-- Car Info -->
              <div class="car-info">
                <img src="Picture/<?php echo $pesanan['mobil_foto']; ?>" 
                     class="car-image" 
                     alt="<?php echo $pesanan['nama_mobil']; ?>"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTUwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
                
                <div class="car-details">
                  <div class="car-name"><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></div>
                  
                  <div class="car-spec">
                    <i class="bi bi-credit-card"></i>
                    <?php echo $pesanan['plat_nomor']; ?>
                  </div>
                  
                  <div class="car-spec">
                    <i class="bi bi-calendar-range"></i>
                    <?php echo format_tanggal($pesanan['tanggal_mulai'], 'd M Y'); ?> - 
                    <?php echo format_tanggal($pesanan['tanggal_selesai'], 'd M Y'); ?>
                  </div>
                  
                  <div class="car-spec">
                    <i class="bi bi-clock"></i>
                    <?php echo $pesanan['total_hari']; ?> Hari
                  </div>

                  <?php if ($pesanan['supir_nama']): ?>
                    <div class="car-spec">
                      <i class="bi bi-person-badge"></i>
                      Dengan Supir: <?php echo $pesanan['supir_nama']; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Price Info -->
              <div class="price-info">
                <div>
                  <div class="total-price"><?php echo format_rupiah($pesanan['total_harga']); ?></div>
                  <?php if ($pesanan['status_bayar']): ?>
                    <span class="payment-status payment-<?php echo $pesanan['status_bayar']; ?>">
                      <?php
                      $payment_labels = [
                        'pending' => 'Belum Dibayar',
                        'verified' => 'Sudah Dibayar'
                      ];
                      echo $payment_labels[$pesanan['status_bayar']] ?? $pesanan['status_bayar'];
                      ?>
                    </span>
                  <?php endif; ?>
                </div>
                <a href="booking-detail.php?id=<?php echo $pesanan['id']; ?>" class="btn-primary-custom">
                  <i class="bi bi-eye me-1"></i>Detail
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h5>Tidak Ada Pesanan</h5>
        <p>
          <?php
          if ($filter == 'active') {
            echo 'Anda belum memiliki pesanan aktif.';
          } elseif ($filter == 'history') {
            echo 'Anda belum memiliki riwayat pesanan.';
          } else {
            echo 'Anda belum pernah melakukan pemesanan.';
          }
          ?>
        </p>
        <a href="mobil.php" class="btn-primary-custom">
          <i class="bi bi-car-front me-2"></i>Mulai Sewa Mobil
        </a>
      </div>
    <?php endif; ?>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>