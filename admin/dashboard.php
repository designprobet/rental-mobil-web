<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin_auth.php';


// Require admin login
require_admin_login();
check_session_timeout();

// Get dashboard statistics
$stats = [
    'total_mobil' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM mobil"))['total'],
    'mobil_tersedia' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM mobil WHERE status = 'tersedia'"))['total'],
    'mobil_disewa' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM mobil WHERE status = 'disewa'"))['total'],
    'total_user' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM users WHERE status = 'active'"))['total'],
    'pesanan_pending' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending'"))['total'],
    'pesanan_ongoing' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'ongoing'"))['total'],
    'revenue_bulan_ini' => mysqli_fetch_assoc(execute_query("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())"))['total'],
];

// Get recent activities
$recent_activities = get_multiple_rows("
    SELECT p.*, u.nama as user_nama, m.nama_mobil, m.brand
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    JOIN mobil m ON p.mobil_id = m.id
    ORDER BY p.created_at DESC
    LIMIT 5
");

// Get monthly transaction data for chart
$monthly_data = get_multiple_rows("
    SELECT 
        MONTH(created_at) as bulan,
        COUNT(*) as jumlah,
        SUM(total_harga) as revenue
    FROM pesanan
    WHERE YEAR(created_at) = YEAR(CURRENT_DATE())
    GROUP BY MONTH(created_at)
    ORDER BY bulan ASC
");

// Prepare chart data
$chart_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$chart_data = array_fill(0, 12, 0);
foreach ($monthly_data as $data) {
    $chart_data[$data['bulan'] - 1] = $data['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Sovereign Administrator</title>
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
      z-index: 1000;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: white;
      color: #360303;
      border-radius: 20px;
      margin: 5px 10px;
      padding: 10px 15px;
    }
    .sidebar.collapsed {
      transform: translateX(-240px);
    }
    .content {
      margin-left: 240px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }
    .content.expanded {
      margin-left: 0;
    }
    .navbar {
      background-color: #fff;
      border-bottom: 1px solid #ddd;
      transition: margin-left 0.3s ease;
    }
    .navbar.expanded {
      margin-left: 0 !important;
    }
    .stat-card {
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .stat-card.primary {
      background: linear-gradient(135deg, #360303, #6a0b0b);
      color: white;
    }
    .stat-card.success {
      background: linear-gradient(135deg, #28a745, #20c997);
      color: white;
    }
    .stat-card.warning {
      background: linear-gradient(135deg, #ffc107, #ff9800);
      color: white;
    }
    .stat-card.info {
      background: linear-gradient(135deg, #17a2b8, #138496);
      color: white;
    }
    .stat-card h6 {
      opacity: 0.9;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }
    .stat-card h3 {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .stat-card p {
      margin: 0;
      opacity: 0.8;
      font-size: 0.85rem;
    }
    .activity-item {
      padding: 15px;
      border-left: 3px solid #360303;
      margin-bottom: 10px;
      background: #f8f9fa;
      border-radius: 5px;
      transition: all 0.3s ease;
    }
    .activity-item:hover {
      background: #e9ecef;
      transform: translateX(5px);
    }
    .status-badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    .status-pending {
      background: #fff3cd;
      color: #856404;
    }
    .status-confirmed {
      background: #d1ecf1;
      color: #0c5460;
    }
    .status-ongoing {
      background: #d4edda;
      color: #155724;
    }
    .status-completed {
      background: #d4edda;
      color: #155724;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div>
      <h5 class="text-center mb-4 fw-bold" style="font-family: 'Emblema One', cursive;">
        <span style="font-size: 2rem;">Sovereign</span><br>
        <span style="font-size: 1rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Administrator</span>
      </h5>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a href="mobil.php"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
      <a href="fasilitas.php"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
      <a href="pesanan.php"><i class="bi bi-receipt me-2"></i>Pesanan</a>
      <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
      <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
      <a href="karyawan.php"><i class="bi bi-people me-2"></i>Karyawan</a>
    </div>
    <div class="p-3">
      <a href="logout.php" class="btn btn-outline-light btn-sm w-100">
        <i class="bi bi-box-arrow-left me-1"></i>Logout
      </a>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top bg-white border-bottom" style="margin-left:240px;" id="navbar">
    <div class="container-fluid">
      <button class="btn btn-outline-secondary me-2" id="toggleSidebarBtn">
        <i class="bi bi-list"></i>
      </button>
      <div class="ms-auto dropdown me-3">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['admin_nama']; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-lines-fill me-2"></i>Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="content mt-5 pt-3" id="mainContent">
    <h3 class="fw-bold mb-4 text-dark">Dashboard</h3>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="stat-card primary">
          <h6>Total Mobil</h6>
          <h3><?php echo $stats['total_mobil']; ?></h3>
          <p><i class="bi bi-car-front me-1"></i>Unit Terdaftar</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card success">
          <h6>Mobil Tersedia</h6>
          <h3><?php echo $stats['mobil_tersedia']; ?></h3>
          <p><i class="bi bi-check-circle me-1"></i>Siap Disewa</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card warning">
          <h6>Mobil Disewa</h6>
          <h3><?php echo $stats['mobil_disewa']; ?></h3>
          <p><i class="bi bi-clock-history me-1"></i>Sedang Rental</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card info">
          <h6>Total User</h6>
          <h3><?php echo $stats['total_user']; ?></h3>
          <p><i class="bi bi-people me-1"></i>Terdaftar</p>
        </div>
      </div>
    </div>

    <!-- Revenue & Orders -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted mb-3">Revenue Bulan Ini</h6>
            <h2 class="fw-bold" style="color: #360303;"><?php echo format_rupiah($stats['revenue_bulan_ini']); ?></h2>
            <p class="text-success small mb-0">
              <i class="bi bi-graph-up me-1"></i>
              <?php echo date('F Y'); ?>
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">Pesanan Pending</h6>
            <h3 class="fw-bold" style="color: #ffc107;"><?php echo $stats['pesanan_pending']; ?></h3>
            <p class="text-warning small mb-0"><i class="bi bi-clock me-1"></i>Menunggu Konfirmasi</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="fw-semibold text-muted">Pesanan Ongoing</h6>
            <h3 class="fw-bold" style="color: #28a745;"><?php echo $stats['pesanan_ongoing']; ?></h3>
            <p class="text-success small mb-0"><i class="bi bi-car-front me-1"></i>Sedang Berlangsung</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activities -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-white fw-semibold">
        <i class="bi bi-activity me-2"></i>Aktivitas Terbaru
      </div>
      <div class="card-body">
        <?php if (count($recent_activities) > 0): ?>
          <?php foreach ($recent_activities as $activity): ?>
            <div class="activity-item">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <strong><?php echo $activity['user_nama']; ?></strong> 
                  memesan <strong><?php echo $activity['brand'] . ' ' . $activity['nama_mobil']; ?></strong>
                  <br>
                  <small class="text-muted">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo format_tanggal($activity['tanggal_mulai'], 'd M Y'); ?> - 
                    <?php echo format_tanggal($activity['tanggal_selesai'], 'd M Y'); ?>
                  </small>
                </div>
                <div class="text-end">
                  <span class="status-badge status-<?php echo $activity['status']; ?>">
                    <?php echo ucfirst($activity['status']); ?>
                  </span>
                  <br>
                  <small class="text-muted"><?php echo format_rupiah($activity['total_harga']); ?></small>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-muted mb-0">Belum ada aktivitas</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Chart -->
    <div class="row">
      <div class="col-md-8">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-bar-chart me-2"></i>Grafik Transaksi per Bulan (<?php echo date('Y'); ?>)
          </div>
          <div class="card-body">
            <canvas id="transaksiChart" height="100"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white fw-semibold">
            <i class="bi bi-pie-chart me-2"></i>Status Mobil
          </div>
          <div class="card-body">
            <canvas id="statusChart" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle Sidebar
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const navbar = document.getElementById('navbar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      navbar.classList.toggle('expanded');
    });

    // Chart: Transaksi per Bulan
    const ctx = document.getElementById('transaksiChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
          label: 'Jumlah Transaksi',
          data: <?php echo json_encode($chart_data); ?>,
          backgroundColor: '#360303',
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { 
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });

    // Chart: Status Mobil
    const ctx2 = document.getElementById('statusChart');
    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: ['Tersedia', 'Disewa', 'Maintenance'],
        datasets: [{
          data: [
            <?php echo $stats['mobil_tersedia']; ?>,
            <?php echo $stats['mobil_disewa']; ?>,
            <?php echo $stats['total_mobil'] - $stats['mobil_tersedia'] - $stats['mobil_disewa']; ?>
          ],
          backgroundColor: ['#28a745', '#ffc107', '#dc3545']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  </script>
</body>
</html>