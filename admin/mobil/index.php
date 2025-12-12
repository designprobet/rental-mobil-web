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

// DELETE MOBIL (SOFT DELETE - Ubah status jadi 'deleted')
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $mobil_id = intval($_GET['id']);
    
    // Check apakah mobil sedang dalam pesanan aktif
    $check_active = get_single_row("SELECT id FROM pesanan WHERE mobil_id = $mobil_id AND status IN ('confirmed', 'ongoing') LIMIT 1");
    
    if ($check_active) {
        $error = '❌ Mobil tidak bisa diarsipkan karena sedang dalam pesanan aktif! <br><small>Tunggu hingga pesanan selesai atau dibatalkan terlebih dahulu.</small>';
    } else {
        // SOFT DELETE: Ubah status jadi 'deleted'
        if (execute_query("UPDATE mobil SET status = 'deleted', updated_at = NOW() WHERE id = $mobil_id")) {
            $success = '✅ Mobil berhasil diarsipkan! Data tetap tersimpan untuk riwayat.';
        } else {
            $error = 'Gagal mengarsipkan mobil! Error: ' . mysqli_error($GLOBALS['conn']);
        }
    }
}

// ADD/UPDATE MOBIL
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mobil_id = $_POST['mobil_id'] ?? 0;
    $brand = clean_input($_POST['brand']);
    $nama_mobil = clean_input($_POST['nama_mobil']);
    $tahun = intval($_POST['tahun']);
    $warna = clean_input($_POST['warna']);
    $plat_nomor = clean_input($_POST['plat_nomor']);
    $harga_per_hari = floatval($_POST['harga_per_hari']);
    $kapasitas_penumpang = intval($_POST['kapasitas_penumpang']);
    $transmisi = clean_input($_POST['transmisi']);
    $jenis_bahan_bakar = clean_input($_POST['jenis_bahan_bakar']);
    $status = clean_input($_POST['status']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $fasilitas_ids = $_POST['fasilitas'] ?? [];
    
    // Handle file upload
    $foto_name = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $file_type = $_FILES['foto']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto_name = 'mobil_' . time() . '.' . $extension;
            $upload_path = '../Picture/' . $foto_name;
            
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $error = 'Gagal mengupload foto!';
            }
        } else {
            $error = 'Format foto tidak valid! Hanya JPG, JPEG, dan PNG.';
        }
    }
    
    if (!$error) {
        if ($mobil_id > 0) {
            // UPDATE MOBIL
            $mobil_lama = get_mobil_by_id($mobil_id);
            $foto_final = $foto_name ? $foto_name : $mobil_lama['foto'];
            
            $query = "UPDATE mobil SET 
                      brand = ?, nama_mobil = ?, tahun = ?, warna = ?, plat_nomor = ?,
                      harga_per_hari = ?, kapasitas_penumpang = ?, transmisi = ?,
                      jenis_bahan_bakar = ?, status = ?, foto = ?, deskripsi = ?,
                      updated_at = NOW()
                      WHERE id = ?";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ssissdisssssi",  // ✅ 13 characters untuk 13 placeholders
                $brand, $nama_mobil, $tahun, $warna, $plat_nomor,
                $harga_per_hari, $kapasitas_penumpang, $transmisi,
                $jenis_bahan_bakar, $status, $foto_final, $deskripsi, $mobil_id
            );
            
            if (mysqli_stmt_execute($stmt)) {
                // Update fasilitas
                execute_query("DELETE FROM mobil_fasilitas WHERE mobil_id = $mobil_id");
                foreach ($fasilitas_ids as $fid) {
                    execute_query("INSERT INTO mobil_fasilitas (mobil_id, fasilitas_id) VALUES ($mobil_id, $fid)");
                }
                
                // Hapus foto lama jika ada foto baru
                if ($foto_name && $mobil_lama['foto'] != $foto_final) {
                    @unlink('../Picture/' . $mobil_lama['foto']);
                }
                
                $success = 'Mobil berhasil diupdate!';
            } else {
                $error = 'Gagal mengupdate mobil! Error: ' . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
            
        } else {
            // INSERT NEW MOBIL
            if (!$foto_name) {
                $error = 'Foto mobil wajib diupload!';
            } else {
                $query = "INSERT INTO mobil (
                          brand, nama_mobil, tahun, warna, plat_nomor, harga_per_hari,
                          kapasitas_penumpang, transmisi, jenis_bahan_bakar, status,
                          foto, deskripsi, created_at
                          ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "ssissdisssss",
                    $brand, $nama_mobil, $tahun, $warna, $plat_nomor, $harga_per_hari,
                    $kapasitas_penumpang, $transmisi, $jenis_bahan_bakar, $status,
                    $foto_name, $deskripsi
                );
                
                if (mysqli_stmt_execute($stmt)) {
                    $new_mobil_id = mysqli_insert_id($conn);
                    
                    // Insert fasilitas
                    foreach ($fasilitas_ids as $fid) {
                        execute_query("INSERT INTO mobil_fasilitas (mobil_id, fasilitas_id) VALUES ($new_mobil_id, $fid)");
                    }
                    
                    $success = 'Mobil berhasil ditambahkan!';
                } else {
                    $error = 'Gagal menambahkan mobil! Error: ' . mysqli_stmt_error($stmt);
                    @unlink('../Picture/' . $foto_name);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Get all mobil (EXCLUDE deleted mobil)
$mobil_list = get_multiple_rows("
    SELECT m.*, 
           GROUP_CONCAT(f.nama_fasilitas ORDER BY f.nama_fasilitas SEPARATOR ', ') as fasilitas_names,
           GROUP_CONCAT(mf.fasilitas_id) as fasilitas_ids
    FROM mobil m
    LEFT JOIN mobil_fasilitas mf ON m.id = mf.mobil_id
    LEFT JOIN fasilitas_master f ON mf.fasilitas_id = f.id
    WHERE m.status != 'deleted'
    GROUP BY m.id
    ORDER BY m.created_at DESC
");

// Get all fasilitas for checkbox
$fasilitas_list = get_multiple_rows("SELECT * FROM fasilitas_master ORDER BY nama_fasilitas ASC");

// Get mobil for edit (if id provided)
$edit_mobil = null;
if (isset($_GET['edit'])) {
    $edit_mobil = get_mobil_by_id(intval($_GET['edit']));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mobil - Sovereign Administrator</title>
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
    .mobil-image { width: 100px; height: 70px; object-fit: cover; border-radius: 8px; }
    .status-badge {
      padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
    }
    .status-tersedia { background: #d4edda; color: #155724; }
    .status-disewa { background: #fff3cd; color: #856404; }
    .status-maintenance { background: #f8d7da; color: #721c24; }
    .status-deleted { background: #6c757d; color: white; }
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
      <a href="mobil.php" class="active"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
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
    <h3 class="fw-bold mb-4 text-dark">Data Mobil</h3>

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

    <!-- Form Add/Edit Mobil -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">
          <?php echo $edit_mobil ? 'Edit Data Mobil' : 'Tambah Data Mobil'; ?>
        </h6>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="mobil_id" value="<?php echo $edit_mobil['id'] ?? 0; ?>">
          
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Brand/Merk</label>
              <input type="text" name="brand" class="form-control" 
                     value="<?php echo $edit_mobil['brand'] ?? ''; ?>" 
                     placeholder="Contoh: Toyota" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Nama Mobil</label>
              <input type="text" name="nama_mobil" class="form-control" 
                     value="<?php echo $edit_mobil['nama_mobil'] ?? ''; ?>" 
                     placeholder="Contoh: Avanza" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" 
                     value="<?php echo $edit_mobil['tahun'] ?? date('Y'); ?>" 
                     min="2000" max="<?php echo date('Y') + 1; ?>" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Warna</label>
              <input type="text" name="warna" class="form-control" 
                     value="<?php echo $edit_mobil['warna'] ?? ''; ?>" 
                     placeholder="Contoh: Hitam" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Plat Nomor</label>
              <input type="text" name="plat_nomor" class="form-control" 
                     value="<?php echo $edit_mobil['plat_nomor'] ?? ''; ?>" 
                     placeholder="Contoh: B1234XYZ" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Harga Sewa / Hari</label>
              <input type="number" name="harga_per_hari" class="form-control" 
                     value="<?php echo $edit_mobil['harga_per_hari'] ?? ''; ?>" 
                     placeholder="350000" step="1000" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-3">
              <label class="form-label">Kapasitas Penumpang</label>
              <input type="number" name="kapasitas_penumpang" class="form-control" 
                     value="<?php echo $edit_mobil['kapasitas_penumpang'] ?? ''; ?>" 
                     min="2" max="20" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Transmisi</label>
              <select name="transmisi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Manual" <?php echo ($edit_mobil['transmisi'] ?? '') == 'Manual' ? 'selected' : ''; ?>>Manual</option>
                <option value="Automatic" <?php echo ($edit_mobil['transmisi'] ?? '') == 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Jenis Bahan Bakar</label>
              <input type="text" name="jenis_bahan_bakar" class="form-control" 
                     value="<?php echo $edit_mobil['jenis_bahan_bakar'] ?? ''; ?>" 
                     placeholder="Petrol/Diesel/Electric">
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="tersedia" <?php echo ($edit_mobil['status'] ?? '') == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                <option value="disewa" <?php echo ($edit_mobil['status'] ?? '') == 'disewa' ? 'selected' : ''; ?>>Disewa</option>
                <option value="maintenance" <?php echo ($edit_mobil['status'] ?? '') == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                <?php if ($edit_mobil && $edit_mobil['status'] == 'deleted'): ?>
                  <option value="deleted" selected>Deleted/Archived</option>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Foto Mobil <?php echo $edit_mobil ? '(Kosongkan jika tidak ingin diubah)' : ''; ?></label>
              <input type="file" name="foto" class="form-control" accept="image/*" <?php echo $edit_mobil ? '' : 'required'; ?>>
              <?php if ($edit_mobil && $edit_mobil['foto']): ?>
                <small class="text-muted">Foto saat ini: <?php echo $edit_mobil['foto']; ?></small>
              <?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Fasilitas</label>
              <div class="border rounded p-2" style="max-height: 120px; overflow-y: auto;">
                <?php 
                $selected_fasilitas = $edit_mobil ? explode(',', $edit_mobil['fasilitas_ids'] ?? '') : [];
                foreach ($fasilitas_list as $fas): 
                ?>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fasilitas[]" 
                           value="<?php echo $fas['id']; ?>" 
                           id="fas_<?php echo $fas['id']; ?>"
                           <?php echo in_array($fas['id'], $selected_fasilitas) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="fas_<?php echo $fas['id']; ?>">
                      <?php echo $fas['nama_fasilitas']; ?>
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" 
                      placeholder="Deskripsi singkat tentang mobil..."><?php echo $edit_mobil['deskripsi'] ?? ''; ?></textarea>
          </div>

          <button type="submit" class="btn btn-maroon">
            <i class="bi bi-save me-1"></i><?php echo $edit_mobil ? 'Update Data' : 'Simpan Data'; ?>
          </button>
          <?php if ($edit_mobil): ?>
            <a href="mobil.php" class="btn btn-secondary">
              <i class="bi bi-x-circle me-1"></i>Batal Edit
            </a>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <!-- Tabel Data Mobil -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Mobil</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-secondary">
              <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Brand & Nama</th>
                <th>Plat</th>
                <th>Tahun</th>
                <th>Harga/Hari</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($mobil_list) > 0): ?>
                <?php foreach ($mobil_list as $index => $mobil): ?>
                  <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td>
                      <img src="../Picture/<?php echo $mobil['foto']; ?>" 
                           alt="<?php echo $mobil['nama_mobil']; ?>" 
                           class="mobil-image"
                           onerror="if(this.src!='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNlMGUwZTAiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'){this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNlMGUwZTAiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'}">
                    </td>
                    <td>
                      <strong><?php echo $mobil['brand']; ?></strong><br>
                      <small class="text-muted"><?php echo $mobil['nama_mobil']; ?></small>
                    </td>
                    <td><?php echo $mobil['plat_nomor']; ?></td>
                    <td><?php echo $mobil['tahun']; ?></td>
                    <td><?php echo format_rupiah($mobil['harga_per_hari']); ?></td>
                    <td><?php echo $mobil['kapasitas_penumpang']; ?> orang</td>
                    <td>
                      <span class="status-badge status-<?php echo $mobil['status']; ?>">
                        <?php echo ucfirst($mobil['status']); ?>
                      </span>
                    </td>
                    <td>
                      <a href="mobil.php?edit=<?php echo $mobil['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                      </a>
                      <a href="mobil.php?action=delete&id=<?php echo $mobil['id']; ?>" 
                         class="btn btn-danger btn-sm" 
                         title="Arsipkan"
                         onclick="return confirm('Arsipkan mobil <?php echo $mobil['nama_mobil']; ?>?\n\nData tidak akan dihapus permanent, hanya diarsipkan.')">
                        <i class="bi bi-archive"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">Belum ada data mobil</td>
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