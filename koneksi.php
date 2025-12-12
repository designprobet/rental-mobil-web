<?php
/**
 * SOVEREIGN CAR RENTAL - Database Connection
 * Koneksi database menggunakan MySQLi dengan error handling
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'Masuk123');
define('DB_NAME', 'db_sovereign');

// Timezone Indonesia
date_default_timezone_set('Asia/Jakarta');

// Buat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    // Development mode - tampilkan error detail
    if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == '127.0.0.1') {
        die("Koneksi database gagal: " . mysqli_connect_error());
    } else {
        // Production mode - error generic
        die("Database connection failed. Please contact administrator.");
    }
}

// Set charset ke UTF-8 untuk support karakter Indonesia
mysqli_set_charset($conn, "utf8mb4");

/**
 * Function untuk sanitize input
 * Mencegah SQL Injection
 */
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Function untuk execute query dengan error handling
 */
function execute_query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        // Log error (bisa dikembangkan ke file log)
        error_log("SQL Error: " . mysqli_error($conn));
        return false;
    }
    
    return $result;
}

/**
 * Function untuk execute prepared statement
 * Lebih aman dari SQL injection
 */
function execute_prepared($query, $types, $params) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        error_log("Prepare Error: " . mysqli_error($conn));
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

/**
 * Function untuk get single row
 */
function get_single_row($query) {
    $result = execute_query($query);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

/**
 * Function untuk get multiple rows
 */
function get_multiple_rows($query) {
    $result = execute_query($query);
    $data = [];
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    
    return $data;
}

/**
 * Function untuk format rupiah
 */
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * Function untuk format tanggal Indonesia
 */
function format_tanggal($date, $format = 'd M Y') {
    $bulan = array(
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    );
    
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = $bulan[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);
    
    if ($format == 'd M Y') {
        return $day . ' ' . $month . ' ' . $year;
    } elseif ($format == 'd M Y H:i') {
        return $day . ' ' . $month . ' ' . $year . ' ' . date('H:i', $timestamp);
    }
    
    return date($format, $timestamp);
}

/**
 * Function untuk close connection (optional)
 * Dipanggil di akhir script jika diperlukan
 */
function close_connection() {
    global $conn;
    if ($conn) {
        mysqli_close($conn);
    }
}

// Optional: Auto close connection saat script selesai
// register_shutdown_function('close_connection');

?>