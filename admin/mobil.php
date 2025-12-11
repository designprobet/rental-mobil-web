<?php
// Converted from HTML to PHP
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sovereign Administrator - Data Mobil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Emblema+One&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      width: 230px;
      background-color: #360303;
      position: fixed;
      top: 0; left: 0;
      height: 100%;
      color: white;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sidebar a { color: white; padding: 10px 20px; text-decoration: none; display: block; }
    .sidebar a:hover, .sidebar a.active { background-color: white; color: #360303; border-radius: 20px; margin: 5px 10px; padding: 10px 15px; }
    .content { margin-left: 240px; padding: 20px; }
    .btn-maroon { background-color: #360303; color: white; }
    .btn-maroon:hover { background-color: #7a2c2c; color: white; }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <h5 class="text-center mb-4 fw-bold" style="font-family: 'Emblema One', cursive;"><span style="font-size: 2rem;">Sovereign</span> <span style="font-size: 1rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Administrator</span></h5>
      <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a href="mobil.php" class="active"><i class="bi bi-car-front me-2"></i>Data Mobil</a>
      <a href="fasilitas.php"><i class="bi bi-wrench-adjustable me-2"></i>Fasilitas Mobil</a>
      <a href="pesanan.php"><i class="bi bi-receipt me-2"></i>Pesanan</a>
      <a href="peminjaman.php"><i class="bi bi-clock-history me-2"></i>Peminjaman</a>
      <a href="transaksi.php"><i class="bi bi-wallet2 me-2"></i>Transaksi</a>
      <a href="karyawan.php"><i class="bi bi-people me-2"></i>Karyawan</a>
    </div>
    <div class="p-3">
      <a href="login.php" class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</a>
    </div>
  </div>

  <!-- Konten -->
  <div class="content mt-5 pt-3">
    <h3 class="fw-bold mb-4 text-dark">Data Mobil</h3>

    <!-- Notifikasi (statis) -->
    <div id="notification-area"></div>

    <!-- Form Tambah Mobil (demo statis, tidak mengirim ke server) -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Tambah Data Mobil</h6>
      </div>
      <div class="card-body">
        <form id="formTambah" onsubmit="event.preventDefault(); alert('Demo: form tidak terkirim (no backend).')" enctype="multipart/form-data">
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Merk Mobil</label>
              <input type="text" name="merk" class="form-control" required placeholder="Contoh: Toyota">
            </div>
            <div class="col-md-4">
              <label class="form-label">Nama Mobil</label>
              <input type="text" name="nama" class="form-control" required placeholder="Contoh: Avanza">
            </div>
            <div class="col-md-4">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" required placeholder="Contoh: 2022">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Harga Sewa / Hari</label>
              <input type="number" name="harga" class="form-control" required placeholder="350000">
            </div>
            <div class="col-md-4">
              <label class="form-label">Warna Mobil</label>
              <input type="text" name="warna" class="form-control" required placeholder="Contoh: Hitam">
            </div>
            <div class="col-md-4">
              <label class="form-label">Plat Nomor</label>
              <input type="text" name="plat" class="form-control" required placeholder="Contoh: B1234XYZ">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Disewa">Disewa</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Foto Mobil</label>
              <input type="file" name="foto" class="form-control">
            </div>
          </div>
          <button type="submit" class="btn btn-maroon">
            <i class="bi bi-save me-1"></i> Simpan Data (Demo)
          </button>
        </form>
      </div>
    </div>

    <!-- Daftar Mobil (contoh statis) -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h6 class="fw-bold mb-0">Daftar Mobil</h6>
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle">
          <thead class="table-secondary">
            <tr>
              <th>No</th>
              <th>Merk</th>
              <th>Nama Mobil</th>
              <th>Tahun</th>
              <th>Warna</th>
              <th>Plat Nomor</th>
              <th>Harga Sewa</th>
              <th>Status</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Toyota</td>
              <td>Avanza</td>
              <td>2022</td>
              <td>Hitam</td>
              <td>B1234XYZ</td>
              <td>Rp 350.000</td>
              <td><span class="badge bg-success">Tersedia</span></td>
              <td><img src="../Picture/sample-car-1.jpg" width="70" class="rounded" alt="-"></td>
              <td>
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>Daihatsu</td>
              <td>Xenia</td>
              <td>2021</td>
              <td>Silver</td>
              <td>B5678ABC</td>
              <td>Rp 320.000</td>
              <td><span class="badge bg-secondary">Disewa</span></td>
              <td><small class="text-muted">-</small></td>
              <td>
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td>3</td>
              <td>Mitsubishi</td>
              <td>Xpander</td>
              <td>2023</td>
              <td>Putih</td>
              <td>B9012DEF</td>
              <td>Rp 450.000</td>
              <td><span class="badge bg-success">Tersedia</span></td>
              <td><img src="../Picture/sample-car-2.jpg" width="70" class="rounded" alt="-"></td>
              <td>
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
