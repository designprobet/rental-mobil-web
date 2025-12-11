<?php
// Converted from HTML to PHP
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sovereign Administrator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 230px;
      background-color: #360303;
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      color: white;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: white;
      color: #360303;
      border-radius: 20px;
      margin: 5px 10px;
      padding: 10px 15px;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
    .btn-maroon {
      background-color: #5a1e1e;
      color: white;
    }
    .btn-maroon:hover {
      background-color: #7a2c2c;
      color: white;
    }
    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #360303;
      margin-bottom: 15px;
      cursor: pointer;
      transition: width 0.3s, height 0.3s;
    }
    .form-control-sm {
      font-size: 0.85rem;
    }
    .text-error {
      color: red;
      font-size: 0.8rem;
    }

    /* Responsive */
    @media (max-width: 992px) { /* tablet */
      .content {
        margin-left: 0;
        padding: 15px;
      }
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }
      .profile-img {
        width: 120px;
        height: 120px;
      }
    }
    @media (max-width: 576px) { /* mobile */
      .profile-img {
        width: 100px;
        height: 100px;
      }
      .card {
        margin: 0 !important;
      }
      .btn-back {
        width: 100% !important;
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div>
    <h5 class="text-center mb-4 fw-bold" style="font-family: 'Emblema One', cursive;"><span style="font-size: 2rem;">Sovereign</span> <span style="font-size: 1rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Administrator</span></h5>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="mobil.php"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
    <a href="fasilitas.php"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
    <a href="pesanan.php"><i class="bi bi-receipt me-2"></i>Pesanan</a>
    <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
    <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
    <a href="karyawan.php"><i class="bi bi-people me-2"></i>Karyawan</a>
  </div>
  <div class="p-3">
    <a href="login.php" class="btn btn-outline-light btn-sm w-100">
      <i class="bi bi-box-arrow-left me-1"></i>Logout
    </a>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top bg-white border-bottom" style="margin-left:240px;">
  <div class="container-fluid">
    <button class="btn btn-outline-secondary me-2" id="toggleSidebarBtn">
      <i class="bi bi-list"></i>
    </button>
    <div class="ms-auto dropdown me-3">
      <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
        <i class="bi bi-person-circle me-1"></i>Admin
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-lines-fill me-2"></i>Profile</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="login.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>


  <!-- Main Content -->
  <div class="content mt-5 pt-3">
    <h3 class="fw-bold mb-4 text-dark">Profile Admin</h3>

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
      <div class="card-body text-center">
        <img src="https://via.placeholder.com/150" alt="Foto Admin" class="profile-img" id="profileImg">
        <input type="file" id="fotoInput" accept="image/*" class="form-control form-control-sm mt-2">
        <h5 class="fw-bold mt-2 mb-0">Admin</h5>
        <small class="text-muted mb-3 d-block" id="emailDisplay">admin@example.com</small>

        <form id="formProfile" class="text-start mt-3">
          <div class="mb-3">
            <label class="form-label small mb-1">Nama Lengkap</label>
            <input type="text" class="form-control form-control-sm" id="namaAdmin" value="Admin">
          </div>
          <div class="mb-3">
            <label class="form-label small mb-1">Email</label>
            <input type="email" class="form-control form-control-sm" id="emailAdmin" value="admin@example.com">
          </div>
          <div class="mb-3">
            <label class="form-label small mb-1">Username</label>
            <input type="text" class="form-control form-control-sm" id="usernameAdmin" value="admin123">
          </div>
          <div class="mb-3">
            <label class="form-label small mb-1">Password Baru</label>
            <input type="password" class="form-control form-control-sm" id="passwordAdmin" placeholder="Minimal 8 karakter">
          </div>
          <div class="mb-3">
            <label class="form-label small mb-1">Konfirmasi Password</label>
            <input type="password" class="form-control form-control-sm" id="confirmPassword" placeholder="Ulangi password baru">
            <div class="text-error" id="passwordError"></div>
          </div>
          <button type="submit" class="btn btn-maroon w-100 btn-sm mt-2">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const formProfile = document.getElementById('formProfile');
    const profileImg = document.getElementById('profileImg');
    const fotoInput = document.getElementById('fotoInput');
    const passwordAdmin = document.getElementById('passwordAdmin');
    const confirmPassword = document.getElementById('confirmPassword');
    const passwordError = document.getElementById('passwordError');
    const emailAdmin = document.getElementById('emailAdmin');
    const emailDisplay = document.getElementById('emailDisplay');

    // Preview foto profil
    fotoInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          profileImg.src = e.target.result;
        }
        reader.readAsDataURL(file);
      }
    });

    // Validasi password
    function validatePassword() {
      passwordError.textContent = '';
      if (passwordAdmin.value.length > 0 && passwordAdmin.value.length < 8) {
        passwordError.textContent = 'Password minimal 8 karakter.';
        return false;
      }
      if (passwordAdmin.value !== confirmPassword.value) {
        passwordError.textContent = 'Password konfirmasi tidak cocok.';
        return false;
      }
      return true;
    }

    passwordAdmin.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validatePassword);

    // Simpan perubahan
    formProfile.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!validatePassword()) return;

      // Update tampilan email
      emailDisplay.textContent = emailAdmin.value;

      alert('Perubahan profile berhasil disimpan!');
      passwordAdmin.value = '';
      confirmPassword.value = '';
    });
  </script>
</body>
</html>

