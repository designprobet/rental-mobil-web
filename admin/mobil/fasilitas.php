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

// DELETE FASILITAS
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $fasilitas_id = intval($_GET['id']);
    
    // Check if fasilitas digunakan oleh mobil
    $check = get_single_row("SELECT COUNT(*) as total FROM mobil_fasilitas WHERE fasilitas_id = $fasilitas_id");
    
    if ($check['total'] > 0) {
        $error = "Fasilitas tidak bisa dihapus karena digunakan oleh <strong>{$check['total']}</strong> mobil!";
    } else {
        if (execute_query("DELETE FROM fasilitas_master WHERE id = $fasilitas_id")) {
            $success = 'Fasilitas berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus fasilitas!';
        }
    }
}

// ADD/UPDATE FASILITAS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fasilitas_id = $_POST['fasilitas_id'] ?? 0;
    $nama_fasilitas = clean_input($_POST['nama_fasilitas']);
    $keterangan = clean_input($_POST['keterangan']);
    
    if ($fasilitas_id > 0) {
        // UPDATE FASILITAS
        $query = "UPDATE fasilitas_master SET 
                  nama_fasilitas = ?, keterangan = ?, updated_at = NOW()
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssi", $nama_fasilitas, $keterangan, $fasilitas_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Fasilitas berhasil diupdate!';
        } else {
            $error = 'Gagal mengupdate fasilitas!';
        }
        mysqli_stmt_close($stmt);
        
    } else {
        // INSERT NEW FASILITAS
        $query = "INSERT INTO fasilitas_master (nama_fasilitas, keterangan, created_at) 
                  VALUES (?, ?, NOW())";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $nama_fasilitas, $keterangan);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Fasilitas berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan fasilitas!';
        }
        mysqli_stmt_close($stmt);
    }
}

// Get all fasilitas
$fasilitas_list = get_multiple_rows("SELECT * FROM fasilitas_master ORDER BY nama_fasilitas ASC");

// Get fasilitas for edit
$edit_fasilitas = null;
if (isset($_GET['edit'])) {
    $edit_fasilitas = get_single_row("SELECT * FROM fasilitas_master WHERE id = " . intval($_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Fasilitas Mobil - Sovereign Administrator</title>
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
    .fasilitas-card {
      border-left: 4px solid #360303;
      transition: all 0.3s ease;
    }
    .fasilitas-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
      <a href="fasilitas.php" class="active"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Fasilitas Mobil</h3>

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

    <div class="row">
      <!-- Form Add/Edit -->
      <div class="col-lg-4">
        <div class="card shadow-sm sticky-top" style="top: 80px;">
          <div class="card-header bg-white">
            <h6 class="fw-bold mb-0">
              <?php echo $edit_fasilitas ? 'Edit Fasilitas' : 'Tambah Fasilitas'; ?>
            </h6>
          </div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="fasilitas_id" value="<?php echo $edit_fasilitas['id'] ?? 0; ?>">
              
              <div class="mb-3">
                <label class="form-label">Nama Fasilitas <span class="text-danger">*</span></label>
                <input type="text" name="nama_fasilitas" class="form-control" 
                       value="<?php echo $edit_fasilitas['nama_fasilitas'] ?? ''; ?>" 
                       placeholder="Contoh: Air Conditioner" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" 
                          placeholder="Deskripsi singkat tentang fasilitas..."><?php echo $edit_fasilitas['keterangan'] ?? ''; ?></textarea>
              </div>

              <button type="submit" class="btn btn-maroon w-100">
                <i class="bi bi-save me-1"></i><?php echo $edit_fasilitas ? 'Update' : 'Simpan'; ?>
              </button>
              
              <?php if ($edit_fasilitas): ?>
                <a href="fasilitas.php" class="btn btn-secondary w-100 mt-2">
                  <i class="bi bi-x-circle me-1"></i>Batal Edit
                </a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>

      <!-- List Fasilitas -->
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h6 class="fw-bold mb-0">Daftar Fasilitas (<?php echo count($fasilitas_list); ?> fasilitas)</h6>
          </div>
          <div class="card-body">
            <?php if (count($fasilitas_list) > 0): ?>
              <div class="row g-3">
                <?php foreach ($fasilitas_list as $fas): ?>
                  <div class="col-md-6">
                    <div class="card fasilitas-card h-100">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                          <h6 class="fw-bold mb-0" style="color: #360303;">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            <?php echo $fas['nama_fasilitas']; ?>
                          </h6>
                          <div class="btn-group btn-group-sm">
                            <a href="fasilitas.php?edit=<?php echo $fas['id']; ?>" 
                               class="btn btn-warning" title="Edit">
                              <i class="bi bi-pencil"></i>
                            </a>
                            <a href="fasilitas.php?action=delete&id=<?php echo $fas['id']; ?>" 
                               class="btn btn-danger" 
                               title="Hapus"
                               onclick="return confirm('Yakin ingin menghapus fasilitas <?php echo $fas['nama_fasilitas']; ?>?')">
                              <i class="bi bi-trash"></i>
                            </a>
                          </div>
                        </div>
                        <p class="text-muted small mb-2">
                          <?php echo $fas['keterangan'] ?: '<em>Tidak ada keterangan</em>'; ?>
                        </p>
                        <small class="text-muted">
                          <i class="bi bi-calendar3 me-1"></i>
                          <?php echo format_tanggal($fas['created_at'], 'd M Y'); ?>
                        </small>
                        
                        <?php 
                        // Get count mobil yang punya fasilitas ini
                        $count = get_single_row("SELECT COUNT(*) as total FROM mobil_fasilitas WHERE fasilitas_id = {$fas['id']}");
                        if ($count['total'] > 0):
                        ?>
                          <br>
                          <small class="text-success">
                            <i class="bi bi-car-front me-1"></i>
                            Digunakan oleh <?php echo $count['total']; ?> mobil
                          </small>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted py-5">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Belum ada data fasilitas</p>
              </div>
            <?php endif; ?>
          </div>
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