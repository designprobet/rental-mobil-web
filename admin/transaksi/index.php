<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/admin_auth.php';
require_once __DIR__ . '/../../public/user/invoice_generator.php';


require_admin_login();
check_session_timeout();

$success = '';
$error = '';

// ==================== HANDLE ACTIONS ====================

// VERIFY/REJECT PAYMENT
if (isset($_GET['action']) && isset($_GET['id'])) {
    $transaksi_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'verify') {
        $query = "UPDATE transaksi SET 
                  status_bayar = 'verified',
                  verified_by = ?,
                  verified_at = NOW(),
                  updated_at = NOW()
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $_SESSION['admin_id'], $transaksi_id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Update pesanan status jadi confirmed
            $transaksi = get_single_row("SELECT pesanan_id FROM transaksi WHERE id = $transaksi_id");
            if ($transaksi) {
                update_pesanan_status($transaksi['pesanan_id'], 'confirmed');
            }
            $success = 'Pembayaran berhasil diverifikasi!';
            
            // ============================================================
            // ENHANCEMENT: Auto-generate Invoice
            // ============================================================
            if ($transaksi && $transaksi['pesanan_id']) {
                try {
                    $invoice_path = auto_generate_invoice_after_verification($transaksi['pesanan_id']);
                    if ($invoice_path) {
                        $success .= ' Invoice berhasil di-generate!';
                    } else {
                        $success .= ' (Invoice gagal di-generate, silakan coba lagi)';
                    }
                } catch (Exception $e) {
                    // Log error but don't fail the verification
                    error_log("Invoice generation failed: " . $e->getMessage());
                    $success .= ' (Catatan: Invoice gagal di-generate)';
                }
            }
            // ============================================================
            
        } else {
            $error = 'Gagal memverifikasi pembayaran!';
        }
        mysqli_stmt_close($stmt);
        
    } elseif ($action == 'reject') {
        $catatan = isset($_POST['catatan_admin']) ? clean_input($_POST['catatan_admin']) : 'Pembayaran ditolak';
        
        $query = "UPDATE transaksi SET 
                  status_bayar = 'rejected',
                  catatan_admin = ?,
                  verified_by = ?,
                  verified_at = NOW(),
                  updated_at = NOW()
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sii", $catatan, $_SESSION['admin_id'], $transaksi_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Pembayaran ditolak!';
        } else {
            $error = 'Gagal menolak pembayaran!';
        }
        mysqli_stmt_close($stmt);
    }
}

// Get filter
$filter_status = $_GET['status'] ?? 'all';

// Build query
$where = "";
if ($filter_status != 'all') {
    $where = "WHERE t.status_bayar = '$filter_status'";
}

$query = "SELECT t.*, 
          p.booking_id, p.tanggal_mulai, p.tanggal_selesai, p.total_harga, p.status as pesanan_status,
          u.nama as user_nama, u.email as user_email,
          m.brand, m.nama_mobil,
          k.nama as verified_by_nama
          FROM transaksi t
          JOIN pesanan p ON t.pesanan_id = p.id
          JOIN users u ON p.user_id = u.id
          JOIN mobil m ON p.mobil_id = m.id
          LEFT JOIN karyawan k ON t.verified_by = k.id
          $where
          ORDER BY t.created_at DESC";

$transaksi_list = get_multiple_rows($query);

// Stats
$stats = [
    'pending' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM transaksi WHERE status_bayar = 'pending'"))['total'],
    'verified' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM transaksi WHERE status_bayar = 'verified'"))['total'],
    'rejected' => mysqli_fetch_assoc(execute_query("SELECT COUNT(*) as total FROM transaksi WHERE status_bayar = 'rejected'"))['total'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Transaksi - Sovereign Administrator</title>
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
      <a href="pesanan.php"><i class="bi bi-receipt me-2"></i>Pesanan</a>
      <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
      <a href="transaksi.php" class="active"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Transaksi & Pembayaran</h3>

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
      <div class="col-md-3">
        <a href="?status=all" class="text-decoration-none">
          <div class="stat-card border">
            <h3 class="mb-1"><?php echo array_sum($stats); ?></h3>
            <small class="text-muted">Total Transaksi</small>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="?status=pending" class="text-decoration-none">
          <div class="stat-card" style="background: #fff3cd;">
            <h3 class="mb-1" style="color: #856404;"><?php echo $stats['pending']; ?></h3>
            <small style="color: #856404;">Pending Verification</small>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="?status=verified" class="text-decoration-none">
          <div class="stat-card" style="background: #d4edda;">
            <h3 class="mb-1" style="color: #155724;"><?php echo $stats['verified']; ?></h3>
            <small style="color: #155724;">Verified</small>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="?status=rejected" class="text-decoration-none">
          <div class="stat-card" style="background: #f8d7da;">
            <h3 class="mb-1" style="color: #721c24;"><?php echo $stats['rejected']; ?></h3>
            <small style="color: #721c24;">Rejected</small>
          </div>
        </a>
      </div>
    </div>

    <!-- Tabel Data Transaksi -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Transaksi (<?php echo count($transaksi_list); ?> transaksi)</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-secondary">
              <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Total Harga</th>
                <th>Jumlah Dibayar</th>
                <th>Metode</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Verified By</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($transaksi_list) > 0): ?>
                <?php foreach ($transaksi_list as $t): ?>
                  <tr>
                    <td>
                      <strong><?php echo $t['booking_id']; ?></strong><br>
                      <small class="text-muted"><?php echo format_tanggal($t['created_at'], 'd M Y'); ?></small>
                    </td>
                    <td>
                      <?php echo $t['user_nama']; ?><br>
                      <small class="text-muted"><?php echo $t['user_email']; ?></small>
                    </td>
                    <td>
                      <strong><?php echo $t['brand'] . ' ' . $t['nama_mobil']; ?></strong>
                    </td>
                    <td><strong><?php echo format_rupiah($t['total_harga']); ?></strong></td>
                    <td>
                      <strong><?php echo format_rupiah($t['jumlah_dibayar']); ?></strong><br>
                      <?php if ($t['jumlah_dibayar'] >= $t['total_harga']): ?>
                        <span class="badge bg-success">Lunas</span>
                      <?php else: ?>
                        <span class="badge bg-warning text-dark">DP</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php 
                      if ($t['metode_pembayaran'] == 'bank_transfer') {
                        echo '<i class="bi bi-bank me-1"></i>Transfer';
                        if ($t['bank_tujuan']) {
                          echo '<br><small class="text-muted">' . $t['bank_tujuan'] . '</small>';
                        }
                      } else {
                        echo '<i class="bi bi-cash-stack me-1"></i>Cash';
                      }
                      ?>
                    </td>
                    <td>
                      <?php echo $t['tipe_pembayaran'] == 'full' ? 'Full Payment' : 'Deposit'; ?>
                    </td>
                    <td>
                      <?php if ($t['status_bayar'] == 'verified'): ?>
                        <span class="badge bg-success">Verified</span>
                      <?php elseif ($t['status_bayar'] == 'pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                      <?php else: ?>
                        <span class="badge bg-danger">Rejected</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($t['verified_by_nama']): ?>
                        <?php echo $t['verified_by_nama']; ?><br>
                        <small class="text-muted"><?php echo format_tanggal($t['verified_at'], 'd M H:i'); ?></small>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="pesanan_detail.php?id=<?php echo $t['pesanan_id']; ?>" 
                           class="btn btn-info" title="Detail">
                          <i class="bi bi-eye"></i>
                        </a>
                        <?php if ($t['status_bayar'] == 'pending'): ?>
                          <a href="transaksi.php?action=verify&id=<?php echo $t['id']; ?>" 
                             class="btn btn-success" 
                             title="Verify"
                             onclick="return confirm('Verifikasi pembayaran ini?')">
                            <i class="bi bi-check-circle"></i>
                          </a>
                          <button type="button" class="btn btn-danger" 
                                  title="Reject"
                                  onclick="rejectPayment(<?php echo $t['id']; ?>)">
                            <i class="bi bi-x-circle"></i>
                          </button>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="10" class="text-center text-muted">Tidak ada transaksi</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Reject Payment -->
  <div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tolak Pembayaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" id="rejectForm">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Alasan Penolakan</label>
              <textarea name="catatan_admin" class="form-control" rows="3" 
                        placeholder="Masukkan alasan penolakan..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
          </div>
        </form>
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

    // Reject Payment Modal
    const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    const rejectForm = document.getElementById('rejectForm');

    function rejectPayment(transaksiId) {
      rejectForm.action = 'transaksi.php?action=reject&id=' + transaksiId;
      rejectModal.show();
    }
  </script>
</body>
</html>