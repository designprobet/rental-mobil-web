<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin_auth.php';


require_admin_login();
check_session_timeout();

$success = '';
$error = '';

// Get current admin data
$admin_id = $_SESSION['admin_id'];
$admin = get_single_row("SELECT * FROM karyawan WHERE id = $admin_id");

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama = clean_input($_POST['nama']);
        $username = clean_input($_POST['username']);
        $pengalaman_tahun = intval($_POST['pengalaman_tahun']);
        
        // Handle foto upload
        $foto_name = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
            $file_type = $_FILES['foto']['type'];
            
            if (in_array($file_type, $allowed_types)) {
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
            $foto_final = $foto_name ? $foto_name : $admin['foto'];
            
            $query = "UPDATE karyawan SET 
                      nama = ?, username = ?, pengalaman_tahun = ?, foto = ?, 
                      updated_at = NOW()
                      WHERE id = ?";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ssisi", $nama, $username, $pengalaman_tahun, $foto_final, $admin_id);
            
            if (mysqli_stmt_execute($stmt)) {
                // Hapus foto lama jika ada foto baru
                if ($foto_name && $admin['foto'] != $foto_final && $admin['foto']) {
                    @unlink('../uploads/karyawan/' . $admin['foto']);
                }
                
                // ✅ UPDATE SESSION DATA
                $_SESSION['admin_nama'] = $nama;
                $_SESSION['admin_username'] = $username;
                
                // Refresh admin data
                $admin = get_single_row("SELECT * FROM karyawan WHERE id = $admin_id");
                
                $success = 'Profil berhasil diupdate!';
            } else {
                $error = 'Gagal mengupdate profil!';
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // Handle password change
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'Semua field password harus diisi!';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Password baru dan konfirmasi tidak cocok!';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password baru minimal 6 karakter!';
        } elseif (!password_verify($old_password, $admin['password'])) {
            $error = 'Password lama salah!';
        } else {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            $query = "UPDATE karyawan SET password = ?, updated_at = NOW() WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "si", $new_password_hash, $admin_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = 'Gagal mengubah password!';
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - Sovereign Administrator</title>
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
    .profile-photo {
      width: 150px; height: 150px; object-fit: cover; border-radius: 50%;
      border: 5px solid #360303;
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
    <h3 class="fw-bold mb-4 text-dark">Profile Saya</h3>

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
      <!-- Profile Info -->
      <div class="col-lg-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <?php if ($admin['foto']): ?>
              <img src="../uploads/karyawan/<?php echo $admin['foto']; ?>" 
                   class="profile-photo mb-3" alt="Profile Photo"
                   onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSI3NSIgY3k9Ijc1IiByPSI3NSIgZmlsbD0iI2UwZTBlMCIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBQaG90bzwvdGV4dD48L3N2Zz4='">
            <?php else: ?>
              <div class="profile-photo mb-3 d-flex align-items-center justify-content-center bg-light mx-auto">
                <i class="bi bi-person-circle" style="font-size: 5rem; color: #999;"></i>
              </div>
            <?php endif; ?>
            
            <h5 class="fw-bold mb-1"><?php echo $admin['nama']; ?></h5>
            <p class="text-muted mb-2">@<?php echo $admin['username']; ?></p>
            
            <span class="badge bg-danger mb-3"><?php echo ucfirst($admin['role']); ?></span>
            
            <div class="mt-3">
              <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i>
                Bergabung sejak <?php echo format_tanggal($admin['created_at'], 'd M Y'); ?>
              </small>
            </div>
          </div>
        </div>

        <div class="card shadow-sm mt-3">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Informasi</h6>
            <div class="mb-2">
              <small class="text-muted">Pengalaman</small><br>
              <strong><?php echo $admin['pengalaman_tahun']; ?> tahun</strong>
            </div>
            <div class="mb-2">
              <small class="text-muted">Status</small><br>
              <span class="badge bg-success"><?php echo ucfirst($admin['status']); ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Forms -->
      <div class="col-lg-8">
        <!-- Edit Profile -->
        <div class="card shadow-sm mb-3">
          <div class="card-header bg-white">
            <h6 class="fw-bold mb-0">Edit Profil</h6>
          </div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="nama" class="form-control" 
                         value="<?php echo $admin['nama']; ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Username</label>
                  <input type="text" name="username" class="form-control" 
                         value="<?php echo $admin['username']; ?>" required>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">Pengalaman (Tahun)</label>
                  <input type="number" name="pengalaman_tahun" class="form-control" 
                         value="<?php echo $admin['pengalaman_tahun']; ?>" min="0" max="50">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Foto Profil</label>
                  <input type="file" name="foto" class="form-control" accept="image/*">
                  <small class="text-muted">JPG, JPEG, PNG (Max 5MB)</small>
                </div>
              </div>

              <button type="submit" name="update_profile" class="btn btn-maroon">
                <i class="bi bi-save me-1"></i>Update Profil
              </button>
            </form>
          </div>
        </div>

        <!-- Change Password -->
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h6 class="fw-bold mb-0">Ubah Password</h6>
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Password Lama</label>
                <input type="password" name="old_password" class="form-control" 
                       placeholder="Masukkan password lama" required>
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">Password Baru</label>
                  <input type="password" name="new_password" class="form-control" 
                         placeholder="Minimal 6 karakter" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Konfirmasi Password Baru</label>
                  <input type="password" name="confirm_password" class="form-control" 
                         placeholder="Ketik ulang password baru" required>
                </div>
              </div>

              <button type="submit" name="change_password" class="btn btn-warning">
                <i class="bi bi-key me-1"></i>Ubah Password
              </button>
            </form>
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