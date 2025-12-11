<?php
// Converted from HTML to PHP
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sovereign – Detail Pemesanan</title>
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/payment.css" />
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
    <a href="booking.php" class="back-button">
      <i class='bx bx-arrow-back'></i>
      <span>Kembali</span>
    </a>
  </div>

  <!-- Progress / Stepper -->
  <div class="progress container">
    <div class="progress-steps">
      <div class="step completed" id="step1">
        <div class="step-circle">1</div>
        <div class="step-title">Pemesanan</div>
        <div class="step-date">Nov 03</div>
      </div>
      <div class="step active" id="step2">
        <div class="step-circle">2</div>
        <div class="step-title">Pembayaran</div>
        <div class="step-date">Nov 03</div>
      </div>
      <div class="step" id="step3">
        <div class="step-circle">3</div>
        <div class="step-title">Penjemputan</div>
        <div class="step-date">Nov 05</div>
      </div>
    </div>
  </div>

  <main class="layout">
    <!-- LEFT PANEL -->
    <section class="panel panel-left">
      <h2 class="panel-title">Detail Pemesan & Penyewaan</h2>
      <form id="orderForm" class="form" autocomplete="off">
        <label>Nama Lengkap
          <input id="name" type="text" placeholder="Nama sesuai KTP" required />
        </label>
        <label>Email
          <input id="email" type="email" placeholder="email@contoh.com" required />
        </label>
        <label>No. HP
          <input id="phone" type="tel" placeholder="+62 8xx xxxx xxxx" required />
        </label>

        <hr class="sep" />

        <label>Pick-up Option
          <select id="pickupOption">
            <option value="office">Ambil di Kantor</option>
            <option value="deliver">Diantarkan (+Rp 50.000)</option>
          </select>
        </label>

        <label>Pick-up (Tanggal & Jam)
          <input id="pickup" type="datetime-local" required />
        </label>
        <label>Return (Tanggal & Jam)
          <input id="return" type="datetime-local" required />
        </label>

        <label>Layanan
          <select id="service">
            <option value="basic">Tanpa Sopir</option>
            <option value="driver">Dengan Sopir (+Rp 350.000)</option>
          </select>
        </label>

        <label>Tipe Sewa
          <select id="rentalType">
            <option value="shortterm">Short Term</option>
            <option value="longterm">Long Term</option>
            <option value="charter">Charter</option>
            <option value="chauffeur">Chauffeur</option>
            <option value="corporate">Corporate</option>
          </select>
        </label>

        <label>Upload KTP (foto)
          <input id="ktp" type="file" accept="image/*" />
          <div id="ktpPreview" class="file-preview">Belum ada file</div>
        </label>

        <label>Upload SIM (foto)
          <input id="sim" type="file" accept="image/*" />
          <div id="simPreview" class="file-preview">Belum ada file</div>
        </label>

        <label>Request Khusus
          <textarea id="specialRequest" placeholder="Contoh: kursi bayi, permintaan lain"></textarea>
        </label>

        <div class="mini-note">
          Harga Mazda 6: <strong>Rp 5.700.000 / 24 jam</strong><br />
          Overtime Rp 500.000 / jam. Deposit wajib Rp 500.000.
        </div>

        <div class="form-actions">
          <button type="button" id="previewBtn" class="btn primary">Perbarui Ringkasan</button>
          <button type="button" id="submitBtn" class="btn primary outline">Konfirmasi & Lanjut Bayar</button>
          <button type="button" id="resetBtn" class="btn ghost">Reset</button>
        </div>
      </form>
    </section>

    <!-- CENTER SUMMARY -->
    <section class="panel panel-center">
      <div class="summary-card">
        <div class="summary-top">
          <div class="car-thumb">
            <img src="Picture/mazda-6.png" alt="Mazda 6">
          </div>
          <div class="car-info">
            <div class="car-category">Sedan Premium • Automatic • Petrol</div>
            <div class="car-name">Mazda 6 2023</div>
            <div class="rating">
              <i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bx-star"></i> 4.2
            </div>
          </div>
        </div>

        <div class="summary-body">
          <div class="line"><span>Nama</span><span id="sumName">-</span></div>
          <div class="line"><span>HP</span><span id="sumPhone">-</span></div>
          <div class="line"><span>Pick-up</span><span id="sumPickup">-</span></div>
          <div class="line"><span>Return</span><span id="sumReturn">-</span></div>
          <div class="line"><span>Durasi</span><span id="sumDuration">-</span></div>
          <div class="line"><span>Pick-up Option</span><span id="sumPickupOpt">-</span></div>
          <div class="line"><span>Layanan</span><span id="sumService">-</span></div>
          <div class="line"><span>Tipe Sewa</span><span id="sumType">-</span></div>
          <div class="line"><span>Request Khusus</span><span id="sumRequest">-</span></div>
          <hr>
          <div id="costBreak" class="cost-break"></div>
        </div>

        <div class="summary-footer">
          <div class="total-label">Total (inkl. deposit)</div>
          <div class="total-value" id="sumTotal">Rp 0</div>
        </div>
      </div>
    </section>

    <!-- RIGHT PAYMENT -->
    <aside class="panel panel-right">
      <h3 class="panel-title">Pembayaran</h3>
      <!-- payment methods & bank list removed per user request -->

      <div class="pay-note">Deposit wajib <strong>Rp 500.000</strong>. Pastikan bukti pembayaran disimpan.</div>
    </aside>
  </main>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/payment.js" defer></script>
</body>
</html>