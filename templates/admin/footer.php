<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/config.php';

$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'];
?>

<footer class="footer-section">
  <div class="container">
    <div class="row">

      <!-- Company Info -->
      <div class="col-md-4 mb-4">
        <h5 class="footer-title">Sovereign Car Rental</h5>
        <p class="footer-text">
          Penyedia layanan rental mobil terpercaya dengan berbagai pilihan kendaraan berkualitas untuk kebutuhan perjalanan Anda.
        </p>

        <div class="social-icons">
          <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" title="Twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-4">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="footer-links">

          <li>
            <a href="<?php echo BASE_URL; ?>/index.php">
              <i class="bi bi-house-door me-2"></i>Beranda
            </a>
          </li>

          <li>
            <a href="<?php echo BASE_URL; ?>/mobil/index.php">
              <i class="bi bi-car-front me-2"></i>Daftar Mobil
            </a>
          </li>

          <li>
            <a href="<?php echo BASE_URL; ?>/user/about.php">
              <i class="bi bi-info-circle me-2"></i>Tentang Kami
            </a>
          </li>

          <?php if ($is_logged_in): ?>
            <li>
              <a href="<?php echo BASE_URL; ?>/user/pesanan.php">
                <i class="bi bi-receipt me-2"></i>Pesanan Saya
              </a>
            </li>

            <li>
              <a href="<?php echo BASE_URL; ?>/user/user-profile.php">
                <i class="bi bi-person me-2"></i>Profil Saya
              </a>
            </li>
          <?php else: ?>
            <li>
              <a href="<?php echo BASE_URL; ?>/user/login.php">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
              </a>
            </li>

            <li>
              <a href="<?php echo BASE_URL; ?>/user/register.php">
                <i class="bi bi-person-plus me-2"></i>Daftar
              </a>
            </li>
          <?php endif; ?>

        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 mb-4">
        <h5 class="footer-title">Hubungi Kami</h5>
        <ul class="footer-links">
          <li><i class="bi bi-geo-alt-fill me-2"></i>Jl. Raya Rental No. 123, Surabaya</li>
          <li><i class="bi bi-telephone-fill me-2"></i>+62 812-3456-7890</li>
          <li><i class="bi bi-envelope-fill me-2"></i>info@sovereign-rental.com</li>
          <li><i class="bi bi-clock-fill me-2"></i>Senin - Minggu: 08.00 - 20.00 WIB</li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Sovereign Car Rental. All Rights Reserved. Made with 
        <i class="bi bi-heart-fill text-danger"></i> in Indonesia
      </p>
    </div>
  </div>
</footer>

<style>
.footer-section {
  background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
  color: white;
  padding: 50px 0 20px;
  margin-top: 80px;
}

.footer-title {
  font-weight: 700;
  margin-bottom: 20px;
  font-size: 1.3rem;
  color: white;
}

.footer-text {
  color: rgba(255, 255, 255, 0.85);
  line-height: 1.8;
  margin-bottom: 20px;
}

.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-links li {
  margin-bottom: 12px;
}

.footer-links a, .footer-links li {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
}

.footer-links a:hover {
  color: white;
  padding-left: 8px;
}

.social-icons {
  margin-top: 20px;
  display: flex;
  gap: 10px;
}

.social-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  color: white;
  font-size: 1.2rem;
  transition: all 0.3s ease;
  text-decoration: none;
}

.social-icons a:hover {
  background-color: white;
  color: #360303;
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
}

.footer-bottom {
  text-align: center;
  padding-top: 30px;
  margin-top: 40px;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.9rem;
}

.footer-bottom i.bi-heart-fill {
  animation: heartbeat 1.5s ease-in-out infinite;
}

@keyframes heartbeat {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}
</style>
