<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/admin_auth.php';


require_admin_login();
check_session_timeout();

$success = '';
$error = '';

// ==================== HANDLE ACTIONS ====================

// UPDATE STATUS PESANAN
if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $pesanan_id = intval($_GET['id']);
    $new_status = clean_input($_GET['status']);
    
    $result = update_pesanan_status($pesanan_id, $new_status);
    if ($result) {
        $success = 'Status pesanan berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate status pesanan!';
    }
}

// DELETE PESANAN
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $pesanan_id = intval($_GET['id']);
    
    // Check jika pesanan sudah ongoing/completed, jangan dihapus
    $pesanan = get_pesanan_by_id($pesanan_id);
    if ($pesanan && in_array($pesanan['status'], ['ongoing', 'completed'])) {
        $error = 'Pesanan dengan status ' . $pesanan['status'] . ' tidak bisa dihapus!';
    } else {
        // Delete related records first
        execute_query("DELETE FROM uploads WHERE pesanan_id = $pesanan_id");
        execute_query("DELETE FROM review WHERE pesanan_id = $pesanan_id");
        execute_query("DELETE FROM peminjaman WHERE pesanan_id = $pesanan_id");
        execute_query("DELETE FROM transaksi WHERE pesanan_id = $pesanan_id");
        
        if (execute_query("DELETE FROM pesanan WHERE id = $pesanan_id")) {
            $success = 'Pesanan berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus pesanan!';
        }
    }
}

// Get filter
$filter_status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
if ($filter_status != 'all') {
    $where[] = "p.status = '$filter_status'";
}
if (!empty($search)) {
    $search_clean = clean_input($search);
    $where[] = "(u.nama LIKE '%$search_clean%' OR p.booking_id LIKE '%$search_clean%' OR m.nama_mobil LIKE '%$search_clean%')";
}

$where_clause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

$query = "SELECT p.*, 
          u.nama as user_nama, u.email as user_email,
          m.brand, m.nama_mobil, m.plat_nomor,
          k.nama as supir_nama,
          t.status_bayar
          FROM pesanan p
          LEFT JOIN users u ON p.user_id = u.id
          LEFT JOIN mobil m ON p.mobil_id = m.id
          LEFT JOIN karyawan k ON p.supir_id = k.id
          LEFT JOIN transaksi t ON p.id = t.pesanan_id
          $where_clause
          ORDER BY p.created_at DESC";

$pesanan_list = get_multiple_rows($query);

// Stats
$stats = [
    'pending' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending'"))['total'],
    'confirmed' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'confirmed'"))['total'],
    'ongoing' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'ongoing'"))['total'],
    'completed' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'completed'"))['total'],
    'cancelled' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'cancelled'"))['total'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pesanan - Sovereign Administrator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      width: 230px; background-color: #360303; position: fixed;
      top: 0; left: 0; height: 100%; color: white; padding-top: 20px;
      display: flex; flex-direction: column; justify-content: space-between;
      transition: transform 0.3s ease; z-index: 1000;
    }
    .sidebar a { 
      color: white; padding: 10px 20px; text-decoration: none; 
      display: block; transition: all 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active { 
      background-color: white; color: #360303; 
      border-radius: 20px; margin: 5px 10px; padding: 10px 15px; 
    }
    .sidebar.collapsed { transform: translateX(-240px); }
    .content { 
      margin-left: 240px; padding: 20px; 
      transition: margin-left 0.3s ease; 
    }
    .content.expanded { margin-left: 0; }
    .navbar { 
      background-color: #fff; border-bottom: 1px solid #ddd; 
      transition: margin-left 0.3s ease; 
    }
    .navbar.expanded { margin-left: 0 !important; }
    .btn-maroon { background-color: #360303; color: white; }
    .btn-maroon:hover { background-color: #6a0b0b; color: white; }
    .status-badge {
      padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-confirmed { background: #d1ecf1; color: #0c5460; }
    .status-ongoing { background: #cfe2ff; color: #084298; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .stat-card {
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
      <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a href="mobil.php"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
      <a href="fasilitas.php"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
      <a href="pesanan.php" class="active"><i class="bi bi-receipt me-2"></i>Pesanan</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Pesanan</h3>

    <!-- Alert Messages -->
    <?php if ($success): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md">
        <a href="?status=all" class="text-decoration-none">
          <div class="stat-card border">
            <h3 class="mb-1"><?php echo array_sum($stats); ?></h3>
            <small class="text-muted">Total Pesanan</small>
          </div>
        </a>
      </div>
      <div class="col-md">
        <a href="?status=pending" class="text-decoration-none">
          <div class="stat-card" style="background: #fff3cd;">
            <h3 class="mb-1" style="color: #856404;"><?php echo $stats['pending']; ?></h3>
            <small style="color: #856404;">Pending</small>
          </div>
        </a>
      </div>
      <div class="col-md">
        <a href="?status=confirmed" class="text-decoration-none">
          <div class="stat-card" style="background: #d1ecf1;">
            <h3 class="mb-1" style="color: #0c5460;"><?php echo $stats['confirmed']; ?></h3>
            <small style="color: #0c5460;">Confirmed</small>
          </div>
        </a>
      </div>
      <div class="col-md">
        <a href="?status=ongoing" class="text-decoration-none">
          <div class="stat-card" style="background: #cfe2ff;">
            <h3 class="mb-1" style="color: #084298;"><?php echo $stats['ongoing']; ?></h3>
            <small style="color: #084298;">Ongoing</small>
          </div>
        </a>
      </div>
      <div class="col-md">
        <a href="?status=completed" class="text-decoration-none">
          <div class="stat-card" style="background: #d4edda;">
            <h3 class="mb-1" style="color: #155724;"><?php echo $stats['completed']; ?></h3>
            <small style="color: #155724;">Completed</small>
          </div>
        </a>
      </div>
      <div class="col-md">
        <a href="?status=cancelled" class="text-decoration-none">
          <div class="stat-card" style="background: #f8d7da;">
            <h3 class="mb-1" style="color: #721c24;"><?php echo $stats['cancelled']; ?></h3>
            <small style="color: #721c24;">Cancelled</small>
          </div>
        </a>
      </div>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-4">
            <input type="text" name="search" class="form-control" 
                   placeholder="Cari booking ID, nama user, atau mobil..." 
                   value="<?php echo htmlspecialchars($search); ?>">
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="all">Semua Status</option>
              <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
              <option value="confirmed" <?php echo $filter_status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
              <option value="ongoing" <?php echo $filter_status == 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
              <option value="completed" <?php echo $filter_status == 'completed' ? 'selected' : ''; ?>>Completed</option>
              <option value="cancelled" <?php echo $filter_status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-maroon w-100">
              <i class="bi bi-search me-1"></i>Filter
            </button>
          </div>
          <div class="col-md-3">
            <a href="pesanan.php" class="btn btn-secondary w-100">
              <i class="bi bi-arrow-clockwise me-1"></i>Reset
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Data Pesanan -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Pesanan (<?php echo count($pesanan_list); ?> pesanan)</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-secondary">
              <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Tanggal Rental</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($pesanan_list) > 0): ?>
                <?php foreach ($pesanan_list as $pesanan): ?>
                  <tr>
                    <td>
                      <strong><?php echo $pesanan['booking_id']; ?></strong><br>
                      <small class="text-muted"><?php echo format_tanggal($pesanan['created_at'], 'd M Y H:i'); ?></small>
                    </td>
                    <td>
                      <?php echo $pesanan['user_nama']; ?><br>
                      <small class="text-muted"><?php echo $pesanan['user_email']; ?></small>
                    </td>
                    <td>
                      <strong><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></strong><br>
                      <small class="text-muted"><?php echo $pesanan['plat_nomor']; ?></small>
                    </td>
                    <td>
                      <?php echo format_tanggal($pesanan['tanggal_mulai'], 'd M'); ?> - 
                      <?php echo format_tanggal($pesanan['tanggal_selesai'], 'd M Y'); ?><br>
                      <small class="text-muted"><?php echo $pesanan['total_hari']; ?> hari</small>
                    </td>
                    <td><strong><?php echo format_rupiah($pesanan['total_harga']); ?></strong></td>
                    <td>
                      <?php if ($pesanan['status_bayar'] == 'verified'): ?>
                        <span class="badge bg-success">Verified</span>
                      <?php elseif ($pesanan['status_bayar'] == 'pending'): ?>
                        <span class="badge bg-warning">Pending</span>
                      <?php elseif ($pesanan['status_bayar'] == 'rejected'): ?>
                        <span class="badge bg-danger">Rejected</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="status-badge status-<?php echo $pesanan['status']; ?>">
                        <?php echo ucfirst($pesanan['status']); ?>
                      </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="pesanan_detail.php?id=<?php echo $pesanan['id']; ?>" 
                           class="btn btn-info" title="Detail">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="pesanan.php?action=delete&id=<?php echo $pesanan['id']; ?>" 
                           class="btn btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Yakin ingin menghapus pesanan <?php echo $pesanan['booking_id']; ?>?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center text-muted">Tidak ada pesanan ditemukan</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const navbar = document.getElementById('navbar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      navbar.classList.toggle('expanded');
    });

    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);
  </script>
</body>
</html>