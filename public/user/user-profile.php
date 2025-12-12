<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


// Check if user logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php?redirect=user-profile.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get user data
$user = get_user_by_id($user_id);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama = clean_input($_POST['nama']);
        $email = clean_input($_POST['email']);
        $phone = clean_input($_POST['phone']);
        $alamat = clean_input($_POST['alamat']);
        
        $result = update_user_profile($user_id, $nama, $email, $phone, $alamat);
        
        if ($result['success']) {
            // Update session
            $_SESSION['user_nama'] = $nama;
            $_SESSION['user_email'] = $email;
            
            // Refresh user data
            $user = get_user_by_id($user_id);
            
            $success = 'Profil berhasil diperbarui!';
        } else {
            $error = $result['message'];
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
        } else {
            $result = update_password($user_id, $old_password, $new_password);
            
            if ($result['success']) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil Saya - Sovereign Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .profile-container {
      padding-top: 100px;
      padding-bottom: 50px;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 30px;
    }

    .profile-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
      padding: 30px;
      margin-bottom: 20px;
    }

    .card-header-custom {
      font-size: 1.3rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 2px solid #360303;
    }

    .form-label {
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }

    .form-control, .form-select {
      border-radius: 8px;
      border: 1.5px solid #ddd;
      padding: 10px 15px;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: #360303;
      box-shadow: 0 0 0 0.2rem rgba(54, 3, 3, 0.15);
    }

    .btn-save {
      background-color: #360303;
      color: white;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-save:hover {
      background-color: #6a0b0b;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
    }

    .profile-avatar {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 4rem;
      font-weight: 700;
      margin: 0 auto 20px;
    }

    .profile-info {
      text-align: center;
    }

    .profile-name {
      font-size: 1.8rem;
      font-weight: 700;
      color: #360303;
      margin-bottom: 5px;
    }

    .profile-email {
      color: #666;
      font-size: 1rem;
      margin-bottom: 15px;
    }

    .stats-card {
      background: linear-gradient(135deg, #360303 0%, #6a0b0b 100%);
      color: white;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      margin-bottom: 20px;
    }

    .stats-number {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .stats-label {
      font-size: 0.9rem;
      opacity: 0.9;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container profile-container">
    <h1 class="section-title">Profil Saya</h1>

    <?php if ($error): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="row">
      <!-- Left Column - Profile Info -->
      <div class="col-lg-4">
        <div class="profile-card">
          <div class="profile-info">
            <div class="profile-avatar">
              <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
            </div>
            <div class="profile-name"><?php echo $user['nama']; ?></div>
            <div class="profile-email">
              <i class="bi bi-envelope me-1"></i><?php echo $user['email']; ?>
            </div>
            <div class="text-muted">
              <i class="bi bi-phone me-1"></i><?php echo $user['phone']; ?>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <?php
        $total_pesanan = get_single_row("SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id");
        $active_pesanan = get_single_row("SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id AND status IN ('pending', 'confirmed', 'ongoing')");
        ?>
        <div class="row">
          <div class="col-6">
            <div class="stats-card">
              <div class="stats-number"><?php echo $total_pesanan['total']; ?></div>
              <div class="stats-label">Total Pesanan</div>
            </div>
          </div>
          <div class="col-6">
            <div class="stats-card">
              <div class="stats-number"><?php echo $active_pesanan['total']; ?></div>
              <div class="stats-label">Pesanan Aktif</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column - Edit Forms -->
      <div class="col-lg-8">
        <!-- Edit Profile -->
        <div class="profile-card">
          <div class="card-header-custom">
            <i class="bi bi-person-circle me-2"></i>Edit Profil
          </div>
          <form method="POST">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" 
                       value="<?php echo htmlspecialchars($user['nama']); ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">No. Telepon</label>
              <input type="tel" name="phone" class="form-control" 
                     value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($user['alamat']); ?></textarea>
            </div>

            <button type="submit" name="update_profile" class="btn-save">
              <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>
          </form>
        </div>

        <!-- Change Password -->
        <div class="profile-card">
          <div class="card-header-custom">
            <i class="bi bi-lock-fill me-2"></i>Ubah Password
          </div>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Password Lama</label>
              <input type="password" name="old_password" class="form-control" 
                     placeholder="Masukkan password lama" required>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="new_password" class="form-control" 
                       placeholder="Minimal 6 karakter" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" class="form-control" 
                       placeholder="Ketik ulang password baru" required>
              </div>
            </div>

            <button type="submit" name="change_password" class="btn-save">
              <i class="bi bi-key me-2"></i>Ubah Password
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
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