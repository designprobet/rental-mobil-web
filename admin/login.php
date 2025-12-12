<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_auth.php';


// Jika sudah login, redirect ke dashboard
if (is_admin_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

// Proses login
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $result = admin_login($username, $password);
        
        if ($result['success']) {
            header("Location: dashboard.php");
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin - Sovereign</title>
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
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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
    
    .alert {
      border-radius: 10px;
      border: none;
    }
    
    .form-label {
      font-weight: 600;
      color: #360303;
      margin-bottom: 8px;
    }
    
    .input-group {
      margin-bottom: 20px;
    }
    
    .back-link {
      text-align: center;
      margin-top: 20px;
    }
    
    .back-link a {
      color: #360303;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .back-link a:hover {
      color: #6a0b0b;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo-section">
      <h1>SOVEREIGN</h1>
      <p>Administrator Panel</p>
    </div>
    
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="input-group">
        <label class="form-label">
          <i class="bi bi-person-circle me-2"></i>Username
        </label>
        <input 
          type="text" 
          class="form-control" 
          name="username" 
          placeholder="Masukkan username"
          required
          autofocus
        >
      </div>
      
      <div class="input-group">
        <label class="form-label">
          <i class="bi bi-lock-fill me-2"></i>Password
        </label>
        <input 
          type="password" 
          class="form-control" 
          name="password" 
          placeholder="Masukkan password"
          required
        >
      </div>
      
      <div class="d-grid">
        <button type="submit" class="btn btn-maroon">
          <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </button>
      </div>
    </form>
    
    <div class="back-link">
      <a href="../index.php">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Website
      </a>
    </div>
    
    <!-- Demo Credentials Info -->
    <div class="alert alert-info mt-4" style="font-size: 0.85rem;">
      <strong>Demo Credentials:</strong><br>
      Username: <code>admin</code><br>
      Password: <code>admin123</code>
    </div>
  </div>
</body>
</html>