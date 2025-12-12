<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


// Get filters
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$transmisi = isset($_GET['transmisi']) ? clean_input($_GET['transmisi']) : '';
$bahan_bakar = isset($_GET['bahan_bakar']) ? clean_input($_GET['bahan_bakar']) : '';

// Build query
$where = "WHERE m.status = 'tersedia'";

if (!empty($search)) {
    $where .= " AND (m.brand LIKE '%$search%' OR m.nama_mobil LIKE '%$search%')";
}

if (!empty($transmisi)) {
    $where .= " AND m.transmisi = '$transmisi'";
}

if (!empty($bahan_bakar)) {
    $where .= " AND m.jenis_bahan_bakar = '$bahan_bakar'";
}

$query = "SELECT m.* FROM mobil m $where ORDER BY m.created_at DESC";
$mobil_list = get_multiple_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Mobil - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .mobil-container {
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

    /* Filter Section */
    .filter-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    .filter-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 20px;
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
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
      background-color: #6a0b0b;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }

    /* Car Cards */
    .car-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      overflow: hidden;
      height: 100%;
    }

    .car-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 5px 30px rgba(54, 3, 3, 0.15);
    }

    .car-image {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .car-body {
      padding: 25px;
    }

    .car-name {
      font-size: 1.4rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 5px;
    }

    .car-year {
      font-size: 0.9rem;
      color: #999;
      margin-bottom: 15px;
    }

    .car-specs {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin: 15px 0;
    }

    .spec-item {
      display: flex;
      align-items: center;
      font-size: 0.9rem;
      color: #666;
      background-color: #f8f9fa;
      padding: 5px 12px;
      border-radius: 15px;
    }

    .spec-item i {
      margin-right: 5px;
      color: #360303;
    }

    .car-price {
      font-size: 1.8rem;
      font-weight: 700;
      color: #dc3545;
    }

    .badge-status {
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .empty-state {
      text-align: center;
      padding: 80px 20px;
    }

    .empty-state i {
      font-size: 6rem;
      color: #ddd;
      margin-bottom: 20px;
    }

    .empty-state h5 {
      color: #999;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../../templates/admin/navbar.php'; ?>

  <div class="container mobil-container">
    <h1 class="page-title">Daftar Mobil</h1>
    <p class="page-subtitle">Temukan mobil yang sesuai dengan kebutuhan perjalanan Anda</p>

    <!-- Filter Section -->
    <div class="filter-card">
      <h5 class="filter-title"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
      <form method="GET" action="">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Cari Mobil</label>
            <input type="text" name="search" class="form-control" 
                   placeholder="Brand atau nama mobil..." 
                   value="<?php echo htmlspecialchars($search); ?>">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Transmisi</label>
            <select name="transmisi" class="form-select">
              <option value="">Semua Transmisi</option>
              <option value="Manual" <?php echo $transmisi == 'Manual' ? 'selected' : ''; ?>>Manual</option>
              <option value="Automatic" <?php echo $transmisi == 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
            </select>
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Bahan Bakar</label>
            <select name="bahan_bakar" class="form-select">
              <option value="">Semua Bahan Bakar</option>
              <option value="Bensin" <?php echo $bahan_bakar == 'Bensin' ? 'selected' : ''; ?>>Bensin</option>
              <option value="Diesel" <?php echo $bahan_bakar == 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
              <option value="Hybrid" <?php echo $bahan_bakar == 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
              <option value="Electric" <?php echo $bahan_bakar == 'Electric' ? 'selected' : ''; ?>>Electric</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary-custom w-100">
              <i class="bi bi-search me-1"></i>Cari
            </button>
          </div>
        </div>
        <?php if (!empty($search) || !empty($transmisi) || !empty($bahan_bakar)): ?>
          <div class="text-end">
            <a href="index.php" class="btn btn-sm btn-secondary">
              <i class="bi bi-x-circle me-1"></i>Reset Filter
            </a>
          </div>
        <?php endif; ?>
      </form>
    </div>

    <!-- Result Count -->
    <div class="mb-3">
      <strong><?php echo count($mobil_list); ?></strong> mobil ditemukan
    </div>

    <!-- Car List -->
    <?php if (count($mobil_list) > 0): ?>
      <div class="row">
        <?php foreach ($mobil_list as $mobil): ?>
          <div class="col-md-4 mb-4">
            <div class="car-card">
              <img src="<?php echo '../../Picture/' . $mobil['foto']; ?>" class="car-image" alt="<?php echo $mobil['nama_mobil']; ?>"
                   onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIyMCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
              
              <div class="car-body">
                <h5 class="car-name"><?php echo $mobil['brand'] . ' ' . $mobil['nama_mobil']; ?></h5>
                <p class="car-year"><?php echo $mobil['tahun']; ?> • <?php echo $mobil['plat_nomor']; ?></p>
                
                <div class="car-specs">
                  <span class="spec-item">
                    <i class="bi bi-gear"></i><?php echo $mobil['transmisi']; ?>
                  </span>
                  <span class="spec-item">
                    <i class="bi bi-people"></i><?php echo $mobil['kapasitas_penumpang']; ?> Orang
                  </span>
                  <span class="spec-item">
                    <i class="bi bi-fuel-pump"></i><?php echo $mobil['jenis_bahan_bakar']; ?>
                  </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                  <div>
                    <div class="car-price"><?php echo format_rupiah($mobil['harga_per_hari']); ?></div>
                    <small class="text-muted">per hari</small>
                  </div>
                  <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                    <a href="booking.php?id=<?php echo $mobil['id']; ?>" class="btn btn-primary-custom">
                      <i class="bi bi-calendar-check me-1"></i>Pesan
                    </a>
                  <?php else: ?>
                    <a href="login.php?redirect=<?php echo urlencode('booking.php?id=' . $mobil['id']); ?>" class="btn btn-primary-custom">
                      <i class="bi bi-calendar-check me-1"></i>Pesan
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h5>Tidak Ada Mobil Ditemukan</h5>
        <p class="text-muted mb-4">Coba ubah filter pencarian Anda atau lihat semua mobil yang tersedia</p>
        <a href="index.php" class="btn btn-primary-custom">
          <i class="bi bi-arrow-clockwise me-2"></i>Lihat Semua Mobil
        </a>
      </div>
    <?php endif; ?>
  </div>

  <?php include __DIR__ . '/../../templates/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
