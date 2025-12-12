<?php
/**
 * SOVEREIGN CAR RENTAL - PDF Invoice Generator
 * Generate invoice otomatis setelah pembayaran verified
 * Menggunakan FPDF (tanpa dependency eksternal)
 */

require_once 'koneksi.php';
require_once 'functions.php';

// Check if FPDF library exists, if not use simple HTML to PDF
if (!class_exists('FPDF')) {
    // Simple HTML-based Invoice Generator (fallback)
    class InvoiceGenerator {
        public static function generate($pesanan_id) {
            $pesanan = get_pesanan_by_id($pesanan_id);
            if (!$pesanan) {
                return false;
            }
            
            $transaksi = get_single_row("SELECT * FROM transaksi WHERE pesanan_id = $pesanan_id ORDER BY created_at DESC LIMIT 1");
            $uploads = get_uploaded_files($pesanan_id);
            
            // Create invoice directory if not exists
            if (!file_exists('invoices')) {
                mkdir('invoices', 0755, true);
            }
            
            $invoice_filename = 'invoice_' . $pesanan['booking_id'] . '_' . time() . '.html';
            $invoice_path = 'invoices/' . $invoice_filename;
            
            // Generate HTML invoice
            $html = self::generateHTMLInvoice($pesanan, $transaksi);
            
            // Save to file
            file_put_contents($invoice_path, $html);
            
            // Save invoice info to database
            $query = "UPDATE pesanan SET invoice_file = ? WHERE id = ?";
            $stmt = mysqli_prepare($GLOBALS['conn'], $query);
            mysqli_stmt_bind_param($stmt, "si", $invoice_filename, $pesanan_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            return $invoice_filename;
        }
        
        private static function generateHTMLInvoice($pesanan, $transaksi) {
            ob_start();
            ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo $pesanan['booking_id']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
            background: #f5f5f5;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .invoice-header {
            border-bottom: 3px solid #360303;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .company-info h1 {
            font-family: 'Emblema One', cursive;
            font-size: 2.5rem;
            color: #360303;
            margin-bottom: 5px;
        }
        
        .company-info p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .invoice-meta {
            text-align: right;
        }
        
        .invoice-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #360303;
            margin-bottom: 10px;
        }
        
        .invoice-date {
            color: #666;
            font-size: 0.9rem;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        
        .info-box h3 {
            font-size: 1rem;
            color: #360303;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-box p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 5px;
        }
        
        .rental-details {
            margin-bottom: 30px;
        }
        
        .rental-details h3 {
            font-size: 1.2rem;
            color: #360303;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #360303;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .detail-label {
            color: #666;
            font-weight: 600;
        }
        
        .detail-value {
            color: #333;
            font-weight: bold;
        }
        
        .pricing-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .pricing-table th {
            background: #360303;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .pricing-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .pricing-table tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-row {
            background: #f8f9fa;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .total-row td {
            padding: 15px 12px;
            border-top: 2px solid #360303;
        }
        
        .payment-info {
            background: #e8f4f8;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
            border-left: 4px solid #0dcaf0;
        }
        
        .payment-info h4 {
            color: #0c5460;
            margin-bottom: 10px;
        }
        
        .payment-status {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        .status-verified {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #666;
            font-size: 0.85rem;
        }
        
        .notes {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #ffc107;
        }
        
        .notes h4 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 1rem;
        }
        
        .notes p {
            color: #856404;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        @media print {
            body {
                padding: 0;
                background: white;
            }
            
            .invoice-container {
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <h1>SOVEREIGN</h1>
                <p>
                    <strong>Car Rental Services</strong><br>
                    Jl. Raya Darmo No. 123, Surabaya<br>
                    Telp: (031) 1234-5678<br>
                    Email: info@sovereign-rental.com
                </p>
            </div>
            <div class="invoice-meta">
                <div class="invoice-number">INVOICE</div>
                <div class="invoice-number"><?php echo $pesanan['booking_id']; ?></div>
                <div class="invoice-date">
                    Tanggal: <?php echo format_tanggal($pesanan['created_at'], 'd M Y'); ?>
                </div>
            </div>
        </div>
        
        <!-- Customer & Rental Info -->
        <div class="info-section">
            <div class="info-box">
                <h3>Customer Information</h3>
                <p><strong><?php echo $pesanan['user_nama']; ?></strong></p>
                <p>Email: <?php echo $pesanan['user_email']; ?></p>
                <?php if ($pesanan['user_phone']): ?>
                <p>Telp: <?php echo $pesanan['user_phone']; ?></p>
                <?php endif; ?>
                <?php if ($pesanan['user_alamat']): ?>
                <p>Alamat: <?php echo $pesanan['user_alamat']; ?></p>
                <?php endif; ?>
            </div>
            
            <div class="info-box">
                <h3>Rental Information</h3>
                <p><strong><?php echo $pesanan['brand'] . ' ' . $pesanan['nama_mobil']; ?></strong></p>
                <p>Plat: <?php echo $pesanan['plat_nomor']; ?></p>
                <p>Tipe: <?php echo ucwords(str_replace('_', ' ', $pesanan['tipe_sewa'])); ?></p>
                <p>Layanan: <?php echo $pesanan['layanan'] == 'driver' ? 'Dengan Supir' : 'Self Drive'; ?></p>
            </div>
        </div>
        
        <!-- Rental Details -->
        <div class="rental-details">
            <h3>Detail Rental</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Mulai:</span>
                    <span class="detail-value"><?php echo format_tanggal($pesanan['tanggal_mulai'], 'd M Y H:i'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tanggal Selesai:</span>
                    <span class="detail-value"><?php echo format_tanggal($pesanan['tanggal_selesai'], 'd M Y H:i'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Durasi:</span>
                    <span class="detail-value"><?php echo $pesanan['total_hari']; ?> Hari</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Lokasi Pengambilan:</span>
                    <span class="detail-value"><?php echo $pesanan['lokasi_pengambilan'] == 'deliver' ? 'Antar ke Lokasi' : 'Ambil di Office'; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Pricing Table -->
        <table class="pricing-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sewa Mobil</td>
                    <td class="text-right"><?php echo $pesanan['total_hari']; ?> Hari</td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['harga_sewa'] / $pesanan['total_hari']); ?></td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['harga_sewa']); ?></td>
                </tr>
                
                <?php if ($pesanan['biaya_sopir'] > 0): ?>
                <tr>
                    <td>Biaya Sopir</td>
                    <td class="text-right"><?php echo $pesanan['total_hari']; ?> Hari</td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['biaya_sopir'] / $pesanan['total_hari']); ?></td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['biaya_sopir']); ?></td>
                </tr>
                <?php endif; ?>
                
                <?php if ($pesanan['biaya_antar'] > 0): ?>
                <tr>
                    <td>Biaya Antar Jemput</td>
                    <td class="text-right">1</td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['biaya_antar']); ?></td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['biaya_antar']); ?></td>
                </tr>
                <?php endif; ?>
                
                <?php if ($pesanan['biaya_overtime'] > 0): ?>
                <tr>
                    <td>Biaya Overtime</td>
                    <td class="text-right">-</td>
                    <td class="text-right">-</td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['biaya_overtime']); ?></td>
                </tr>
                <?php endif; ?>
                
                <?php if ($pesanan['diskon'] > 0): ?>
                <tr>
                    <td>Diskon</td>
                    <td class="text-right">-</td>
                    <td class="text-right">-</td>
                    <td class="text-right" style="color: #28a745;">- <?php echo format_rupiah($pesanan['diskon']); ?></td>
                </tr>
                <?php endif; ?>
                
                <tr>
                    <td>Deposit</td>
                    <td class="text-right">-</td>
                    <td class="text-right">-</td>
                    <td class="text-right"><?php echo format_rupiah($pesanan['deposit']); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">TOTAL</td>
                    <td class="text-right" style="color: #360303;"><?php echo format_rupiah($pesanan['total_harga']); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <!-- Payment Info -->
        <?php if ($transaksi): ?>
        <div class="payment-info">
            <h4>Informasi Pembayaran</h4>
            <p><strong>Metode:</strong> 
                <?php 
                if ($transaksi['metode_pembayaran'] == 'bank_transfer') {
                    echo 'Transfer Bank';
                    if ($transaksi['bank_tujuan']) {
                        echo ' - ' . $transaksi['bank_tujuan'];
                    }
                } else {
                    echo 'Cash (Kantor)';
                }
                ?>
            </p>
            <p><strong>Jumlah Dibayar:</strong> <?php echo format_rupiah($transaksi['jumlah_dibayar']); ?></p>
            <p><strong>Tipe:</strong> <?php echo $transaksi['tipe_pembayaran'] == 'full' ? 'Full Payment' : 'Deposit'; ?></p>
            <p>
                <strong>Status:</strong> 
                <span class="payment-status status-<?php echo $transaksi['status_bayar']; ?>">
                    <?php echo $transaksi['status_bayar'] == 'verified' ? '✓ Verified' : 'Pending'; ?>
                </span>
            </p>
            <?php if ($transaksi['verified_at']): ?>
            <p><strong>Verified:</strong> <?php echo format_tanggal($transaksi['verified_at'], 'd M Y H:i'); ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Notes -->
        <div class="notes">
            <h4>Catatan Penting:</h4>
            <p>
                1. Invoice ini adalah bukti pembayaran resmi dari Sovereign Car Rental<br>
                2. Simpan invoice ini sebagai bukti transaksi<br>
                3. Untuk pertanyaan atau keluhan, hubungi customer service kami<br>
                4. Terima kasih atas kepercayaan Anda menggunakan layanan kami
            </p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>SOVEREIGN CAR RENTAL</strong><br>
                Layanan Terpercaya untuk Perjalanan Anda<br>
                www.sovereign-rental.com | info@sovereign-rental.com
            </p>
            <p style="margin-top: 15px; font-size: 0.75rem;">
                Invoice ini dibuat secara otomatis oleh sistem pada <?php echo date('d M Y H:i'); ?>
            </p>
        </div>
    </div>
    
    <script>
        // Auto print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
            <?php
            return ob_get_clean();
        }
    }
}

/**
 * Generate invoice for a booking
 */
function generate_invoice($pesanan_id) {
    return InvoiceGenerator::generate($pesanan_id);
}

/**
 * Get invoice file path
 */
function get_invoice_path($pesanan_id) {
    $pesanan = get_single_row("SELECT invoice_file FROM pesanan WHERE id = $pesanan_id");
    if ($pesanan && $pesanan['invoice_file']) {
        return 'invoices/' . $pesanan['invoice_file'];
    }
    return null;
}

/**
 * Auto-generate invoice after payment verification
 * Call this function in transaksi.php after verifying payment
 */
function auto_generate_invoice_after_verification($pesanan_id) {
    // Check if invoice already exists
    $existing_invoice = get_invoice_path($pesanan_id);
    if ($existing_invoice && file_exists($existing_invoice)) {
        return $existing_invoice;
    }
    
    // Generate new invoice
    $invoice_filename = generate_invoice($pesanan_id);
    if ($invoice_filename) {
        return 'invoices/' . $invoice_filename;
    }
    
    return null;
}
?>
