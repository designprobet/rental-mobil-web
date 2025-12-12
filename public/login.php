<?php
session_start();

// FIXED PATHS (file ini berada di: /public/login.php)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// If already logged in, redirect to index (user dashboard)
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        $result = login_user($email, $password);
        
        if ($result['success']) {
            // Set session
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_nama'] = $result['user']['nama'];
            $_SESSION['user_email'] = $result['user']['email'];
            $_SESSION['user_logged_in'] = true;
            
            // Redirect to previous page or index
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
            header("Location: $redirect");
            exit();
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
    }
    .login-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      width: 450px;
      padding: 50px 40px;
      animation: fadeInUp 0.6s ease;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .logo-section {
      text-align: center;
      margin-bottom: 40px;
    }
    .logo-section h1 {
      font-family: 'Emblema One', cursive;
      font-size: 2.5rem;
      color: #360303;
      margin-bottom: 5px;
    }
    .logo-section p {
      color: #666;
      font-size: 1rem;
    }
    .form-control:focus {
      border-color: #360303;
      box-shadow: 0 0 0 0.25rem rgba(54, 3, 3, 0.25);
    }
    .btn-maroon {
      background-color: #360303;
      color: white;
      padding: 12px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-maroon:hover {
      background-color: #6a0b0b;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }
    .form-label {
      font-weight: 600;
      color: #360303;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo-section">
      <h1>SOVEREIGN</h1>
      <p>Login ke Akun Anda</p>
    </div>
    
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-envelope-fill me-2"></i>Email
        </label>
        <input type="email" class="form-control" name="email" 
               placeholder="Masukkan email" required autofocus>
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-lock-fill me-2"></i>Password
        </label>
        <input type="password" class="form-control" name="password" 
               placeholder="Masukkan password" required>
      </div>
      
      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-maroon">
          <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </button>
      </div>
    </form>
    
    <div class="text-center">
      <p class="mb-2">Belum punya akun? <a href="signup.php" style="color: #360303; font-weight: 600;">Daftar</a></p>

      <!-- PERBAIKAN PATH: kembali ke /public/index.php -->
      <a href="index.php" style="color: #666; text-decoration: none;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</body>
</html>
