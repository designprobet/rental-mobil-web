<?php
// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek status login
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>

<!-- Header -->
<header>
  <div class="nav container">
    <!-- Logo -->
    <a href="index.php" class="logo">Sovereign<span>.</span></a>
    
    <!-- navbar -->
    <div class="navbar">
      <a href="index.php" class="nav-link">Home</a>
      <a href="index.php#trending" class="nav-link">Trending</a>
      <a href="rentals.php" class="nav-link">Cars</a>
      <a href="index.php#team" class="nav-link">Team</a>
      <a href="index.php#reviews" class="nav-link">Reviews</a>
    </div>
    
    <!-- Nav Icons -->
    <div class="nav-icon">
      <a href="#"><i class='bx bx-search'></i></a>
      
      <!-- User Icon with Dropdown -->
      <div class="user-dropdown">
        <a href="#" class="user-icon"><i class='bx bx-user'></i></a>
        
        <!-- Dropdown Menu -->
        <div class="dropdown-menu">
          <?php if ($isLoggedIn): ?>
            <!-- Menu untuk user yang sudah login -->
            <div class="dropdown-header">
              <i class='bx bx-user-circle'></i>
              <span><?php echo htmlspecialchars($userName); ?></span>
            </div>
            <a href="profile.php" class="dropdown-item">
              <i class='bx bx-edit'></i>
              <span>Edit Profile</span>
            </a>
            <a href="pesanan.php" class="dropdown-item">
              <i class='bx bx-car'></i>
              <span>Pesanan Saya</span>
            </a>
            <a href="riwayat.php" class="dropdown-item">
              <i class='bx bx-history'></i>
              <span>Riwayat</span>
            </a>
            <a href="review.php" class="dropdown-item">
              <i class='bx bx-star'></i>
              <span>Review</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout">
              <i class='bx bx-log-out'></i>
              <span>Logout</span>
            </a>
          <?php else: ?>
            <!-- Menu untuk user yang belum login -->
            <a href="login.php" class="dropdown-item">
              <i class='bx bx-log-in'></i>
              <span>Login</span>
            </a>
            <a href="signup.php" class="dropdown-item">
              <i class='bx bx-user-plus'></i>
              <span>Sign Up</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Menu Icon -->
      <div class="menu-icon">
        <div class="line1"></div>
        <div class="line2"></div>
        <div class="line3"></div>
      </div>
    </div>
  </div>
</header>

<!-- CSS untuk Dropdown yang Sudah Diperbaiki -->
<style>
/* User Dropdown Container */
.user-dropdown {
  position: relative;
}

.user-dropdown .user-icon {
  cursor: pointer;
  display: flex;
  align-items: center;
  padding: 8px;
  background: #360303;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.user-dropdown .user-icon:hover {
  background: #ffffff;
  transform: scale(1.05);
}

.user-dropdown .user-icon:hover i {
  color: #360303;
}

/* Dropdown Menu - Bentuk Oval dengan Background Hitam */
.dropdown-menu {
  position: absolute;
  top: calc(100% + 18px);
  right: 0;
  background: #000000; /* Background hitam */
  min-width: 240px;
  border-radius: 25px; /* Bentuk oval */
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.4);
  opacity: 0;
  visibility: hidden;
  transform: translateY(-15px);
  transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
  z-index: 1000;
  overflow: hidden;
  border: 2px solid rgba(54, 3, 3, 0.3); /* Border merah halus */
}

/* Arrow/Triangle untuk dropdown */
.dropdown-menu::before {
  content: '';
  position: absolute;
  top: -8px;
  right: 20px;
  width: 0;
  height: 0;
  border-left: 8px solid transparent;
  border-right: 8px solid transparent;
  border-bottom: 8px solid #000000;
}

/* Show dropdown on hover */
.user-dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

/* Dropdown Header - Warna Merah #360303 */
.dropdown-header {
  padding: 18px 20px;
  background: linear-gradient(135deg, #360303 0%, #5a0505 100%); /* Warna merah */
  color: white;
  display: flex;
  align-items: center;
  gap: 12px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.dropdown-header i {
  font-size: 36px;
  opacity: 0.95;
}

.dropdown-header span {
  font-weight: 600;
  font-size: 0.98rem;
  letter-spacing: 0.3px;
}

/* Dropdown Items */
.dropdown-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 20px;
  color: #ffffff; /* Text putih */
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: 0.92rem;
  font-weight: 500;
  position: relative;
  overflow: hidden;
}

/* Hover effect dengan animasi smooth */
.dropdown-item::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 0;
  height: 100%;
  background: linear-gradient(90deg, #360303, #5a0505); /* Warna merah gradient */
  transition: width 0.4s ease;
  z-index: -1;
}

.dropdown-item:hover::before {
  width: 100%;
}

.dropdown-item:hover {
  padding-left: 26px;
  color: #ffffff;
}

.dropdown-item i {
  font-size: 20px;
  color: #ffffff;
  transition: all 0.3s ease;
}

.dropdown-item:hover i {
  transform: scale(1.15) rotate(5deg);
}

.dropdown-item span {
  transition: all 0.3s ease;
}

.dropdown-item:hover span {
  letter-spacing: 0.5px;
}

/* Divider */
.dropdown-divider {
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(54, 3, 3, 0.4), transparent);
  margin: 10px 0;
}

/* Logout Item - Warna merah khusus */
.dropdown-item.logout {
  color: #ff6b6b;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  margin-top: 5px;
}

.dropdown-item.logout i {
  color: #ff6b6b;
}

.dropdown-item.logout::before {
  background: linear-gradient(90deg, #8b0000, #a52a2a);
}

.dropdown-item.logout:hover {
  color: #ffffff;
}

.dropdown-item.logout:hover i {
  color: #ffffff;
  animation: shake 0.5s ease;
}

/* Animation untuk logout icon */
@keyframes shake {
  0%, 100% { transform: translateX(0) scale(1.15); }
  25% { transform: translateX(-3px) scale(1.15); }
  75% { transform: translateX(3px) scale(1.15); }
}

/* Responsive */
@media (max-width: 620px) {
  .dropdown-menu {
    right: -10px;
    min-width: 220px;
    border-radius: 20px;
  }

  .dropdown-header {
    padding: 15px 18px;
  }

  .dropdown-header i {
    font-size: 32px;
  }

  .dropdown-item {
    padding: 12px 18px;
    font-size: 0.9rem;
  }

  .dropdown-item:hover {
    padding-left: 24px;
  }
}

/* Animation untuk mobile menu tetap sama */
@media (max-width: 620px) {
  .navbar.open-menu {
    display: flex;
    animation: slideDown 0.3s ease;
  }
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>

<!-- JavaScript untuk Mobile Menu -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const menuIcon = document.querySelector('.menu-icon');
  const navbar = document.querySelector('.navbar');
  
  if (menuIcon) {
    menuIcon.addEventListener('click', function() {
      navbar.classList.toggle('open-menu');
      menuIcon.classList.toggle('active');
    });
  }
  
  // Close menu on scroll
  window.addEventListener('scroll', function() {
    if (navbar.classList.contains('open-menu')) {
      navbar.classList.remove('open-menu');
      menuIcon.classList.remove('active');
    }
  });
  
  // Highlight active menu berdasarkan URL
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage || href.includes(currentPage)) {
      link.classList.add('active');
    }
  });
});
</script>