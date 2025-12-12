<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'];
$user_nama = $is_logged_in ? $_SESSION['user_nama'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    #navbar {
      background-color: #360303;
      padding: 15px 0;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-family: "Emblema One", cursive;
      font-size: 2rem;
      font-weight: 700;
      color: white !important;
      transition: transform 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
    }

    .nav-link {
      color: white !important;
      margin: 0 10px;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 50%;
      background-color: white;
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .nav-link.active {
      font-weight: bold;
    }

    .btn-login {
      background-color: white;
      color: #360303;
      padding: 8px 25px;
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: 2px solid white;
    }

    .btn-login:hover {
      background-color: transparent;
      color: white;
      transform: translateY(-2px);
    }

    .dropdown-menu {
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
      border: none;
    }

    .dropdown-item {
      padding: 10px 20px;
      transition: all 0.3s ease;
    }

    .dropdown-item:hover {
      background-color: #f8f9fa;
      padding-left: 25px;
    }

    .dropdown-item i {
      width: 20px;
    }

    .user-dropdown {
      color: white !important;
      font-weight: 500;
      padding: 8px 15px;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .user-dropdown:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
  </style>
</head>
<body>
  <header id="navbar">
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand" href="index.php">Sovereign</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background-color: white;">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
              <a class="nav-link active" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="mobil.php">Mobil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.php">Tentang</a>
            </li>
            
            <?php if ($is_logged_in): ?>
              <!-- User Logged In -->
              <li class="nav-item">
                <a class="nav-link" href="pesanan.php">Pesanan Saya</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle user-dropdown" href="#" role="button" data-bs-toggle="dropdown">
                  <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($user_nama); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="user-profile.php"><i class="bi bi-person"></i>Profil Saya</a></li>
                  <li><a class="dropdown-item" href="pesanan.php"><i class="bi bi-receipt"></i>Pesanan Saya</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a></li>
                </ul>
              </li>
            <?php else: ?>
              <!-- User Not Logged In -->
              <li class="nav-item">
                <a class="nav-link" href="login.php">Login</a>
              </li>
              <li class="nav-item">
                <a class="btn btn-login" href="register.php">Daftar</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>