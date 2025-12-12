<?php
/**
 * SOVEREIGN CAR RENTAL - Enhanced Chauffeur Selection
 * Enhancement untuk modul jasa sopir dengan pilihan supir berdasarkan pengalaman
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';


/**
 * Get available drivers for a specific date range
 */
if (!function_exists('get_available_drivers')) {
    function get_available_drivers($tanggal_mulai, $tanggal_selesai) {
        global $conn;
        
        $tanggal_mulai = clean_input($tanggal_mulai);
        $tanggal_selesai = clean_input($tanggal_selesai);
        
        $query = "SELECT k.*, 
                  COUNT(DISTINCT p.id) as total_trips,
                  AVG(r.rating) as avg_rating
                  FROM karyawan k
                  LEFT JOIN pesanan p ON k.id = p.supir_id AND p.status = 'completed'
                  LEFT JOIN review r ON p.id = r.pesanan_id
                  WHERE k.role = 'supir' 
                  AND k.status = 'active'
                  AND k.id NOT IN (
                      SELECT supir_id FROM pesanan 
                      WHERE supir_id IS NOT NULL
                      AND status IN ('confirmed', 'ongoing')
                      AND (
                          (tanggal_mulai BETWEEN ? AND ?)
                          OR (tanggal_selesai BETWEEN ? AND ?)
                          OR (tanggal_mulai <= ? AND tanggal_selesai >= ?)
                      )
                  )
                  GROUP BY k.id
                  ORDER BY k.pengalaman_tahun DESC, avg_rating DESC";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssss", 
            $tanggal_mulai, $tanggal_selesai,
            $tanggal_mulai, $tanggal_selesai,
            $tanggal_mulai, $tanggal_selesai
        );
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $drivers = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $drivers[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        return $drivers;
    }
}

/**
 * Check driver availability
 */
if (!function_exists('check_driver_availability')) {
    function check_driver_availability($driver_id, $tanggal_mulai, $tanggal_selesai) {
        global $conn;
        
        $driver_id = intval($driver_id);
        $tanggal_mulai = clean_input($tanggal_mulai);
        $tanggal_selesai = clean_input($tanggal_selesai);
        
        $query = "SELECT COUNT(*) as conflict_count 
                  FROM pesanan 
                  WHERE supir_id = ?
                  AND status IN ('confirmed', 'ongoing')
                  AND (
                      (tanggal_mulai BETWEEN ? AND ?)
                      OR (tanggal_selesai BETWEEN ? AND ?)
                      OR (tanggal_mulai <= ? AND tanggal_selesai >= ?)
                  )";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isssss", 
            $driver_id,
            $tanggal_mulai, $tanggal_selesai,
            $tanggal_mulai, $tanggal_selesai,
            $tanggal_mulai, $tanggal_selesai
        );
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        mysqli_stmt_close($stmt);
        
        return $row['conflict_count'] == 0;
    }
}

/**
 * Get driver details with statistics
 */
if (!function_exists('get_driver_details')) {
    function get_driver_details($driver_id) {
        global $conn;
        
        $driver_id = intval($driver_id);
        
        $query = "SELECT k.*, 
                  COUNT(DISTINCT p.id) as total_trips,
                  AVG(r.rating) as avg_rating,
                  COUNT(DISTINCT r.id) as total_reviews
                  FROM karyawan k
                  LEFT JOIN pesanan p ON k.id = p.supir_id AND p.status = 'completed'
                  LEFT JOIN review r ON p.id = r.pesanan_id
                  WHERE k.id = ?
                  GROUP BY k.id";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $driver_id);
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $driver = mysqli_fetch_assoc($result);
        
        mysqli_stmt_close($stmt);
        return $driver;
    }
}

/**
 * Helper function to get experience badge
 */
if (!function_exists('get_experience_badge')) {
    function get_experience_badge($years) {
        if ($years >= 10) {
            return ['label' => 'Expert', 'class' => 'badge-expert', 'icon' => '⭐'];
        } elseif ($years >= 5) {
            return ['label' => 'Senior', 'class' => 'badge-senior', 'icon' => '🏆'];
        } elseif ($years >= 2) {
            return ['label' => 'Experienced', 'class' => 'badge-exp', 'icon' => '✓'];
        } else {
            return ['label' => 'Junior', 'class' => 'badge-junior', 'icon' => '▸'];
        }
    }
}

/**
 * AJAX Endpoint - Get Available Drivers
 */
if (isset($_GET['action']) && $_GET['action'] == 'get_available_drivers') {
    header('Content-Type: application/json');
    
    $tanggal_mulai = $_GET['tanggal_mulai'] ?? '';
    $tanggal_selesai = $_GET['tanggal_selesai'] ?? '';
    
    if (empty($tanggal_mulai) || empty($tanggal_selesai)) {
        echo json_encode(['success' => false, 'message' => 'Tanggal tidak valid']);
        exit;
    }
    
    $drivers = get_available_drivers($tanggal_mulai, $tanggal_selesai);
    
    $formatted_drivers = [];
    foreach ($drivers as $driver) {
        $formatted_drivers[] = [
            'id' => $driver['id'],
            'nama' => $driver['nama'],
            'foto' => $driver['foto'],
            'pengalaman_tahun' => $driver['pengalaman_tahun'],
            'total_trips' => $driver['total_trips'] ?? 0,
            'avg_rating' => round($driver['avg_rating'] ?? 0, 1),
            'experience_badge' => get_experience_badge($driver['pengalaman_tahun']),
        ];
    }
    
    echo json_encode([
        'success' => true,
        'drivers' => $formatted_drivers
    ]);
    exit;
}

/**
 * AJAX Endpoint - Check Driver Availability
 */
if (isset($_GET['action']) && $_GET['action'] == 'check_driver') {
    header('Content-Type: application/json');
    
    $driver_id = $_GET['driver_id'] ?? 0;
    $tanggal_mulai = $_GET['tanggal_mulai'] ?? '';
    $tanggal_selesai = $_GET['tanggal_selesai'] ?? '';
    
    $is_available = check_driver_availability($driver_id, $tanggal_mulai, $tanggal_selesai);
    
    echo json_encode([
        'success' => true,
        'available' => $is_available
    ]);
    exit;
}
?>