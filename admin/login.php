<?php
// Converted from HTML to PHP
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sovereign Administrator</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      background-color: #5c1c1c; /* maroon */
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
    }
    .login-card {
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      width: 400px;
      padding: 40px 30px;
    }
    .login-card h3 {
      color: #5c1c1c;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }
    .btn-maroon {
      background-color: #5c1c1c;
      color: white;
      transition: 0.3s;
    }
    .btn-maroon:hover {
      background-color: #7a2a2a;
      color: #fff;
    }
    .form-control:focus {
      border-color: #5c1c1c;
      box-shadow: 0 0 0 0.2rem rgba(92, 28, 28, 0.25);
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3><i class="bi bi-car-front-fill me-2"></i>Login Admin</h3>
    <form id="formLogin">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" class="form-control" id="username" placeholder="Masukkan username">
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Masukkan password">
      </div>
      <div class="d-grid mt-4">
        <button type="button" id="btnLogin" class="btn btn-maroon">Login</button>
      </div>
    </form>
  </div>

  <script>
    const btnLogin = document.getElementById('btnLogin');

    btnLogin.addEventListener('click', () => {
      const user = document.getElementById('username').value.trim();
      const pass = document.getElementById('password').value.trim();

      if (user === '' || pass === '') {
        alert('Username dan password wajib diisi!');
      } else {
        // Simulasi login berhasil
        window.location.href = 'index.php';
      }
    });
  </script>

</body>
</html>
