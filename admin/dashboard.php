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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      transition: transform 0.3s ease;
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
    .navbar {
      background-color: #fff;
      border-bottom: 1px solid #ddd;
      transition: margin-left 0.3s ease;
    }
    .btn-maroon {
      background-color: #360303;
      color: white;
    }
    .btn-maroon:hover {
      background-color: #5a0a0a;
      color: white;
    }

    /* Efek sidebar disembunyikan */
    .sidebar.collapsed {
      transform: translateX(-240px);
    }

    /* Konten melebar saat sidebar disembunyikan */
    .content.expanded {
      margin-left: 0;
    }

    /* Navbar menyesuaikan */
    .navbar.expanded {
      margin-left: 0 !important;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div>
      <h5 class="text-center mb-4 fw-bold" style="font-family: 'Emblema One', cursive;"><span style="font-size: 2rem;">Sovereign</span> <span style="font-size: 1rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Administrator</span></h5>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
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

  <!-- Konten Dashboard -->
  <div class="content mt-5 pt-3">
    <h3 class="fw-bold mb-4 text-dark">Dashboard</h3>

    <!-- Card Dashboard -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">Total Mobil</h6>
            <h3 class="fw-bold text-maroon">24</h3>
            <p class="text-success small"><i class="bi bi-graph-up"></i> +4 Mobil Baru</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">Mobil Disewa</h6>
            <h3 class="fw-bold text-maroon">10</h3>
            <p class="text-warning small"><i class="bi bi-clock"></i> Dalam Proses</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">Transaksi Bulan Ini</h6>
            <h3 class="fw-bold text-maroon">Rp 45.000.000</h3>
            <p class="text-success small"><i class="bi bi-cash-stack"></i> Stabil</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">User Terdaftar</h6>
            <h3 class="fw-bold text-maroon">132</h3>
            <p class="text-primary small"><i class="bi bi-person-plus"></i> +8 minggu ini</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="card mt-4 shadow-sm border-0">
      <div class="card-header bg-white fw-semibold">Aktivitas Terbaru</div>
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i>Mobil <b>Avanza</b> disewa oleh <b>Budi</b> - 2 hari lalu</li>
          <li class="list-group-item"><i class="bi bi-person-fill text-primary me-2"></i>User baru <b>Sinta</b> mendaftar - kemarin</li>
          <li class="list-group-item"><i class="bi bi-car-front-fill text-warning me-2"></i>Mobil <b>Xenia</b> dikembalikan - 3 jam lalu</li>
        </ul>
      </div>
    </div>

    <!-- Grafik -->
    <div class="row mt-4">
      <div class="col-md-8">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white fw-semibold">Grafik Transaksi per Bulan</div>
          <div class="card-body">
            <canvas id="transaksiChart" height="120"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white fw-semibold">Status Mobil</div>
          <div class="card-body">
            <canvas id="statusChart" height="120"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Grafik Bar Transaksi per Bulan
    const ctx = document.getElementById('transaksiChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
          label: 'Jumlah Transaksi',
          data: [10, 12, 8, 15, 20, 17, 14, 19, 23, 25, 21, 18],
          backgroundColor: '#360303'
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    // Grafik Pie Status Mobil
    const ctx2 = document.getElementById('statusChart');
    new Chart(ctx2, {
      type: 'pie',
      data: {
        labels: ['Tersedia', 'Disewa'],
        datasets: [{
          data: [14, 10],
          backgroundColor: ['#28a745', '#ffc107']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });

    // --- Fungsi Toggle Sidebar ---
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.querySelector('.content');
    const navbar = document.querySelector('.navbar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      navbar.classList.toggle('expanded');
    });

    // --- Tandai menu aktif otomatis ---
    const currentPage = window.location.pathname.split("/").pop();
    document.querySelectorAll('.sidebar a').forEach(link => {
      if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
      }
    });
  </script>
</body>
</html>




