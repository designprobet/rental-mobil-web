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
      transition: margin-left 0.3s ease;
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
      transition: all 0.3s ease;
      z-index: 1000;
    }
    .sidebar.hide {
      left: -230px;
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
      transition: margin-left 0.3s ease;
    }
    .content.expanded {
      margin-left: 20px;
    }
    .navbar {
      background-color: #fff;
      border-bottom: 1px solid #ddd;
      transition: margin-left 0.3s ease;
    }
    .navbar.expanded {
      margin-left: 0 !important;
    }
    .btn-maroon {
      background-color: #360303;
      color: white;
    }
    .btn-maroon:hover {
      background-color: #5a0a0a;
      color: white;
    }
    .btn-edit {
      background-color: #ffc107;
      color: #000;
    }
    .btn-delete {
      background-color: #dc3545;
      color: #fff;
    }
    .badge-belum {
      background-color: #ffc107;
      color: #000;
    }
    .badge-lunas {
      background-color: #198754;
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
    <a href="transaksi.php" class="active"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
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
  <div class="content mt-5 pt-3" id="content">
    <h3 class="fw-bold mb-4 text-dark">Pesanan</h3>

    <!-- Tabel Daftar Pesanan -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold text-dark mb-0">Daftar Pesanan</h6>
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle" id="tabelPesanan">
          <thead class="table-secondary">
            <tr>
              <th>No</th>
              <th>Nama Pemesan</th>
              <th>Mobil</th>
              <th>Tanggal Pesan</th>
              <th>Lama Sewa</th>
              <th>Total Bayar</th>
              <th>Status Pembayaran</th>
              <th>Metode Bayar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Toggle Sidebar
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const content = document.getElementById('content');
    const navbar = document.querySelector('.navbar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('hide');
      content.classList.toggle('expanded');
      navbar.classList.toggle('expanded');
    });
  </script>
</body>
</html>
