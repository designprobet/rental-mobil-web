<?php
/**
 * Main Functions Library
 * Sovereign Car Rental System
 */

require_once __DIR__ . '/../public/charter/handler.php';
require_once __DIR__ . '/../public/user/invoice_generator.php';
require_once __DIR__ . '/../config/database.php';




// ==================== USER MANAGEMENT ====================

/**
 * Register new user
 */
function register_user($nama, $email, $phone, $password) {
    global $conn;
    
    // Check if email already exists
    $check = get_single_row("SELECT id FROM users WHERE email = '$email'");
    if ($check) {
        return ['success' => false, 'message' => 'Email sudah terdaftar!'];
    }
    
    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $nama = clean_input($nama);
    $email = clean_input($email);
    $phone = clean_input($phone);
    
    $query = "INSERT INTO users (nama, email, phone, password, status, created_at) 
              VALUES (?, ?, ?, ?, 'active', NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $phone, $password_hash);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal mendaftar, silahkan coba lagi!'];
}

/**
 * Login user
 */
function login_user($email, $password) {
    global $conn;
    
    $email = clean_input($email);
    
    $query = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
    $user = get_single_row($query);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Email tidak ditemukan atau akun tidak aktif!'];
    }
    
    if (password_verify($password, $user['password'])) {
        return ['success' => true, 'user' => $user];
    }
    
    return ['success' => false, 'message' => 'Password salah!'];
}

/**
 * Get user by ID
 */
function get_user_by_id($user_id) {
    $user_id = intval($user_id);
    return get_single_row("SELECT * FROM users WHERE id = $user_id");
}

/**
 * Update user profile
 */
function update_user_profile($user_id, $nama, $email, $phone, $alamat = '') {
    global $conn;
    
    $user_id = intval($user_id);
    $nama = clean_input($nama);
    $email = clean_input($email);
    $phone = clean_input($phone);
    $alamat = clean_input($alamat);
    
    // Check if email already used by another user
    $check = get_single_row("SELECT id FROM users WHERE email = '$email' AND id != $user_id");
    if ($check) {
        return ['success' => false, 'message' => 'Email sudah digunakan oleh user lain!'];
    }
    
    $query = "UPDATE users SET 
              nama = ?, email = ?, phone = ?, alamat = ?, updated_at = NOW()
              WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $phone, $alamat, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal mengupdate profil!'];
}

/**
 * Update user password
 */
function update_password($user_id, $old_password, $new_password) {
    global $conn;
    
    $user_id = intval($user_id);
    
    // Verify old password
    $user = get_single_row("SELECT password FROM users WHERE id = $user_id");
    
    if (!$user) {
        return ['success' => false, 'message' => 'User tidak ditemukan!'];
    }
    
    if (!password_verify($old_password, $user['password'])) {
        return ['success' => false, 'message' => 'Password lama salah!'];
    }
    
    // Update to new password
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    $query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $new_password_hash, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal mengubah password!'];
}

// ==================== MOBIL MANAGEMENT ====================

/**
 * Get all mobil with optional filters
 */
function get_all_mobil($search = '', $transmisi = '', $bahan_bakar = '') {
    $where = "WHERE m.status != 'deleted'";
    
    if (!empty($search)) {
        $search = clean_input($search);
        $where .= " AND (m.brand LIKE '%$search%' OR m.nama_mobil LIKE '%$search%')";
    }
    
    if (!empty($transmisi)) {
        $transmisi = clean_input($transmisi);
        $where .= " AND m.transmisi = '$transmisi'";
    }
    
    if (!empty($bahan_bakar)) {
        $bahan_bakar = clean_input($bahan_bakar);
        $where .= " AND m.jenis_bahan_bakar = '$bahan_bakar'";
    }
    
    $query = "SELECT m.* FROM mobil m $where ORDER BY m.created_at DESC";
    return get_multiple_rows($query);
}

/**
 * Get mobil by ID
 */
function get_mobil_by_id($mobil_id) {
    $mobil_id = intval($mobil_id);
    return get_single_row("SELECT * FROM mobil WHERE id = $mobil_id");
}

/**
 * Get available cars for rental
 */
function get_available_cars($tanggal_mulai, $tanggal_selesai) {
    $tanggal_mulai = clean_input($tanggal_mulai);
    $tanggal_selesai = clean_input($tanggal_selesai);
    
    $query = "SELECT m.* FROM mobil m
              WHERE m.status = 'tersedia'
              AND m.id NOT IN (
                  SELECT p.mobil_id FROM pesanan p
                  WHERE p.status IN ('confirmed', 'ongoing')
                  AND (
                      (p.tanggal_mulai <= '$tanggal_selesai' AND p.tanggal_selesai >= '$tanggal_mulai')
                  )
              )
              ORDER BY m.harga_per_hari ASC";
    
    return get_multiple_rows($query);
}

/**
 * Update mobil status
 */
function update_mobil_status($mobil_id, $status) {
    global $conn;
    
    $mobil_id = intval($mobil_id);
    $status = clean_input($status);
    
    $query = "UPDATE mobil SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $status, $mobil_id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

/**
 * Get mobil fasilitas
 */
function get_mobil_fasilitas($mobil_id) {
    $mobil_id = intval($mobil_id);
    
    $query = "SELECT f.* FROM fasilitas_master f
              JOIN mobil_fasilitas mf ON f.id = mf.fasilitas_id
              WHERE mf.mobil_id = $mobil_id
              ORDER BY f.nama_fasilitas ASC";
    
    return get_multiple_rows($query);
}

// ==================== UTILITY FUNCTIONS ====================

/**
 * Calculate duration in days
 */
function calculate_duration($tanggal_mulai, $tanggal_selesai) {
    $start = new DateTime($tanggal_mulai);
    $end = new DateTime($tanggal_selesai);
    $interval = $start->diff($end);
    return $interval->days;
}

/**
 * Calculate rental price
 */
function calculate_rental_price($mobil_id, $tanggal_mulai, $tanggal_selesai, $with_driver = false, $delivery = false) {
    $mobil = get_mobil_by_id($mobil_id);
    
    if (!$mobil) {
        return ['success' => false, 'message' => 'Mobil tidak ditemukan!'];
    }
    
    $total_hari = calculate_duration($tanggal_mulai, $tanggal_selesai);
    $harga_sewa = $mobil['harga_per_hari'] * $total_hari;
    
    $biaya_sopir = 0;
    if ($with_driver) {
        $biaya_sopir = 150000 * $total_hari;
    }
    
    $biaya_antar = 0;
    if ($delivery) {
        $biaya_antar = 50000;
    }
    
    $deposit = 500000;
    
    $total = $harga_sewa + $biaya_sopir + $biaya_antar + $deposit;
    
    return [
        'success' => true,
        'harga_sewa' => $harga_sewa,
        'biaya_sopir' => $biaya_sopir,
        'biaya_antar' => $biaya_antar,
        'deposit' => $deposit,
        'total_harga' => $total,
        'total_hari' => $total_hari
    ];
}

/**
 * Generate unique booking ID
 */
function generate_booking_id() {
    return 'SV' . date('YmdHis') . rand(100, 999);
}

// ==================== PESANAN MANAGEMENT ====================

/**
 * Create new pesanan
 */
function create_pesanan($data) {
    global $conn;
    
    // Generate booking ID
    $booking_id = generate_booking_id();
    
    // Prepare data
    $user_id = intval($data['user_id']);
    $mobil_id = intval($data['mobil_id']);
    $supir_id = isset($data['supir_id']) && $data['supir_id'] ? intval($data['supir_id']) : null;
    $tanggal_mulai = clean_input($data['tanggal_mulai']);
    $tanggal_selesai = clean_input($data['tanggal_selesai']);
    $total_hari = intval($data['total_hari']);
    $lokasi_pengambilan = clean_input($data['lokasi_pengambilan']);
    $layanan = clean_input($data['layanan']);
    $tipe_sewa = clean_input($data['tipe_sewa']);
    $harga_sewa = floatval($data['harga_sewa']);
    $biaya_sopir = floatval($data['biaya_sopir'] ?? 0);
    $biaya_antar = floatval($data['biaya_antar'] ?? 0);
    $biaya_overtime = floatval($data['biaya_overtime'] ?? 0);
    $diskon = floatval($data['diskon'] ?? 0);
    $deposit = floatval($data['deposit'] ?? 0);
    $total_harga = floatval($data['total_harga']);
    $request_khusus = clean_input($data['request_khusus'] ?? '');
    
    $query = "INSERT INTO pesanan (
              booking_id, user_id, mobil_id, supir_id, 
              tanggal_mulai, tanggal_selesai, total_hari,
              lokasi_pengambilan, layanan, tipe_sewa,
              harga_sewa, biaya_sopir, biaya_antar, biaya_overtime,
              diskon, deposit, total_harga, request_khusus,
              status, created_at
              ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "siiisissssddddddds",
        $booking_id, $user_id, $mobil_id, $supir_id,
        $tanggal_mulai, $tanggal_selesai, $total_hari,
        $lokasi_pengambilan, $layanan, $tipe_sewa,
        $harga_sewa, $biaya_sopir, $biaya_antar, $biaya_overtime,
        $diskon, $deposit, $total_harga, $request_khusus
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $pesanan_id = mysqli_insert_id($conn);
        
        // Update mobil status to disewa
        update_mobil_status($mobil_id, 'disewa');
        
        mysqli_stmt_close($stmt);
        return ['success' => true, 'pesanan_id' => $pesanan_id, 'booking_id' => $booking_id];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal membuat pesanan'];
}

/**
 * Get user's pesanan with optional status filter
 */
function get_user_pesanan($user_id, $status = null) {
    $user_id = intval($user_id);
    
    $where = "WHERE p.user_id = $user_id";
    if ($status) {
        $status = clean_input($status);
        if ($status == 'active') {
            $where .= " AND p.status IN ('pending', 'confirmed', 'ongoing')";
        } elseif ($status == 'history') {
            $where .= " AND p.status IN ('completed', 'cancelled')";
        } else {
            $where .= " AND p.status = '$status'";
        }
    }
    
    $query = "SELECT p.*, 
              m.brand, m.nama_mobil, m.plat_nomor, m.foto as mobil_foto,
              k.nama as supir_nama,
              t.status_bayar
              FROM pesanan p
              JOIN mobil m ON p.mobil_id = m.id
              LEFT JOIN karyawan k ON p.supir_id = k.id
              LEFT JOIN transaksi t ON p.id = t.pesanan_id
              $where
              ORDER BY p.created_at DESC";
    
    return get_multiple_rows($query);
}

/**
 * Get pesanan by ID with full details
 */
function get_pesanan_by_id($pesanan_id) {
    $pesanan_id = intval($pesanan_id);
    $query = "SELECT p.*, 
              u.nama as user_nama, u.email as user_email, u.phone as user_phone, u.alamat as user_alamat,
              m.brand, m.nama_mobil, m.plat_nomor, m.foto as mobil_foto,
              k.nama as supir_nama,
              t.id as transaksi_id, t.metode_pembayaran, t.bank_tujuan, 
              t.jumlah_dibayar, t.tipe_pembayaran, t.status_bayar, 
              t.catatan_admin, t.verified_at,
              k2.nama as verified_by_nama
              FROM pesanan p
              LEFT JOIN users u ON p.user_id = u.id
              LEFT JOIN mobil m ON p.mobil_id = m.id
              LEFT JOIN karyawan k ON p.supir_id = k.id
              LEFT JOIN transaksi t ON p.id = t.pesanan_id
              LEFT JOIN karyawan k2 ON t.verified_by = k2.id
              WHERE p.id = $pesanan_id
              LIMIT 1";
    
    return get_single_row($query);
}

/**
 * Update pesanan status
 */
function update_pesanan_status($pesanan_id, $new_status) {
    global $conn;
    
    $pesanan_id = intval($pesanan_id);
    $new_status = clean_input($new_status);
    
    // Get pesanan info
    $pesanan = get_single_row("SELECT mobil_id, status FROM pesanan WHERE id = $pesanan_id");
    
    if (!$pesanan) {
        return false;
    }
    
    // Update pesanan status
    $query = "UPDATE pesanan SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $pesanan_id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    if ($result) {
        // Update mobil status based on pesanan status
        $mobil_id = $pesanan['mobil_id'];
        
        if (in_array($new_status, ['completed', 'cancelled'])) {
            // Check if there are other active orders for this mobil
            $check = get_single_row("
                SELECT COUNT(*) as total 
                FROM pesanan 
                WHERE mobil_id = $mobil_id 
                AND status IN ('confirmed', 'ongoing') 
                AND id != $pesanan_id
            ");
            
            // If no other active orders, set mobil to tersedia
            if ($check['total'] == 0) {
                update_mobil_status($mobil_id, 'tersedia');
            }
        } elseif ($new_status == 'confirmed' || $new_status == 'ongoing') {
            update_mobil_status($mobil_id, 'disewa');
        }
        
        return true;
    }
    
    return false;
}

// ==================== TRANSAKSI MANAGEMENT ====================

/**
 * Create transaksi
 */
function create_transaksi($data) {
    global $conn;
    
    $pesanan_id = intval($data['pesanan_id']);
    $metode_pembayaran = clean_input($data['metode_pembayaran']);
    $bank_tujuan = clean_input($data['bank_tujuan'] ?? '');
    $jumlah_dibayar = floatval($data['jumlah_dibayar']);
    $tipe_pembayaran = clean_input($data['tipe_pembayaran']);
    
    $query = "INSERT INTO transaksi (
              pesanan_id, metode_pembayaran, bank_tujuan, 
              jumlah_dibayar, tipe_pembayaran, status_bayar, created_at
              ) VALUES (?, ?, ?, ?, ?, 'pending', NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issds",
        $pesanan_id, $metode_pembayaran, $bank_tujuan,
        $jumlah_dibayar, $tipe_pembayaran
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $transaksi_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return ['success' => true, 'transaksi_id' => $transaksi_id];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal membuat transaksi'];
}

/**
 * Get transaksi by pesanan ID
 */
function get_transaksi_by_pesanan($pesanan_id) {
    $pesanan_id = intval($pesanan_id);
    return get_single_row("SELECT * FROM transaksi WHERE pesanan_id = $pesanan_id");
}

// ==================== REVIEW MANAGEMENT ====================

/**
 * Create review
 */
function create_review($pesanan_id, $user_id, $mobil_id, $rating, $komentar) {
    global $conn;
    
    $pesanan_id = intval($pesanan_id);
    $user_id = intval($user_id);
    $mobil_id = intval($mobil_id);
    $rating = intval($rating);
    $komentar = clean_input($komentar);
    
    // Check if already reviewed
    $check = get_single_row("SELECT id FROM review WHERE pesanan_id = $pesanan_id");
    if ($check) {
        return ['success' => false, 'message' => 'Anda sudah memberikan review untuk pesanan ini!'];
    }
    
    $query = "INSERT INTO review (
              pesanan_id, user_id, mobil_id, rating, komentar, created_at
              ) VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iiiis", $pesanan_id, $user_id, $mobil_id, $rating, $komentar);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal memberikan review'];
}

/**
 * Get mobil reviews
 */
function get_mobil_reviews($mobil_id) {
    $mobil_id = intval($mobil_id);
    
    $query = "SELECT r.*, u.nama as user_nama
              FROM review r
              JOIN users u ON r.user_id = u.id
              WHERE r.mobil_id = $mobil_id
              ORDER BY r.created_at DESC";
    
    return get_multiple_rows($query);
}

/**
 * Check if user has reviewed
 */
function has_reviewed($pesanan_id) {
    $pesanan_id = intval($pesanan_id);
    $check = get_single_row("SELECT id FROM review WHERE pesanan_id = $pesanan_id");
    return $check ? true : false;
}

/**
 * Get average rating for mobil
 */
function get_mobil_rating($mobil_id) {
    $mobil_id = intval($mobil_id);
    $result = get_single_row("SELECT AVG(rating) as avg_rating, COUNT(*) as total_review 
                              FROM review WHERE mobil_id = $mobil_id");
    return $result;
}

// ==================== UPLOAD MANAGEMENT ====================

/**
 * Upload file (KTP, SIM, Bukti Bayar)
 */
function upload_file($file, $pesanan_id, $jenis_file) {
    global $conn;
    
    // Allowed file types
    $allowed_types = [
        'image/jpeg',
        'image/jpg', 
        'image/png',
        'application/pdf'
    ];
    
    // Max file size: 5MB
    $max_size = 5 * 1024 * 1024;
    
    // Validate file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error uploading file!'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File terlalu besar! Max 5MB.'];
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan! Hanya JPG, PNG, dan PDF.'];
    }
    
    // Create upload directory if not exists
    $upload_dir = __DIR__ . '/uploads/' . $jenis_file . '/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $jenis_file . '_' . $pesanan_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Save to database
        $pesanan_id = intval($pesanan_id);
        $jenis_file = clean_input($jenis_file);
        $ukuran_file = intval($file['size']);
        
        $query = "INSERT INTO uploads (
                  pesanan_id, jenis_file, filename, filepath, ukuran_file, created_at
                  ) VALUES (?, ?, ?, ?, ?, NOW())";
        
        $stmt = mysqli_prepare($conn, $query);
        $relative_path = 'uploads/' . $jenis_file . '/' . $filename;
        mysqli_stmt_bind_param($stmt, "isssi", $pesanan_id, $jenis_file, $filename, $relative_path, $ukuran_file);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ['success' => true, 'filename' => $filename, 'filepath' => $relative_path];
        }
        
        mysqli_stmt_close($stmt);
        // Delete uploaded file if database insert fails
        @unlink($filepath);
        return ['success' => false, 'message' => 'Gagal menyimpan info file ke database!'];
    }
    
    return ['success' => false, 'message' => 'Gagal mengupload file!'];
}

/**
 * Get uploaded files for pesanan
 */
function get_uploaded_files($pesanan_id) {
    $pesanan_id = intval($pesanan_id);
    return get_multiple_rows("SELECT * FROM uploads WHERE pesanan_id = $pesanan_id ORDER BY created_at ASC");
}

/**
 * Delete uploaded file
 */
function delete_uploaded_file($upload_id) {
    global $conn;
    
    $upload_id = intval($upload_id);
    
    // Get file info
    $file = get_single_row("SELECT * FROM uploads WHERE id = $upload_id");
    
    if (!$file) {
        return ['success' => false, 'message' => 'File tidak ditemukan!'];
    }
    
    // Delete from database
    if (execute_query("DELETE FROM uploads WHERE id = $upload_id")) {
        // Delete physical file
        $filepath = __DIR__ . '/' . $file['filepath'];
        if (file_exists($filepath)) {
            @unlink($filepath);
        }
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Gagal menghapus file!'];
}

/**
 * Check if file type has been uploaded
 */
function has_uploaded_file($pesanan_id, $jenis_file) {
    $pesanan_id = intval($pesanan_id);
    $jenis_file = clean_input($jenis_file);
    
    $check = get_single_row("SELECT id FROM uploads WHERE pesanan_id = $pesanan_id AND jenis_file = '$jenis_file'");
    return $check ? true : false;
}

/**
 * Get file URL
 */
function get_file_url($jenis_file, $filename) {
    return 'uploads/' . $jenis_file . '/' . $filename;
}

/**
 * Format file size
 */
function format_file_size($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

// ==================== PEMINJAMAN MANAGEMENT ====================

/**
 * Create peminjaman record
 */
function create_peminjaman($pesanan_id, $tanggal_ambil, $km_awal) {
    global $conn;
    
    $pesanan_id = intval($pesanan_id);
    $tanggal_ambil = clean_input($tanggal_ambil);
    $km_awal = intval($km_awal);
    
    $query = "INSERT INTO peminjaman (pesanan_id, tanggal_ambil, km_awal, created_at) 
              VALUES (?, ?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "isi", $pesanan_id, $tanggal_ambil, $km_awal);
    
    if (mysqli_stmt_execute($stmt)) {
        $peminjaman_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        
        // Update pesanan status to ongoing
        update_pesanan_status($pesanan_id, 'ongoing');
        
        return ['success' => true, 'peminjaman_id' => $peminjaman_id];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal membuat record peminjaman'];
}

/**
 * Update peminjaman - car return
 */
function update_peminjaman_return($peminjaman_id, $tanggal_kembali, $km_akhir, $denda = 0) {
    global $conn;
    
    $peminjaman_id = intval($peminjaman_id);
    $tanggal_kembali = clean_input($tanggal_kembali);
    $km_akhir = intval($km_akhir);
    $denda = floatval($denda);
    
    $query = "UPDATE peminjaman 
              SET tanggal_kembali = ?, km_akhir = ?, denda = ?, updated_at = NOW()
              WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sidi", $tanggal_kembali, $km_akhir, $denda, $peminjaman_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        
        // Get pesanan_id from peminjaman
        $peminjaman = get_single_row("SELECT pesanan_id FROM peminjaman WHERE id = $peminjaman_id");
        if ($peminjaman) {
            // Update pesanan status to completed
            update_pesanan_status($peminjaman['pesanan_id'], 'completed');
        }
        
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal mengupdate peminjaman'];
}

/**
 * Get peminjaman by pesanan ID
 */
function get_peminjaman_by_pesanan($pesanan_id) {
    $pesanan_id = intval($pesanan_id);
    return get_single_row("SELECT * FROM peminjaman WHERE pesanan_id = $pesanan_id");
}

// ==================== FASILITAS MANAGEMENT ====================

/**
 * Get all fasilitas
 */
function get_all_fasilitas() {
    return get_multiple_rows("SELECT * FROM fasilitas_master ORDER BY nama_fasilitas ASC");
}

/**
 * Get fasilitas by ID
 */
function get_fasilitas_by_id($fasilitas_id) {
    $fasilitas_id = intval($fasilitas_id);
    return get_single_row("SELECT * FROM fasilitas_master WHERE id = $fasilitas_id");
}

/**
 * Create fasilitas
 */
function create_fasilitas($nama_fasilitas, $keterangan = '') {
    global $conn;
    
    $nama_fasilitas = clean_input($nama_fasilitas);
    $keterangan = clean_input($keterangan);
    
    $query = "INSERT INTO fasilitas_master (nama_fasilitas, keterangan, created_at) 
              VALUES (?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $nama_fasilitas, $keterangan);
    
    if (mysqli_stmt_execute($stmt)) {
        $fasilitas_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return ['success' => true, 'fasilitas_id' => $fasilitas_id];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal menambahkan fasilitas'];
}

/**
 * Update fasilitas
 */
function update_fasilitas($fasilitas_id, $nama_fasilitas, $keterangan = '') {
    global $conn;
    
    $fasilitas_id = intval($fasilitas_id);
    $nama_fasilitas = clean_input($nama_fasilitas);
    $keterangan = clean_input($keterangan);
    
    $query = "UPDATE fasilitas_master 
              SET nama_fasilitas = ?, keterangan = ?, updated_at = NOW()
              WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $nama_fasilitas, $keterangan, $fasilitas_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal mengupdate fasilitas'];
}

/**
 * Delete fasilitas
 */
function delete_fasilitas($fasilitas_id) {
    global $conn;
    
    $fasilitas_id = intval($fasilitas_id);
    
    // Check if fasilitas is used by any mobil
    $check = get_single_row("SELECT COUNT(*) as total FROM mobil_fasilitas WHERE fasilitas_id = $fasilitas_id");
    
    if ($check['total'] > 0) {
        return ['success' => false, 'message' => 'Fasilitas tidak dapat dihapus karena masih digunakan oleh ' . $check['total'] . ' mobil!'];
    }
    
    if (execute_query("DELETE FROM fasilitas_master WHERE id = $fasilitas_id")) {
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Gagal menghapus fasilitas'];
}

/**
 * Count mobil using fasilitas
 */
function count_mobil_with_fasilitas($fasilitas_id) {
    $fasilitas_id = intval($fasilitas_id);
    $result = get_single_row("SELECT COUNT(*) as total FROM mobil_fasilitas WHERE fasilitas_id = $fasilitas_id");
    return $result ? $result['total'] : 0;
}

/**
 * Add fasilitas to mobil
 */
function add_mobil_fasilitas($mobil_id, $fasilitas_id) {
    global $conn;
    
    $mobil_id = intval($mobil_id);
    $fasilitas_id = intval($fasilitas_id);
    
    // Check if already exists
    $check = get_single_row("SELECT id FROM mobil_fasilitas WHERE mobil_id = $mobil_id AND fasilitas_id = $fasilitas_id");
    
    if ($check) {
        return ['success' => false, 'message' => 'Fasilitas sudah ditambahkan'];
    }
    
    $query = "INSERT INTO mobil_fasilitas (mobil_id, fasilitas_id, created_at) VALUES (?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $mobil_id, $fasilitas_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true];
    }
    
    mysqli_stmt_close($stmt);
    return ['success' => false, 'message' => 'Gagal menambahkan fasilitas'];
}

/**
 * Remove fasilitas from mobil
 */
function remove_mobil_fasilitas($mobil_id, $fasilitas_id) {
    global $conn;
    
    $mobil_id = intval($mobil_id);
    $fasilitas_id = intval($fasilitas_id);
    
    if (execute_query("DELETE FROM mobil_fasilitas WHERE mobil_id = $mobil_id AND fasilitas_id = $fasilitas_id")) {
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Gagal menghapus fasilitas'];
}

// ==================== KARYAWAN MANAGEMENT ====================

/**
 * Get all karyawan
 */
function get_all_karyawan($role = null, $status = null) {
    $where = "WHERE 1=1";
    
    if ($role) {
        $role = clean_input($role);
        $where .= " AND role = '$role'";
    }
    
    if ($status) {
        $status = clean_input($status);
        $where .= " AND status = '$status'";
    }
    
    $query = "SELECT * FROM karyawan $where ORDER BY nama ASC";
    return get_multiple_rows($query);
}

/**
 * Get karyawan by ID
 */
function get_karyawan_by_id($karyawan_id) {
    $karyawan_id = intval($karyawan_id);
    return get_single_row("SELECT * FROM karyawan WHERE id = $karyawan_id");
}

/**
 * Get available drivers
 */
function get_available_drivers() {
    return get_multiple_rows("SELECT * FROM karyawan WHERE role = 'supir' AND status = 'active' ORDER BY nama ASC");
}

// ==================== STATISTICS & REPORTS ====================

/**
 * Get user statistics
 */
function get_user_statistics($user_id) {
    $user_id = intval($user_id);
    
    $stats = [];
    
    // Total pesanan
    $total = get_single_row("SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id");
    $stats['total_pesanan'] = $total['total'];
    
    // Active pesanan
    $active = get_single_row("SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id AND status IN ('pending', 'confirmed', 'ongoing')");
    $stats['pesanan_aktif'] = $active['total'];
    
    // Completed pesanan
    $completed = get_single_row("SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id AND status = 'completed'");
    $stats['pesanan_selesai'] = $completed['total'];
    
    // Total spending
    $spending = get_single_row("SELECT SUM(total_harga) as total FROM pesanan WHERE user_id = $user_id AND status = 'completed'");
    $stats['total_spending'] = $spending['total'] ?? 0;
    
    return $stats;
}

/**
 * Get admin statistics
 */
function get_admin_statistics() {
    $stats = [];
    
    // Total mobil
    $mobil = get_single_row("SELECT COUNT(*) as total FROM mobil WHERE status != 'deleted'");
    $stats['total_mobil'] = $mobil['total'];
    
    // Available mobil
    $available = get_single_row("SELECT COUNT(*) as total FROM mobil WHERE status = 'tersedia'");
    $stats['mobil_tersedia'] = $available['total'];
    
    // Total pesanan
    $pesanan = get_single_row("SELECT COUNT(*) as total FROM pesanan");
    $stats['total_pesanan'] = $pesanan['total'];
    
    // Pending payment
    $pending = get_single_row("SELECT COUNT(*) as total FROM transaksi WHERE status_bayar = 'pending'");
    $stats['pending_payment'] = $pending['total'];
    
    // Total revenue
    $revenue = get_single_row("SELECT SUM(p.total_harga) as total FROM pesanan p JOIN transaksi t ON p.id = t.pesanan_id WHERE t.status_bayar = 'verified'");
    $stats['total_revenue'] = $revenue['total'] ?? 0;
    
    // Total users
    $users = get_single_row("SELECT COUNT(*) as total FROM users WHERE status = 'active'");
    $stats['total_users'] = $users['total'];
    
    return $stats;
}
?>