<?php
/**
 * SOVEREIGN CAR RENTAL - Download Invoice
 * VERSION: 2.0
 */

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/invoice_generator.php';


// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get pesanan ID
if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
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
    header("Location: riwayat.php");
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
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <!-- ✅ SOVEREIGN UNIFIED THEME -->
        <link href="css/sovereign-theme.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="sovereign-alert sovereign-alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <h4>Invoice Belum Tersedia</h4>
                    <p><?php echo $error_message; ?></p>
                    <a href="riwayat.php" class="btn btn-sovereign mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Booking
                    </a>
                </div>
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
    
    // Inject sovereign-theme.css if not already present
    if (strpos($invoice_content, 'sovereign-theme.css') === false) {
        $theme_link = '<link href="css/sovereign-theme.css" rel="stylesheet">';
        $invoice_content = str_replace('</head>', $theme_link . '</head>', $invoice_content);
    }
    
    // ✅ Inject download buttons with sovereign theme classes
    $download_button = '
    <div class="sovereign-card text-center sovereign-mt-4 sovereign-mb-4" style="background: var(--sovereign-secondary); print-visibility: hidden;">
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="download-invoice.php?id=' . $pesanan_id . '&download=1" 
               class="btn btn-sovereign">
                <i class="bi bi-download"></i> Download Invoice (HTML)
            </a>
            <a href="riwayat.php" 
               class="btn btn-sovereign-outline">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
            </a>
            <button onclick="window.print()" 
                    class="btn btn-sovereign-light">
                <i class="bi bi-printer"></i> Print Invoice
            </button>
        </div>
        <p class="text-muted mt-3 mb-0">
            <small>
                <i class="bi bi-info-circle me-1"></i>
                Simpan invoice ini sebagai bukti transaksi Anda
            </small>
        </p>
    </div>
    <style>
        @media print {
            .btn, .sovereign-card { display: none !important; }
            [style*="print-visibility: hidden"] { display: none !important; }
        }
    </style>
    ';
    
    $invoice_content = str_replace('</body>', $download_button . '</body>', $invoice_content);
    
    // Add Bootstrap Icons if not present
    if (strpos($invoice_content, 'bootstrap-icons') === false) {
        $icons_link = '<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">';
        $invoice_content = str_replace('</head>', $icons_link . '</head>', $invoice_content);
    }
    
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
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <!-- ✅ SOVEREIGN UNIFIED THEME -->
        <link href="css/sovereign-theme.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="sovereign-alert sovereign-alert-danger">
                <i class="bi bi-x-circle-fill"></i>
                <div>
                    <h4>Gagal Memuat Invoice</h4>
                    <p>Terjadi kesalahan saat memuat invoice. Silakan hubungi customer service.</p>
                    <a href="riwayat.php" class="btn btn-sovereign mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Booking
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
