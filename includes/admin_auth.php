<?php
/**
 * SOVEREIGN CAR RENTAL - Admin Authentication
 * Helper untuk admin login, logout, dan session management
 */

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';


/**
 * Login admin/karyawan
 */
function admin_login($username, $password) {
    global $conn;
    
    $username = clean_input($username);
    $query = "SELECT * FROM karyawan 
              WHERE username = '$username' 
              AND status = 'active' 
              LIMIT 1";
    
    $result = execute_query($query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $karyawan = mysqli_fetch_assoc($result);
        
        // Verify password
        if (password_verify($password, $karyawan['password'])) {
            // Set session
            $_SESSION['admin_id'] = $karyawan['id'];
            $_SESSION['admin_nama'] = $karyawan['nama'];
            $_SESSION['admin_username'] = $karyawan['username'];
            $_SESSION['admin_role'] = $karyawan['role'];
            $_SESSION['admin_logged_in'] = true;
            
            return ['success' => true, 'admin' => $karyawan];
        }
    }
    
    return ['success' => false, 'message' => 'Username atau password salah!'];
}

/**
 * Logout admin
 */
function admin_logout() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

/**
 * Check apakah admin sudah login
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin login - redirect jika belum login
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Check admin role
 */
function is_admin_role($role) {
    return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === $role;
}

/**
 * Get current admin data
 */
function get_current_admin() {
    if (!is_admin_logged_in()) {
        return null;
    }
    
    $admin_id = $_SESSION['admin_id'];
    $query = "SELECT * FROM karyawan WHERE id = $admin_id LIMIT 1";
    return get_single_row($query);
}

/**
 * Update admin last activity
 */
function update_admin_activity() {
    if (is_admin_logged_in()) {
        $_SESSION['last_activity'] = time();
    }
}

/**
 * Check session timeout (30 menit)
 */
function check_session_timeout() {
    if (isset($_SESSION['last_activity'])) {
        $timeout = 1800; // 30 minutes
        if ((time() - $_SESSION['last_activity']) > $timeout) {
            admin_logout();
        }
    }
    update_admin_activity();
}

?>