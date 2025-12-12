<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sovereign Car Rental - Sewa Mobil Terpercaya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #fff;
    }

    /* Hero Section */
    .hero-section {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      color: white;
      padding: 120px 0 80px;
      margin-top: 70px;
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .hero-subtitle {
      font-size: 1.3rem;
      margin-bottom: 30px;
      opacity: 0.95;
      line-height: 1.6;
    }

    .hero-image {
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .hero-buttons .btn {
      padding: 12px 35px;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .btn-primary-custom {
      background-color: white;
      color: #360303;
      border: 2px solid white;
    }

    .btn-primary-custom:hover {
      background-color: transparent;
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 5px 20px rgba(255, 255, 255, 0.3);
    }

    .btn-outline-custom {
      background-color: transparent;
      color: white;
      border: 2px solid white;
    }

    .btn-outline-custom:hover {
      background-color: white;
      color: #360303;
      transform: translateY(-3px);
      box-shadow: 0 5px 20px rgba(255, 255, 255, 0.3);
    }

    /* Features Section */
    .features-section {
      padding: 80px 0;
      background-color: #f8f9fa;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 20px;
      text-align: center;
    }

    .section-subtitle {
      font-size: 1.1rem;
      color: #666;
      text-align: center;
      margin-bottom: 50px;
    }

    .feature-card {
      background: white;
      border-radius: 15px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 5px 30px rgba(54, 3, 3, 0.15);
    }

    .feature-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 25px;
      font-size: 2.5rem;
      color: white;
    }

    .feature-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 15px;
    }

    .feature-description {
      color: #666;
      line-height: 1.8;
    }

    /* Popular Cars Section */
    .cars-section {
      padding: 80px 0;
      background-color: white;
    }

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
      margin-bottom: 10px;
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
      margin-bottom: 5px;
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      color: white;
      padding: 80px 0;
      text-align: center;
    }

    .cta-title {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .cta-subtitle {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.95;
    }

    /* Stats Section */
    .stats-section {
      background-color: #f8f9fa;
      padding: 60px 0;
    }

    .stat-item {
      text-align: center;
      padding: 20px;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 10px;
    }

    .stat-label {
      font-size: 1.1rem;
      color: #666;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../templates/admin/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="hero-title">Sewa Mobil Terpercaya di Indonesia</h1>
          <p class="hero-subtitle">
            Pengalaman menyewa mobil yang mudah, aman, dan terpercaya dengan berbagai pilihan kendaraan berkualitas untuk kebutuhan perjalanan Anda.
          </p>
          <div class="hero-buttons">
            <a href="mobil/index.php" class="btn btn-primary-custom me-3">
              <i class="bi bi-car-front me-2"></i>Lihat Mobil
            </a>
            <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
              <a href="user/pesanan.php" class="btn btn-outline-custom">
                <i class="bi bi-receipt me-2"></i>Pesanan Saya
              </a>
            <?php else: ?>
              <a href="register.php" class="btn btn-outline-custom">
                <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
              </a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-lg-6 text-center">
          <img src="Picture/hero-car.png" alt="Hero Car" class="img-fluid hero-image" style="max-width: 90%;"
               onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iI2YwZjBmMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5IZXJvIENhcjwvdGV4dD48L3N2Zz4='">
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features-section">
    <div class="container">
      <h2 class="section-title">Mengapa Pilih Sovereign?</h2>
      <p class="section-subtitle">Kami memberikan pelayanan terbaik untuk pengalaman sewa mobil yang tak terlupakan</p>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-shield-check"></i>
            </div>
            <h4 class="feature-title">Terpercaya & Aman</h4>
            <p class="feature-description">
              Semua kendaraan kami diasuransikan penuh dan dilengkapi dengan sistem keamanan terkini untuk perjalanan Anda yang lebih tenang.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-cash-coin"></i>
            </div>
            <h4 class="feature-title">Harga Terjangkau</h4>
            <p class="feature-description">
              Penawaran harga kompetitif dengan berbagai paket menarik tanpa biaya tersembunyi. Transparan dan sesuai budget Anda.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="bi bi-headset"></i>
            </div>
            <h4 class="feature-title">Layanan 24/7</h4>
            <p class="feature-description">
              Tim customer service kami siap membantu Anda kapan saja. Hubungi kami untuk konsultasi atau bantuan darurat.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats-section">
    <div class="container">
      <div class="row">
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">Mobil Tersedia</div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-number">10K+</div>
            <div class="stat-label">Pelanggan Puas</div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Kota di Indonesia</div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Customer Support</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Popular Cars Section -->
  <section class="cars-section">
    <div class="container">
      <h2 class="section-title">Mobil Populer</h2>
      <p class="section-subtitle">Pilihan kendaraan terfavorit untuk perjalanan Anda</p>
      
      <?php
      require_once __DIR__ . '/../config/database.php';
      require_once __DIR__ . '/../includes/functions.php';

      // Get 3 random available cars
      $popular_cars = get_multiple_rows("SELECT * FROM mobil WHERE status = 'tersedia' ORDER BY RAND() LIMIT 3");
      ?>
      
      <div class="row">
        <?php if (count($popular_cars) > 0): ?>
          <?php foreach ($popular_cars as $car): ?>
            <div class="col-md-4 mb-4">
              <div class="car-card">
                <img src="Picture/<?php echo $car['foto']; ?>" class="car-image" alt="<?php echo $car['nama_mobil']; ?>"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIyMCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
                
                <div class="car-body">
                  <h5 class="car-name"><?php echo $car['brand'] . ' ' . $car['nama_mobil']; ?></h5>
                  
                  <div class="car-specs">
                    <span class="spec-item">
                      <i class="bi bi-gear"></i><?php echo $car['transmisi']; ?>
                    </span>
                    <span class="spec-item">
                      <i class="bi bi-people"></i><?php echo $car['kapasitas_penumpang']; ?> Orang
                    </span>
                    <span class="spec-item">
                      <i class="bi bi-fuel-pump"></i><?php echo $car['jenis_bahan_bakar']; ?>
                    </span>
                  </div>

                  <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                      <div class="car-price"><?php echo format_rupiah($car['harga_per_hari']); ?></div>
                      <small class="text-muted">per hari</small>
                    </div>
                    <a href="mobil/index.php" class="btn btn-primary-custom">
                      Lihat Detail
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12 text-center">
            <p class="text-muted">Tidak ada mobil tersedia saat ini</p>
          </div>
        <?php endif; ?>
      </div>

      <div class="text-center mt-4">
        <a href="mobil/index.php" class="btn btn-primary-custom btn-lg">
          <i class="bi bi-arrow-right-circle me-2"></i>Lihat Semua Mobil
        </a>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <h2 class="cta-title">Siap Memulai Perjalanan Anda?</h2>
      <p class="cta-subtitle">Booking sekarang dan dapatkan pengalaman sewa mobil terbaik!</p>
      <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
        <a href="mobil/index.php" class="btn btn-primary-custom btn-lg">
          <i class="bi bi-car-front me-2"></i>Pesan Mobil Sekarang
        </a>
      <?php else: ?>
        <a href="register.php" class="btn btn-primary-custom btn-lg me-3">
          <i class="bi bi-person-plus me-2"></i>Daftar Gratis
        </a>
        <a href="mobil/index.php" class="btn btn-outline-custom btn-lg">
          <i class="bi bi-car-front me-2"></i>Lihat Mobil
        </a>
      <?php endif; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../templates/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
