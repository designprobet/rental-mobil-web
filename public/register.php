<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// If already logged in, redirect to index
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($nama) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } else {
        $result = register_user($nama, $email, $phone, $password);
        
        if ($result['success']) {
            $success = 'Registrasi berhasil! Silahkan login.';
            // Auto redirect after 2 seconds
            header("refresh:2;url=login.php");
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
  <title>Register - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
    }
    .register-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      width: 500px;
      padding: 40px;
      animation: fadeInUp 0.6s ease;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .logo-section {
      text-align: center;
      margin-bottom: 30px;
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
  <div class="register-card">
    <div class="logo-section">
      <h1>SOVEREIGN</h1>
      <p>Daftar Akun Baru</p>
    </div>
    
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo $success; ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-person-fill me-2"></i>Nama Lengkap
        </label>
        <input type="text" class="form-control" name="nama" 
               placeholder="Masukkan nama lengkap" required
               value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-envelope-fill me-2"></i>Email
        </label>
        <input type="email" class="form-control" name="email" 
               placeholder="nama@email.com" required
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-phone-fill me-2"></i>No. Telepon
        </label>
        <input type="tel" class="form-control" name="phone" 
               placeholder="08xxxxxxxxxx" required
               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-lock-fill me-2"></i>Password
        </label>
        <input type="password" class="form-control" name="password" 
               placeholder="Minimal 6 karakter" required>
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="bi bi-lock-fill me-2"></i>Konfirmasi Password
        </label>
        <input type="password" class="form-control" name="confirm_password" 
               placeholder="Ketik ulang password" required>
      </div>
      
      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-maroon">
          <i class="bi bi-person-plus me-2"></i>Daftar
        </button>
      </div>
    </form>
    
    <div class="text-center">
      <p class="mb-2">Sudah punya akun? <a href="login.php" style="color: #360303; font-weight: 600;">Login</a></p>
      <a href="index.php" style="color: #666; text-decoration: none;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</body>
</html>
