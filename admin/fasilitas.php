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

    /* --- Sidebar --- */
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
      transition: transform 0.3s ease;
    }

    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
      transition: background-color 0.2s ease;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: white;
      color: #360303;
      border-radius: 20px;
      margin: 5px 10px;
      padding: 10px 15px;
    }

    /* --- Sidebar Toggle --- */
    .sidebar.collapsed {
      transform: translateX(-240px);
    }

    /* --- Content --- */
    .content {
      margin-left: 240px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    .content.expanded {
      margin-left: 0;
    }

    /* --- Navbar --- */
    .navbar {
      background-color: #fff;
      border-bottom: 1px solid #ddd;
      transition: margin-left 0.3s ease;
    }

    .navbar.expanded {
      margin-left: 0 !important;
    }

    /* --- Tombol --- */
    .btn-maroon {
      background-color: #360303;
      color: white;
    }

    .btn-maroon:hover {
      background-color: #5a0a0a;
      color: white;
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
    <a href="fasilitas.php" class="active"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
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
  <h3 class="fw-bold mb-4 text-dark">Fasilitas Mobil</h3>

  <!-- Form Tambah/Edit -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-white">
      <h6 class="fw-bold text-dark mb-0" id="formTitle">Tambah Fasilitas Mobil</h6>
    </div>
    <div class="card-body">
      <form id="fasilitasForm">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Nama Fasilitas</label>
            <input type="text" class="form-control" id="namaFasilitas" placeholder="Contoh: AC, Musik, GPS">
          </div>
          <div class="col-md-6">
            <label class="form-label">Keterangan</label>
            <input type="text" class="form-control" id="keterangan" placeholder="Contoh: Berfungsi dengan baik">
          </div>
        </div>
        <button type="button" class="btn btn-maroon" id="simpanBtn">
          <i class="bi bi-save me-1"></i>Simpan Data
        </button>
      </form>
    </div>
  </div>

  <!-- Tabel Fasilitas -->
  <div class="card shadow-sm">
    <div class="card-header bg-white">
      <h6 class="fw-bold text-dark mb-0">Daftar Fasilitas Mobil</h6>
    </div>
    <div class="card-body">
      <table class="table table-hover align-middle" id="tabelFasilitas">
        <thead class="table-secondary">
          <tr>
            <th>No</th>
            <th>Nama Fasilitas</th>
            <th>Keterangan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>AC</td>
            <td>Berfungsi dengan baik</td>
            <td>
              <button class="btn btn-warning btn-sm editBtn"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-danger btn-sm deleteBtn"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td>2</td>
            <td>GPS</td>
            <td>Update terbaru</td>
            <td>
              <button class="btn btn-warning btn-sm editBtn"><i class="bi bi-pencil-square"></i></button>
              <button class="btn btn-danger btn-sm deleteBtn"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin menghapus fasilitas <b id="fasilitasHapus"></b>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="confirmHapus">Hapus</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const formTitle = document.getElementById('formTitle');
  const simpanBtn = document.getElementById('simpanBtn');
  const namaFasilitas = document.getElementById('namaFasilitas');
  const keterangan = document.getElementById('keterangan');
  const tabelFasilitas = document.getElementById('tabelFasilitas').querySelector('tbody');
  let fasilitasTerhapus = null;

  tabelFasilitas.addEventListener('click', (e) => {
    if (e.target.closest('.editBtn')) {
      const row = e.target.closest('tr');
      const cells = row.querySelectorAll('td');
      formTitle.textContent = 'Edit Fasilitas Mobil';
      namaFasilitas.value = cells[1].textContent;
      keterangan.value = cells[2].textContent;
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    if (e.target.closest('.deleteBtn')) {
      const row = e.target.closest('tr');
      fasilitasTerhapus = row;
      document.getElementById('fasilitasHapus').textContent = row.children[1].textContent;
      const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
      modal.show();
    }
  });

  document.getElementById('confirmHapus').addEventListener('click', () => {
    if (fasilitasTerhapus) {
      fasilitasTerhapus.remove();
      fasilitasTerhapus = null;
      updateNomor();
    }
    const modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
    modal.hide();
  });

  function updateNomor() {
    tabelFasilitas.querySelectorAll('tr').forEach((tr, index) => {
      tr.children[0].textContent = index + 1;
    });
  }

  simpanBtn.addEventListener('click', () => {
    formTitle.textContent = 'Tambah Fasilitas Mobil';
    document.getElementById('fasilitasForm').reset();
    alert('Data fasilitas berhasil disimpan!');
  });

  // === Sidebar Toggle ===
  const toggleBtn = document.getElementById('toggleSidebarBtn');
  const sidebar = document.getElementById('sidebar');
  const content = document.querySelector('.content');
  const navbar = document.querySelector('.navbar');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('expanded');
    navbar.classList.toggle('expanded');
  });

  // === Menu aktif otomatis ===
  const currentPage = window.location.pathname.split("/").pop();
  document.querySelectorAll('.sidebar a').forEach(link => {
    if (link.getAttribute('href') === currentPage) {
      link.classList.add('active');
    }
  });
</script>
</body>
</html>
