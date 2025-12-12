<?php
/**
 * SOVEREIGN CAR RENTAL - Download Invoice
 * Halaman untuk user download invoice mereka
 */

session_start();
require_once 'koneksi.php';
require_once 'functions.php';
require_once 'invoice_generator.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get pesanan ID
if (!isset($_GET['id'])) {
    header("Location: booking-history.php");
    exit();
}

$pesanan_id = intval($_GET['id']);

// Verify pesanan belongs to user
$pesanan = get_single_row("
    SELECT p.*, t.status_bayar 
    FROM pesanan p
    LEFT JOIN transaksi t ON p.id = t.pesanan_id
    WHERE p.id = $pesanan_id AND p.user_id = $user_id
");

if (!$pesanan) {
    header("Location: booking-history.php");
    exit();
}

// Check if payment is verified
if (!$pesanan['status_bayar'] || $pesanan['status_bayar'] != 'verified') {
    $error_message = "Invoice hanya tersedia setelah pembayaran diverifikasi.";
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice Not Available - Sovereign</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="alert alert-warning">
                <h4>Invoice Belum Tersedia</h4>
                <p><?php echo $error_message; ?></p>
                <a href="booking-history.php" class="btn btn-primary">Kembali ke Riwayat Booking</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Generate invoice if not exists
$invoice_path = get_invoice_path($pesanan_id);
if (!$invoice_path || !file_exists($invoice_path)) {
    $invoice_filename = generate_invoice($pesanan_id);
    if ($invoice_filename) {
        $invoice_path = 'invoices/' . $invoice_filename;
    }
}

// Check if download is requested
if (isset($_GET['download']) && $_GET['download'] == '1' && $invoice_path && file_exists($invoice_path)) {
    // Force download
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="Invoice_' . $pesanan['booking_id'] . '.html"');
    header('Content-Length: ' . filesize($invoice_path));
    readfile($invoice_path);
    exit();
}

// Display invoice in browser
if ($invoice_path && file_exists($invoice_path)) {
    // Add download button to invoice
    $invoice_content = file_get_contents($invoice_path);
    
    // Inject download button before closing body tag
    $download_button = '
    <div style="text-align: center; margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 10px;">
        <a href="download-invoice.php?id=' . $pesanan_id . '&download=1" 
           class="btn" 
           style="display: inline-block; padding: 12px 30px; background: #360303; color: white; text-decoration: none; border-radius: 5px; font-weight: 600;">
            <i class="bi bi-download"></i> Download Invoice (HTML)
        </a>
        <a href="booking-history.php" 
           class="btn" 
           style="display: inline-block; padding: 12px 30px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-weight: 600; margin-left: 10px;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" 
                class="btn" 
                style="display: inline-block; padding: 12px 30px; background: #0dcaf0; color: white; border: none; border-radius: 5px; font-weight: 600; margin-left: 10px; cursor: pointer;">
            <i class="bi bi-printer"></i> Print Invoice
        </button>
    </div>
    <style>
        @media print {
            .btn { display: none !important; }
        }
    </style>
    ';
    
    $invoice_content = str_replace('</body>', $download_button . '</body>', $invoice_content);
    
    // Add Bootstrap Icons
    $icons_link = '<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">';
    $invoice_content = str_replace('</head>', $icons_link . '</head>', $invoice_content);
    
    echo $invoice_content;
} else {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice Error - Sovereign</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="alert alert-danger">
                <h4>Gagal Memuat Invoice</h4>
                <p>Terjadi kesalahan saat memuat invoice. Silakan hubungi customer service.</p>
                <a href="booking-history.php" class="btn btn-primary">Kembali ke Riwayat Booking</a>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
