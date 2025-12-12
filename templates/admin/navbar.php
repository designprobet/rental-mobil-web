<?php
/**
 * SOVEREIGN CAR RENTAL - Navbar Component
 * Unified navbar untuk semua halaman user
 * VERSION: FIXED - With BASE_URL absolute paths
 */

require_once __DIR__ . '/../../config/config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_nama = $is_logged_in ? $_SESSION['user_nama'] : '';

// Get current page for active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- ✅ SOVEREIGN UNIFIED NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light sovereign-navbar">
    <div class="container">
        
        <!-- Logo -->
        <a class="navbar-brand sovereign-logo" href="<?php echo BASE_URL; ?>/index.php">
            SOVEREIGN
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link sovereign-nav-item 
                       <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" 
                       href="<?php echo BASE_URL; ?>/index.php">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>

                <!-- Mobil -->
                <li class="nav-item">
                    <a class="nav-link sovereign-nav-item 
                       <?php echo strpos($_SERVER['REQUEST_URI'], '/mobil/') !== false ? 'active' : ''; ?>" 
                       href="<?php echo BASE_URL; ?>/mobil/index.php">
                        <i class="bi bi-car-front me-1"></i>Mobil
                    </a>
                </li>

                <!-- Tentang -->
                <li class="nav-item">
                    <a class="nav-link sovereign-nav-item 
                       <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" 
                       href="<?php echo BASE_URL; ?>/about.php">
                        <i class="bi bi-info-circle me-1"></i>Tentang
                    </a>
                </li>

                <?php if ($is_logged_in): ?>
                    <!-- ========================= -->
                    <!-- MENU JIKA SUDAH LOGIN -->
                    <!-- ========================= -->

                    <!-- Pesanan Saya -->
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item 
                           <?php echo $current_page == 'pesanan.php' ? 'active' : ''; ?>" 
                           href="<?php echo BASE_URL; ?>/user/pesanan.php">
                            <i class="bi bi-receipt me-1"></i>Pesanan
                        </a>
                    </li>

                    <!-- Tracking -->
                    <?php if (file_exists(PUBLIC_PATH . '/user/armada-tracking.php')): ?>
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item 
                           <?php echo $current_page == 'armada-tracking.php' ? 'active' : ''; ?>" 
                           href="<?php echo BASE_URL; ?>/user/armada-tracking.php">
                            <i class="bi bi-geo-alt me-1"></i>Tracking
                        </a>
                    </li>
                    <?php endif; ?>

                    <!-- Riwayat -->
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item 
                           <?php echo $current_page == 'riwayat.php' ? 'active' : ''; ?>" 
                           href="<?php echo BASE_URL; ?>/user/riwayat.php">
                            <i class="bi bi-clock-history me-1"></i>Riwayat
                        </a>
                    </li>

                    <!-- Dropdown User -->
                    <li class="nav-item dropdown">
                        <a class="nav-link sovereign-nav-item dropdown-toggle" href="#" id="userDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i><?php echo $user_nama; ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/user/profile.php">
                                    <i class="bi bi-person-lines-fill me-2"></i>Profile
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/user/user-profile.php">
                                    <i class="bi bi-gear me-2"></i>Pengaturan
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>/user/logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>
                    <!-- ========================= -->
                    <!-- MENU JIKA BELUM LOGIN -->
                    <!-- ========================= -->

                    <!-- Login -->
                    <li class="nav-item">
                        <a class="nav-link sovereign-nav-item" href="<?php echo BASE_URL; ?>/login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>

                    <!-- Register -->
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>/register.php" 
                           class="btn btn-sovereign btn-sovereign-sm ms-2">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- AUTO HIDE + SHADOW SCRIPT -->
<script>
let lastScrollTop = 0;
const navbar = document.querySelector('.sovereign-navbar');

window.addEventListener('scroll', function() {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    navbar.style.transform =
        (scrollTop > lastScrollTop && scrollTop > 100)
        ? 'translateY(-100%)'
        : 'translateY(0)';

    lastScrollTop = scrollTop;

    navbar.classList.toggle('shadow-sm', window.scrollY > 10);
});
</script>

<style>
.sovereign-navbar {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dropdown-menu {
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-md);
    margin-top: 0.5rem;
}

.dropdown-item {
    padding: 0.5rem 1rem;
    transition: var(--transition-fast);
}

.dropdown-item:hover {
    background-color: var(--sovereign-primary-lighter);
    color: var(--sovereign-primary);
}

.dropdown-item.text-danger:hover {
    background-color: #f8d7da;
    color: #721c24;
}

/* Mobile responsiveness */
@media (max-width: 991px) {
    .navbar-nav {
        padding-top: 1rem;
    }
    .nav-item {
        margin-bottom: 0.5rem;
    }
    .btn-sovereign-sm {
        width: 100%;
        margin-left: 0 !important;
        margin-top: 0.5rem;
    }
}
</style>
