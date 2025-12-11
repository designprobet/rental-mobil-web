<?php
// Mulai session
session_start();

// Include koneksi database
require_once 'koneksi.php';

// Cek apakah user sudah login
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sovereign - Mazda 6 2.5L</title>
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/booking.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  
  <?php include 'navbar.php'; ?>

  <!-- === MAIN CONTENT === -->
  <main class="car-detail container">

    <div class="car-layout">
      <!-- Left Side - Car Image & Price -->
      <div class="left-side">
        <div class="car-image-box">
          <img src="Picture/mazda-6.png" alt="Mazda 6" class="main-car-image">
        </div>
        <div class="price-action">
          <div class="price-box">
            <h2 class="price">Rp 5.700.000<span>/day</span></h2>
            <p class="price-note">*Termasuk asuransi dan layanan 24 jam</p>
          </div>
          <button onclick="handleRentNow()" class="btn rent-btn">Rent Now</button>
        </div>
      </div>

      <!-- Right Side - Car Info -->
      <div class="right-side">
        <div class="car-header">
          <h1 class="car-title">Mazda 6 2.5L</h1>
          <div class="rating">
            <i class='bx bxs-star'></i>
            <i class='bx bxs-star'></i>
            <i class='bx bxs-star'></i>
            <i class='bx bxs-star'></i>
            <i class='bx bxs-star-half'></i>
            <span>4.8 / 5</span>
          </div>
          <p class="car-desc">
            Sedan premium dengan kenyamanan tinggi dan performa halus. Didesain elegan dengan interior kulit premium serta sistem hiburan modern.
          </p>
        </div>

        <div class="specifications">
          <div class="spec-grid">
            <div class="spec-item">
              <i class='bx bxs-car'></i>
              <div class="spec-info">
                <span class="spec-value">2500 cc</span>
                <span class="spec-label">Engine</span>
              </div>
            </div>
            <div class="spec-item">
              <i class='bx bxs-gas-pump'></i>
              <div class="spec-info">
                <span class="spec-value">8.5 L/100km</span>
                <span class="spec-label">Consumption</span>
              </div>
            </div>
            <div class="spec-item">
              <i class='bx bxs-timer'></i>
              <div class="spec-info">
                <span class="spec-value">7.5s</span>
                <span class="spec-label">0-100 km/h</span>
              </div>
            </div>
            <div class="spec-item">
              <i class='bx bxs-user'></i>
              <div class="spec-info">
                <span class="spec-value">5 Seats</span>
                <span class="spec-label">Capacity</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>

  <?php include 'footer.php'; ?>

  <script>
    // Cek status login dari PHP
    const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;

    function handleRentNow() {
      if (!isLoggedIn) {
        // User belum login, tampilkan alert
        Swal.fire({
          icon: 'warning',
          title: 'Login Required',
          text: 'Anda harus login terlebih dahulu untuk melakukan pemesanan',
          showCancelButton: true,
          confirmButtonText: 'Login',
          cancelButtonText: 'Sign Up',
          confirmButtonColor: '#360303',
          cancelButtonColor: '#6a0b0b',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            // Redirect ke halaman login
            window.location.href = 'login.php?redirect=booking.php';
          } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Redirect ke halaman signup
            window.location.href = 'signup.php?redirect=booking.php';
          }
        });
      } else {
        // User sudah login, lanjut ke payment
        window.location.href = 'payment.php';
      }
    }
  </script>
  
  <script src="js/booking.js" defer></script>
</body>
</html>