<?php
/**
 * File Upload Handler
 * Sovereign Car Rental System
 */

require_once __DIR__ . '/../config/database.php';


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
        $jenis_file_clean = mysqli_real_escape_string($conn, $jenis_file);
        $filename_clean = mysqli_real_escape_string($conn, $filename);
        $ukuran_file = intval($file['size']);
        $relative_path = 'uploads/' . $jenis_file . '/' . $filename;
        $relative_path_clean = mysqli_real_escape_string($conn, $relative_path);
        
        $query = "INSERT INTO uploads (
                  pesanan_id, jenis_file, filename, filepath, ukuran_file, created_at
                  ) VALUES (?, ?, ?, ?, ?, NOW())";
        
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt === false) {
            // If prepare fails, delete uploaded file and return error
            @unlink($filepath);
            return ['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)];
        }
        
        mysqli_stmt_bind_param($stmt, "isssi", 
            $pesanan_id, 
            $jenis_file_clean, 
            $filename_clean, 
            $relative_path_clean, 
            $ukuran_file
        );
        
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
 * Get specific uploaded file by jenis
 */
function get_uploaded_file_by_jenis($pesanan_id, $jenis_file) {
    $pesanan_id = intval($pesanan_id);
    $jenis_file = clean_input($jenis_file);
    return get_single_row("SELECT * FROM uploads WHERE pesanan_id = $pesanan_id AND jenis_file = '$jenis_file' LIMIT 1");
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
?>