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

// DELETE KARYAWAN
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $karyawan_id = intval($_GET['id']);
    
    // Tidak bisa hapus diri sendiri
    if ($karyawan_id == $_SESSION['admin_id']) {
        $error = 'Anda tidak bisa menghapus akun sendiri!';
    } else {
        // Check if karyawan sebagai supir di pesanan aktif
        $check = get_single_row("SELECT id FROM pesanan WHERE supir_id = $karyawan_id AND status IN ('confirmed', 'ongoing') LIMIT 1");
        
        if ($check) {
            $error = 'Karyawan tidak bisa dihapus karena masih ada pesanan aktif!';
        } else {
            // Get foto untuk dihapus
            $karyawan = get_single_row("SELECT foto FROM karyawan WHERE id = $karyawan_id");
            
            // Set NULL dulu untuk pesanan lama
            execute_query("UPDATE pesanan SET supir_id = NULL WHERE supir_id = $karyawan_id");
            execute_query("UPDATE transaksi SET verified_by = NULL WHERE verified_by = $karyawan_id");
            
            if (execute_query("DELETE FROM karyawan WHERE id = $karyawan_id")) {
                // Hapus foto jika ada
                if ($karyawan && $karyawan['foto'] && file_exists('../uploads/karyawan/' . $karyawan['foto'])) {
                    @unlink('../uploads/karyawan/' . $karyawan['foto']);
                }
                $success = 'Karyawan berhasil dihapus!';
            } else {
                $error = 'Gagal menghapus karyawan!';
            }
        }
    }
}

// ADD/UPDATE KARYAWAN
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $karyawan_id = $_POST['karyawan_id'] ?? 0;
    $nama = clean_input($_POST['nama']);
    $username = clean_input($_POST['username']);
    $role = clean_input($_POST['role']);
    $pengalaman_tahun = intval($_POST['pengalaman_tahun'] ?? 0);
    $status = clean_input($_POST['status']);
    
    // Password hanya diupdate jika diisi
    $password = $_POST['password'] ?? '';
    $password_hash = '';
    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    }
    
    // Handle file upload
    $foto_name = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $file_type = $_FILES['foto']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            // Create directory if not exists
            if (!file_exists('../uploads/karyawan')) {
                mkdir('../uploads/karyawan', 0755, true);
            }
            
            $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto_name = 'karyawan_' . time() . '.' . $extension;
            $upload_path = '../uploads/karyawan/' . $foto_name;
            
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $error = 'Gagal mengupload foto!';
            }
        } else {
            $error = 'Format foto tidak valid! Hanya JPG, JPEG, dan PNG.';
        }
    }
    
    if (!$error) {
        if ($karyawan_id > 0) {
          // UPDATE KARYAWAN
          $karyawan_lama = get_single_row("SELECT foto FROM karyawan WHERE id = $karyawan_id");
          $foto_final = $foto_name ? $foto_name : $karyawan_lama['foto'];
          
          if (!empty($password)) {
              $query = "UPDATE karyawan SET 
                        nama = ?, username = ?, password = ?, role = ?,
                        pengalaman_tahun = ?, status = ?, foto = ?, updated_at = NOW()
                        WHERE id = ?";
              $stmt = mysqli_prepare($conn, $query);
              mysqli_stmt_bind_param($stmt, "ssssissi", 
                  $nama, $username, $password_hash, $role, 
                  $pengalaman_tahun, $status, $foto_final, $karyawan_id
              );
          } else {
              $query = "UPDATE karyawan SET 
                        nama = ?, username = ?, role = ?,
                        pengalaman_tahun = ?, status = ?, foto = ?, updated_at = NOW()
                        WHERE id = ?";
              $stmt = mysqli_prepare($conn, $query);
              mysqli_stmt_bind_param($stmt, "sssissi", 
                  $nama, $username, $role, 
                  $pengalaman_tahun, $status, $foto_final, $karyawan_id
              );
          }
          
          if (mysqli_stmt_execute($stmt)) {
              // Hapus foto lama jika ada foto baru
              if ($foto_name && $karyawan_lama['foto'] != $foto_final && $karyawan_lama['foto']) {
                  @unlink('../uploads/karyawan/' . $karyawan_lama['foto']);
              }
              
              // ✅ UPDATE SESSION JIKA EDIT DIRI SENDIRI
              if ($karyawan_id == $_SESSION['admin_id']) {
                  $_SESSION['admin_nama'] = $nama;
                  $_SESSION['admin_username'] = $username;
              }
              
              $success = 'Data karyawan berhasil diupdate!';
          } else {
              $error = 'Gagal mengupdate karyawan!';
          }
          mysqli_stmt_close($stmt);
            
        } else {
            // INSERT NEW KARYAWAN
            if (empty($password)) {
                $error = 'Password wajib diisi untuk karyawan baru!';
            } else {
                $query = "INSERT INTO karyawan (
                          nama, username, password, role, pengalaman_tahun, 
                          status, foto, created_at
                          ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
                
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "ssssiss", 
                    $nama, $username, $password_hash, $role, 
                    $pengalaman_tahun, $status, $foto_name
                );
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = 'Karyawan berhasil ditambahkan!';
                } else {
                    $error = 'Gagal menambahkan karyawan! Username mungkin sudah digunakan.';
                    // Hapus foto jika gagal insert
                    if ($foto_name) {
                        @unlink('../uploads/karyawan/' . $foto_name);
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Get all karyawan
$karyawan_list = get_multiple_rows("SELECT * FROM karyawan ORDER BY created_at DESC");

// Get karyawan for edit
$edit_karyawan = null;
if (isset($_GET['edit'])) {
    $edit_karyawan = get_single_row("SELECT * FROM karyawan WHERE id = " . intval($_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Karyawan - Sovereign Administrator</title>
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
    .role-badge {
      padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
    }
    .role-admin { background: #dc3545; color: white; }
    .role-supir { background: #0dcaf0; color: white; }
    .role-pegawai { background: #198754; color: white; }
    .status-badge {
      padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
    }
    .status-active { background: #d4edda; color: #155724; }
    .status-inactive { background: #f8d7da; color: #721c24; }
    .karyawan-foto {
      width: 60px; height: 60px; object-fit: cover; border-radius: 50%;
    }
    .foto-preview {
      width: 120px; height: 120px; object-fit: cover; border-radius: 8px;
      border: 2px solid #ddd;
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
      <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
      <a href="karyawan.php" class="active"><i class="bi bi-people me-2"></i>Karyawan</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Karyawan</h3>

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

    <!-- Form Add/Edit Karyawan -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">
          <?php echo $edit_karyawan ? 'Edit Data Karyawan' : 'Tambah Data Karyawan'; ?>
        </h6>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="karyawan_id" value="<?php echo $edit_karyawan['id'] ?? 0; ?>">
          
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" 
                     value="<?php echo $edit_karyawan['nama'] ?? ''; ?>" 
                     placeholder="Nama lengkap" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" 
                     value="<?php echo $edit_karyawan['username'] ?? ''; ?>" 
                     placeholder="Username untuk login" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Password <?php echo $edit_karyawan ? '(Kosongkan jika tidak ingin diubah)' : ''; ?></label>
              <input type="password" name="password" class="form-control" 
                     placeholder="Minimal 6 karakter" 
                     <?php echo $edit_karyawan ? '' : 'required'; ?>>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-3">
              <label class="form-label">Role</label>
              <select name="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?php echo ($edit_karyawan['role'] ?? '') == 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="supir" <?php echo ($edit_karyawan['role'] ?? '') == 'supir' ? 'selected' : ''; ?>>Supir</option>
                <option value="pegawai" <?php echo ($edit_karyawan['role'] ?? '') == 'pegawai' ? 'selected' : ''; ?>>Pegawai</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Pengalaman (Tahun)</label>
              <input type="number" name="pengalaman_tahun" class="form-control" 
                     value="<?php echo $edit_karyawan['pengalaman_tahun'] ?? 0; ?>" 
                     min="0" max="50">
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="active" <?php echo ($edit_karyawan['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo ($edit_karyawan['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Foto Karyawan</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
              <small class="text-muted">JPG, JPEG, PNG</small>
            </div>
          </div>

          <?php if ($edit_karyawan && $edit_karyawan['foto']): ?>
            <div class="row mb-3">
              <div class="col-md-12">
                <label class="form-label">Foto Saat Ini:</label><br>
                <img src="../uploads/karyawan/<?php echo $edit_karyawan['foto']; ?>" 
                     class="foto-preview" alt="Foto Karyawan"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
                <br><small class="text-muted">Upload foto baru untuk mengubah</small>
              </div>
            </div>
          <?php endif; ?>

          <button type="submit" class="btn btn-maroon">
            <i class="bi bi-save me-1"></i><?php echo $edit_karyawan ? 'Update Data' : 'Simpan Data'; ?>
          </button>
          <?php if ($edit_karyawan): ?>
            <a href="karyawan.php" class="btn btn-secondary">
              <i class="bi bi-x-circle me-1"></i>Batal Edit
            </a>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <!-- Tabel Data Karyawan -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Karyawan</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-secondary">
              <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
                <th>Pengalaman</th>
                <th>Status</th>
                <th>Terdaftar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($karyawan_list) > 0): ?>
                <?php foreach ($karyawan_list as $index => $karyawan): ?>
                  <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td>
                      <?php if ($karyawan['foto']): ?>
                        <img src="../uploads/karyawan/<?php echo $karyawan['foto']; ?>" 
                             class="karyawan-foto" alt="Foto"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMzAiIGZpbGw9IiNlMGUwZTAiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm88L3RleHQ+PC9zdmc+'">
                      <?php else: ?>
                        <div class="karyawan-foto d-flex align-items-center justify-content-center bg-light" style="border-radius: 50%;">
                          <i class="bi bi-person-circle" style="font-size: 2rem; color: #999;"></i>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td><strong><?php echo $karyawan['nama']; ?></strong></td>
                    <td><?php echo $karyawan['username']; ?></td>
                    <td>
                      <span class="role-badge role-<?php echo $karyawan['role']; ?>">
                        <?php echo ucfirst($karyawan['role']); ?>
                      </span>
                    </td>
                    <td><?php echo $karyawan['pengalaman_tahun']; ?> tahun</td>
                    <td>
                      <span class="status-badge status-<?php echo $karyawan['status']; ?>">
                        <?php echo ucfirst($karyawan['status']); ?>
                      </span>
                    </td>
                    <td><?php echo format_tanggal($karyawan['created_at'], 'd M Y'); ?></td>
                    <td>
                      <a href="karyawan.php?edit=<?php echo $karyawan['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                      </a>
                      <?php if ($karyawan['id'] != $_SESSION['admin_id']): ?>
                        <a href="karyawan.php?action=delete&id=<?php echo $karyawan['id']; ?>" 
                           class="btn btn-danger btn-sm" 
                           title="Hapus"
                           onclick="return confirm('Yakin ingin menghapus karyawan <?php echo $karyawan['nama']; ?>?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled title="Tidak bisa hapus diri sendiri">
                          <i class="bi bi-trash"></i>
                        </button>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">Belum ada data karyawan</td>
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