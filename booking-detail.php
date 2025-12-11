<?php
// Converted from HTML to PHP
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sovereign - Detail Pemesanan</title>
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/booking-detail.css">
  <style>
    /* Simple Header with Logo and Back Button */
    .simple-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: rgba(0, 0, 0, 0.95);
      padding: 20px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      z-index: 100;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .simple-header .logo {
      font-family: 'Emblema One', cursive;
      font-size: 1.8rem;
      color: white;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-decoration: none;
    }

    .simple-header .logo span {
      color: #360303;
    }

    .back-button {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.1);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .back-button:hover {
      background: rgba(255, 255, 255, 0.2);
      border-color: #360303;
      transform: translateX(-3px);
    }

    .back-button i {
      font-size: 20px;
    }

    /* Adjust body padding for fixed header */
    body {
      padding-top: 80px;
    }

    /* Adjust progress margin */
    .progress {
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      .simple-header {
        padding: 15px 20px;
      }

      .simple-header .logo {
        font-size: 1.4rem;
      }

      .back-button {
        padding: 8px 16px;
        font-size: 0.9rem;
      }

      body {
        padding-top: 70px;
      }

      .progress {
        margin-top: 30px;
      }
    }

    @media (max-width: 480px) {
      .simple-header {
        flex-direction: column;
        gap: 10px;
        padding: 15px;
      }

      .back-button {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <!-- Simple Header with Logo and Back Button -->
  <div class="simple-header">
    <a href="index.php" class="logo">SOVEREIGN<span>.</span></a>
    <a href="pesanan.php" class="back-button">
      <i class='bx bx-arrow-back'></i>
      <span>Kembali</span>
    </a>
  </div>

  <!-- Progress / Stepper -->
  <div class="progress container">
    <div class="progress-steps">
      <div class="step completed">
        <div class="step-circle">1</div>
        <div class="step-title">Pemesanan</div>
        <div class="step-date">Oct 24</div>
      </div>
      <div class="step completed">
        <div class="step-circle">2</div>
        <div class="step-title">Pembayaran</div>
        <div class="step-date">Oct 30</div>
      </div>
      <div class="step active">
        <div class="step-circle">3</div>
        <div class="step-title">Penjemputan</div>
        <div class="step-date">Nov 01</div>
      </div>
    </div>
  </div>

  <main class="ticket-container">
    <section class="ticket-card" id="ticketCard">
      <div class="ticket-edge left"></div>

      <div class="ticket-left">
        <h2 class="car-name">Mazda 6 2023</h2>
        <p class="renter-name" id="renterName">Nama Penyewa</p>
        <p class="renter-contact" id="renterContact">Email • No HP</p>

        <div class="divider"></div>

        <div class="info-line"><span>Pick Up</span><strong id="pickupDate">-</strong></div>
        <div class="info-line"><span>Return</span><strong id="returnDate">-</strong></div>
        <div class="info-line"><span>Durasi</span><strong id="rentalDuration">-</strong></div>
        <div class="info-line"><span>Lokasi Pengambilan</span><strong id="pickupOption">-</strong></div>
        <div class="info-line"><span>Layanan</span><strong id="serviceType">-</strong></div>
        <div class="info-line"><span>Tipe Sewa</span><strong id="rentalType">-</strong></div>

        <div class="divider"></div>

        <div class="info-line"><span>Total Sewa</span><strong id="totalSewa">Rp -</strong></div>
        <div class="info-line"><span>Deposit</span><strong id="depositAmount">Rp -</strong></div>
        <div class="info-line"><span>Total (inkl. Deposit)</span><strong id="totalPrice">Rp -</strong></div>

        <div class="divider"></div>

        <div id="driverInfo" class="driver-info hidden">
          <h3>Supir</h3>
          <img id="driverPhoto" src="img/driver.png" alt="Driver" class="driver-photo">
          <p><strong>Nama:</strong> <span id="driverName">-</span></p>
          <p><strong>Pengalaman:</strong> <span id="driverExp">-</span></p>
        </div>

        <div id="carInfo" class="car-info">
          <h3>Mobil</h3>
          <p><strong>No. Plat:</strong> <span id="plateNumber">B 1234 SOV</span></p>
          <p><strong>Warna:</strong> <span id="carColor">Hitam Metalik</span></p>
        </div>
      </div>

      <div class="ticket-right">
        <div class="invoice-image-preview" id="invoiceImagePreview">
          <canvas id="invoiceCanvas" width="400" height="600"></canvas>
        </div>

        <button id="downloadPdf" class="btn btn-primary">
          <i class='bx bx-download'></i> Download PDF
        </button>
        <button id="sendEmail" class="btn btn-secondary">
          <i class='bx bx-envelope'></i> Kirim ke Email
        </button>
      </div>

      <div class="ticket-edge right"></div>
    </section>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/booking-detail.js" defer></script>

  <?php include 'footer.php'; ?>
</body>
</html>