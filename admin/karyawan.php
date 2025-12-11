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
    body { background-color: #f8f9fa; transition: margin-left 0.3s ease; }
    .sidebar { width: 230px; background-color: #360303; position: fixed; top: 0; left: 0; height: 100%;
      color: white; padding-top: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.3s ease; }
    .sidebar.hide { transform: translateX(-100%); }
    .sidebar a { color: white; display: block; padding: 10px 20px; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background-color: white; color: #360303; border-radius: 20px; margin: 5px 10px; padding: 10px 15px; }
    .content { margin-left: 240px; padding: 20px; transition: margin-left 0.3s ease; }
    .content.full { margin-left: 0; }
    .navbar { background-color: #fff; border-bottom: 1px solid #ddd; transition: margin-left 0.3s ease; }
    .navbar.full { margin-left: 0 !important; }
    .btn-maroon { background-color: #360303; color: white; }
    .btn-maroon:hover { background-color: #7a2c2c; color: white; }
    .btn-edit { background-color: #ffc107; color: #000; }
    .btn-delete { background-color: #dc3545; color: #fff; }
    .toggle-btn { border: none; background: none; color: #360303; font-size: 1.3rem; margin-right: 10px; }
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
      <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Proses Peminjaman</a>
      <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
      <a href="karyawan.php" class="active"><i class="bi bi-people me-2"></i>Karyawan</a>
    </div>
    <div class="p-3">
      <a href="login.php" class="btn btn-outline-light btn-sm w-100">
        <i class="bi bi-box-arrow-left me-1"></i>Logout
      </a>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" style="margin-left:240px;" id="navbar">
    <div class="container-fluid">
      <button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>
      <div class="ms-auto">
        <div class="dropdown me-3">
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
    </div>
  </nav>

  <!-- Main Content -->
  <div class="content mt-5 pt-3" id="mainContent">
    <h3 class="fw-bold mb-4 text-dark">Data Karyawan</h3>

    <!-- Form Tambah/Edit User (static, no server) -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold text-dark mb-0">Tambah / Edit Karyawan</h6>
      </div>
      <div class="card-body">
        <form action="#" method="get">
          <input type="hidden" name="id_karyawan" id="id_karyawan">
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Nama Karyawan</label>
              <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Username</label>
              <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Role</label>
              <select name="role" id="role" class="form-select" required>
                <option value="admin">Admin</option>
                <option value="supir">Supir</option>
                <option value="pegawai">Pegawai</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Pengalaman (Tahun)</label>
              <input type="number" name="pengalaman" id="pengalaman" class="form-control" placeholder="Contoh: 5" min="0">
            </div>
          </div>
          <button type="submit" class="btn btn-maroon">Simpan (Demo)</button>
        </form>
      </div>
    </div>

    <!-- Tabel Daftar User (static sample rows) -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold text-dark mb-0">Daftar Karyawan</h6>
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle">
          <thead class="table-secondary">
            <tr>
              <th>No</th>
              <th>Nama Karyawan</th>
              <th>Username</th>
              <th>Role</th>
              <th>Pengalaman</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Adi Santoso</td>
              <td>adi.s</td>
              <td>Admin</td>
              <td>8 Tahun</td>
              <td>
                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                <a href="#" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>Siti Nur</td>
              <td>siti.n</td>
              <td>Supir</td>
              <td>5 Tahun</td>
              <td>
                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                <a href="#" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
              </td>
            </tr>
            <tr>
              <td>3</td>
              <td>Budi Hartono</td>
              <td>budi.h</td>
              <td>Pegawai</td>
              <td>3 Tahun</td>
              <td>
                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                <a href="#" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const navbar = document.getElementById('navbar');
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('hide');
      content.classList.toggle('full');
      navbar.classList.toggle('full');
    });
  </script>
</body>
</html>
