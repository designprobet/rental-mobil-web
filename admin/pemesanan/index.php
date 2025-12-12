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

// UPDATE PEMINJAMAN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['peminjaman_id'])) {
    $peminjaman_id = intval($_POST['peminjaman_id']);
    $tanggal_ambil_aktual = clean_input($_POST['tanggal_ambil_aktual']);
    $tanggal_kembali_aktual = clean_input($_POST['tanggal_kembali_aktual']) ?: null;
    $kondisi_saat_ambil = clean_input($_POST['kondisi_saat_ambil']);
    $kondisi_saat_kembali = clean_input($_POST['kondisi_saat_kembali']) ?: null;
    $km_awal = intval($_POST['km_awal']);
    $km_akhir = !empty($_POST['km_akhir']) ? intval($_POST['km_akhir']) : null;
    $denda = !empty($_POST['denda']) ? floatval($_POST['denda']) : 0;
    $catatan = clean_input($_POST['catatan']);
    
    if ($peminjaman_id > 0) {
        // UPDATE existing peminjaman
        $query = "UPDATE peminjaman SET 
                  tanggal_ambil_aktual = ?, tanggal_kembali_aktual = ?,
                  kondisi_saat_ambil = ?, kondisi_saat_kembali = ?,
                  km_awal = ?, km_akhir = ?, denda = ?, catatan = ?,
                  updated_at = NOW()
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssiidsi",
            $tanggal_ambil_aktual, $tanggal_kembali_aktual,
            $kondisi_saat_ambil, $kondisi_saat_kembali,
            $km_awal, $km_akhir, $denda, $catatan, $peminjaman_id
        );
        
        if (mysqli_stmt_execute($stmt)) {
            // Update status pesanan jika mobil sudah dikembalikan
            if ($tanggal_kembali_aktual) {
                $peminjaman = get_single_row("SELECT pesanan_id FROM peminjaman WHERE id = $peminjaman_id");
                if ($peminjaman) {
                    update_pesanan_status($peminjaman['pesanan_id'], 'completed');
                }
            }
            $success = 'Data peminjaman berhasil diupdate!';
        } else {
            $error = 'Gagal mengupdate peminjaman!';
        }
        mysqli_stmt_close($stmt);
    } else {
        // CREATE new peminjaman
        $pesanan_id = intval($_POST['pesanan_id']);
        
        // Get pesanan info
        $pesanan = get_pesanan_by_id($pesanan_id);
        if ($pesanan) {
            $query = "INSERT INTO peminjaman (
                      pesanan_id, mobil_id, user_id, supir_id,
                      tanggal_ambil_aktual, kondisi_saat_ambil, km_awal, catatan,
                      created_at
                      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "iiiissis",
                $pesanan_id, $pesanan['mobil_id'], $pesanan['user_id'], $pesanan['supir_id'],
                $tanggal_ambil_aktual, $kondisi_saat_ambil, $km_awal, $catatan
            );
            
            if (mysqli_stmt_execute($stmt)) {
                // Update status pesanan jadi ongoing
                update_pesanan_status($pesanan_id, 'ongoing');
                $success = 'Data peminjaman berhasil dibuat!';
            } else {
                $error = 'Gagal membuat peminjaman!';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// DELETE PEMINJAMAN
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $peminjaman_id = intval($_GET['id']);
    
    if (execute_query("DELETE FROM peminjaman WHERE id = $peminjaman_id")) {
        $success = 'Data peminjaman berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus peminjaman!';
    }
}

// Get all peminjaman
$query = "SELECT pm.*, 
          p.booking_id, p.tanggal_mulai, p.tanggal_selesai, p.status as pesanan_status,
          u.nama as user_nama, u.email as user_email,
          m.brand, m.nama_mobil, m.plat_nomor,
          k.nama as supir_nama
          FROM peminjaman pm
          JOIN pesanan p ON pm.pesanan_id = p.id
          JOIN users u ON pm.user_id = u.id
          JOIN mobil m ON pm.mobil_id = m.id
          LEFT JOIN karyawan k ON pm.supir_id = k.id
          ORDER BY pm.created_at DESC";

$peminjaman_list = get_multiple_rows($query);

// Get pesanan that don't have peminjaman yet (for create new)
$pesanan_available = get_multiple_rows("
    SELECT p.id, p.booking_id, u.nama as user_nama, m.nama_mobil
    FROM pesanan p
    LEFT JOIN peminjaman pm ON p.id = pm.pesanan_id
    JOIN users u ON p.user_id = u.id
    JOIN mobil m ON p.mobil_id = m.id
    WHERE pm.id IS NULL 
    AND p.status IN ('confirmed', 'ongoing')
    ORDER BY p.created_at DESC
");

// Get peminjaman for edit
$edit_peminjaman = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_peminjaman = get_single_row("
        SELECT pm.*, p.booking_id
        FROM peminjaman pm
        JOIN pesanan p ON pm.pesanan_id = p.id
        WHERE pm.id = $edit_id
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Peminjaman - Sovereign Administrator</title>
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
    .status-ongoing { background: #cfe2ff; color: #084298; }
    .status-completed { background: #d4edda; color: #155724; }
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
      <a href="peminjaman.php" class="active"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Peminjaman</h3>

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

    <!-- Form Add/Edit Peminjaman -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">
          <?php echo $edit_peminjaman ? 'Edit Data Peminjaman' : 'Tambah Data Peminjaman'; ?>
        </h6>
      </div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="peminjaman_id" value="<?php echo $edit_peminjaman['id'] ?? 0; ?>">
          
          <?php if (!$edit_peminjaman): ?>
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Pilih Pesanan</label>
                <select name="pesanan_id" class="form-select" required>
                  <option value="">-- Pilih Pesanan --</option>
                  <?php foreach ($pesanan_available as $p): ?>
                    <option value="<?php echo $p['id']; ?>">
                      <?php echo $p['booking_id']; ?> - <?php echo $p['user_nama']; ?> (<?php echo $p['nama_mobil']; ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <small class="text-muted">Hanya pesanan yang sudah confirmed/ongoing dan belum ada peminjaman</small>
              </div>
            </div>
          <?php else: ?>
            <div class="alert alert-info">
              <strong>Booking ID:</strong> <?php echo $edit_peminjaman['booking_id']; ?>
            </div>
          <?php endif; ?>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Tanggal Ambil Aktual <span class="text-danger">*</span></label>
              <input type="datetime-local" name="tanggal_ambil_aktual" class="form-control" 
                     value="<?php echo $edit_peminjaman ? date('Y-m-d\TH:i', strtotime($edit_peminjaman['tanggal_ambil_aktual'])) : ''; ?>" 
                     required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Kembali Aktual</label>
              <input type="datetime-local" name="tanggal_kembali_aktual" class="form-control" 
                     value="<?php echo $edit_peminjaman && $edit_peminjaman['tanggal_kembali_aktual'] ? date('Y-m-d\TH:i', strtotime($edit_peminjaman['tanggal_kembali_aktual'])) : ''; ?>">
              <small class="text-muted">Isi saat mobil sudah dikembalikan</small>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Kondisi Saat Ambil <span class="text-danger">*</span></label>
              <textarea name="kondisi_saat_ambil" class="form-control" rows="2" 
                        placeholder="Contoh: Baik, tidak ada kerusakan" required><?php echo $edit_peminjaman['kondisi_saat_ambil'] ?? ''; ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kondisi Saat Kembali</label>
              <textarea name="kondisi_saat_kembali" class="form-control" rows="2" 
                        placeholder="Contoh: Baik, bersih"><?php echo $edit_peminjaman['kondisi_saat_kembali'] ?? ''; ?></textarea>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-3">
              <label class="form-label">KM Awal <span class="text-danger">*</span></label>
              <input type="number" name="km_awal" class="form-control" 
                     value="<?php echo $edit_peminjaman['km_awal'] ?? ''; ?>" 
                     placeholder="50000" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">KM Akhir</label>
              <input type="number" name="km_akhir" class="form-control" 
                     value="<?php echo $edit_peminjaman['km_akhir'] ?? ''; ?>" 
                     placeholder="50500">
            </div>
            <div class="col-md-3">
              <label class="form-label">Denda</label>
              <input type="number" name="denda" class="form-control" 
                     value="<?php echo $edit_peminjaman['denda'] ?? 0; ?>" 
                     placeholder="0" step="1000">
            </div>
            <div class="col-md-3">
              <label class="form-label d-block">&nbsp;</label>
              <button type="submit" class="btn btn-maroon w-100">
                <i class="bi bi-save me-1"></i><?php echo $edit_peminjaman ? 'Update' : 'Simpan'; ?>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="2" 
                      placeholder="Catatan tambahan..."><?php echo $edit_peminjaman['catatan'] ?? ''; ?></textarea>
          </div>

          <?php if ($edit_peminjaman): ?>
            <a href="peminjaman.php" class="btn btn-secondary">
              <i class="bi bi-x-circle me-1"></i>Batal Edit
            </a>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <!-- Tabel Data Peminjaman -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Peminjaman (<?php echo count($peminjaman_list); ?> records)</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-secondary">
              <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Tanggal Ambil</th>
                <th>Tanggal Kembali</th>
                <th>KM</th>
                <th>Denda</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($peminjaman_list) > 0): ?>
                <?php foreach ($peminjaman_list as $pm): ?>
                  <tr>
                    <td>
                      <strong><?php echo $pm['booking_id']; ?></strong><br>
                      <small class="text-muted"><?php echo format_tanggal($pm['created_at'], 'd M Y'); ?></small>
                    </td>
                    <td>
                      <?php echo $pm['user_nama']; ?><br>
                      <small class="text-muted"><?php echo $pm['user_email']; ?></small>
                    </td>
                    <td>
                      <strong><?php echo $pm['brand'] . ' ' . $pm['nama_mobil']; ?></strong><br>
                      <small class="text-muted"><?php echo $pm['plat_nomor']; ?></small>
                    </td>
                    <td>
                      <?php echo format_tanggal($pm['tanggal_ambil_aktual'], 'd M Y H:i'); ?><br>
                      <small class="text-muted">Rencana: <?php echo format_tanggal($pm['tanggal_mulai'], 'd M'); ?></small>
                    </td>
                    <td>
                      <?php if ($pm['tanggal_kembali_aktual']): ?>
                        <?php echo format_tanggal($pm['tanggal_kembali_aktual'], 'd M Y H:i'); ?>
                      <?php else: ?>
                        <span class="badge bg-warning text-dark">Belum Kembali</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php echo number_format($pm['km_awal']); ?> 
                      <?php if ($pm['km_akhir']): ?>
                        - <?php echo number_format($pm['km_akhir']); ?><br>
                        <small class="text-muted">(<?php echo number_format($pm['km_akhir'] - $pm['km_awal']); ?> km)</small>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($pm['denda'] > 0): ?>
                        <span class="text-danger"><strong><?php echo format_rupiah($pm['denda']); ?></strong></span>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($pm['tanggal_kembali_aktual']): ?>
                        <span class="status-badge status-completed">Selesai</span>
                      <?php else: ?>
                        <span class="status-badge status-ongoing">Ongoing</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="peminjaman.php?edit=<?php echo $pm['id']; ?>" 
                           class="btn btn-warning" title="Edit">
                          <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="pesanan_detail.php?id=<?php echo $pm['pesanan_id']; ?>" 
                           class="btn btn-info" title="Detail Pesanan">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="peminjaman.php?action=delete&id=<?php echo $pm['id']; ?>" 
                           class="btn btn-danger" 
                           title="Hapus"
                           onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">Belum ada data peminjaman</td>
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