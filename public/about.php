<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #fff;
    }

    .about-hero {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      color: white;
      padding: 100px 0 80px;
      margin-top: 70px;
      text-align: center;
    }

    .about-hero h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .about-hero p {
      font-size: 1.2rem;
      opacity: 0.95;
      max-width: 700px;
      margin: 0 auto;
    }

    .about-section {
      padding: 80px 0;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 20px;
    }

    .section-subtitle {
      font-size: 1.1rem;
      color: #666;
      margin-bottom: 40px;
      line-height: 1.8;
    }

    .value-card {
      background: white;
      border-radius: 15px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      height: 100%;
      transition: all 0.3s ease;
    }

    .value-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 5px 30px rgba(54, 3, 3, 0.15);
    }

    .value-icon {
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

    .value-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 15px;
    }

    .value-description {
      color: #666;
      line-height: 1.8;
    }

    .team-section {
      background-color: #f8f9fa;
      padding: 80px 0;
    }

    .team-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .team-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 5px 30px rgba(54, 3, 3, 0.15);
    }

    .team-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      margin: 0 auto 20px;
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: white;
      font-weight: 700;
    }

    .team-name {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 5px;
    }

    .team-position {
      color: #666;
      margin-bottom: 15px;
    }

    .timeline {
      position: relative;
      padding: 50px 0;
    }

    .timeline-item {
      display: flex;
      margin-bottom: 40px;
      position: relative;
    }

    .timeline-year {
      width: 120px;
      font-size: 2rem;
      font-weight: 700;
      color: #360303;
      flex-shrink: 0;
    }

    .timeline-content {
      flex: 1;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
      margin-left: 30px;
    }

    .timeline-content h4 {
      font-weight: 700;
      color: #360303;
      margin-bottom: 10px;
    }

    .contact-section {
      padding: 80px 0;
      background-color: #f8f9fa;
    }

    .contact-card {
      background: white;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      text-align: center;
      transition: all 0.3s ease;
    }

    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 25px rgba(54, 3, 3, 0.15);
    }

    .contact-icon {
      font-size: 3rem;
      color: #360303;
      margin-bottom: 20px;
    }

    .contact-title {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 10px;
    }

    .contact-info {
      color: #666;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

  <!-- NAVBAR: FIXED PATH -->
  <?php include __DIR__ . '/../templates/admin/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="about-hero">
    <div class="container">
      <h1>Tentang Sovereign Car Rental</h1>
      <p>
        Kami adalah penyedia layanan rental mobil terpercaya di Indonesia dengan komitmen 
        memberikan pengalaman perjalanan terbaik untuk setiap pelanggan kami.
      </p>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4">
          <h2 class="section-title">Siapa Kami?</h2>
          <p class="section-subtitle">
            Sovereign Car Rental adalah perusahaan penyedia jasa rental mobil yang telah 
            berpengalaman lebih dari 10 tahun melayani ribuan pelanggan di seluruh Indonesia. 
            Kami menyediakan berbagai jenis kendaraan berkualitas dengan harga terjangkau 
            dan pelayanan profesional.
          </p>
          <p class="section-subtitle">
            Dengan armada yang terawat, supir berpengalaman, dan customer service yang siap 
            membantu 24/7, kami berkomitmen untuk memberikan pengalaman sewa mobil yang 
            mudah, aman, dan menyenangkan.
          </p>
        </div>
        <div class="col-lg-6 mb-4 text-center">
          <img src="Picture/about-image.png" alt="About Us" class="img-fluid rounded shadow"
               onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjQwMCIgZmlsbD0iI2YwZjBmMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjQiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5BYm91dCBJbWFnZTwvdGV4dD48L3N2Zz4='">
        </div>
      </div>
    </div>
  </section>

  <!-- Values Section -->
  <section class="about-section" style="background-color: #f8f9fa;">
    <div class="container">
      <h2 class="section-title text-center">Nilai-Nilai Kami</h2>
      <p class="text-center section-subtitle">Prinsip yang menjadi fondasi pelayanan kami</p>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-award"></i>
            </div>
            <h4 class="value-title">Profesionalisme</h4>
            <p class="value-description">
              Kami berkomitmen memberikan pelayanan profesional dengan standar tertinggi 
              untuk kepuasan setiap pelanggan.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-heart"></i>
            </div>
            <h4 class="value-title">Kepercayaan</h4>
            <p class="value-description">
              Membangun hubungan jangka panjang dengan pelanggan melalui transparansi 
              dan kejujuran dalam setiap layanan.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="value-card">
            <div class="value-icon">
              <i class="bi bi-lightning"></i>
            </div>
            <h4 class="value-title">Inovasi</h4>
            <p class="value-description">
              Terus berinovasi dengan teknologi terkini untuk memberikan kemudahan 
              booking dan pengalaman yang LEBIH baik.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Timeline Section -->
  <section class="about-section">
    <div class="container">
      <h2 class="section-title text-center">Perjalanan Kami</h2>
      <p class="text-center section-subtitle mb-5">Milestone penting dalam sejarah Sovereign</p>
      
      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-year">2014</div>
          <div class="timeline-content">
            <h4>Pendirian Perusahaan</h4>
            <p>Sovereign Car Rental didirikan di Surabaya dengan 10 unit mobil dan 3 karyawan.</p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-year">2017</div>
          <div class="timeline-content">
            <h4>Ekspansi Nasional</h4>
            <p>Membuka cabang di 10 kota besar Indonesia dengan armada lebih dari 200 mobil.</p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-year">2020</div>
          <div class="timeline-content">
            <h4>Platform Digital</h4>
            <p>Meluncurkan sistem booking online untuk kemudahan pelanggan.</p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-year">2024</div>
          <div class="timeline-content">
            <h4>10 Tahun Melayani</h4>
            <p>Merayakan 10 tahun dengan lebih dari 500 mobil dan 10.000+ pelanggan puas.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section">
    <div class="container">
      <h2 class="section-title text-center">Tim Kami</h2>
      <p class="text-center section-subtitle mb-5">Orang-orang hebat di balik pelayanan kami</p>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="team-card">
            <div class="team-avatar">JD</div>
            <h5 class="team-name">John Doe</h5>
            <p class="team-position">CEO & Founder</p>
            <p class="value-description">
              Visioner yang memimpin Sovereign dengan dedikasi penuh untuk kepuasan pelanggan.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="team-card">
            <div class="team-avatar">JS</div>
            <h5 class="team-name">Jane Smith</h5>
            <p class="team-position">Operations Manager</p>
            <p class="value-description">
              Memastikan operasional berjalan lancar dan efisien di seluruh cabang.
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="team-card">
            <div class="team-avatar">AB</div>
            <h5 class="team-name">Ahmad Budi</h5>
            <p class="team-position">Customer Service Head</p>
            <p class="value-description">
              Memimpin tim customer service yang ramah dan responsif 24/7.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-section">
    <div class="container">
      <h2 class="section-title text-center">Hubungi Kami</h2>
      <p class="text-center section-subtitle mb-5">Kami siap membantu Anda kapan saja</p>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="bi bi-geo-alt"></i>
            </div>
            <h5 class="contact-title">Alamat</h5>
            <p class="contact-info">
              Jl. Raya Rental No. 123<br>
              Surabaya, Jawa Timur<br>
              Indonesia 60123
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="bi bi-telephone"></i>
            </div>
            <h5 class="contact-title">Telepon</h5>
            <p class="contact-info">
              +62 812-3456-7890<br>
              +62 31-1234-5678<br>
              <small class="text-muted">(24/7 Customer Service)</small>
            </p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="bi bi-envelope"></i>
            </div>
            <h5 class="contact-title">Email</h5>
            <p class="contact-info">
              info@sovereign-rental.com<br>
              support@sovereign-rental.com<br>
              <small class="text-muted">(Respon dalam 1 jam)</small>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER: FIXED PATH -->
  <?php include __DIR__ . '/../templates/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
