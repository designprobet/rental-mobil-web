<?php
/**
 * SOVEREIGN CAR RENTAL - Invoice Generator
 * Generate invoice otomatis setelah pembayaran verified
 * VERSION: 2.0 - Updated with Sovereign Theme Integration
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';



// Simple HTML-based Invoice Generator
class InvoiceGenerator {
    public static function generate($pesanan_id) {
        $pesanan = get_pesanan_by_id($pesanan_id);
        if (!$pesanan) {
            return false;
        }
        
        $transaksi = get_single_row("SELECT * FROM transaksi WHERE pesanan_id = $pesanan_id ORDER BY created_at DESC LIMIT 1");
        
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
    <!-- ✅ SOVEREIGN UNIFIED THEME -->
    <link href="css/sovereign-theme.css" rel="stylesheet">
    <style>
        /* Additional invoice-specific styles */
        body {
            padding: 40px;
            background: var(--sovereign-secondary);
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--sovereign-light);
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }
        
        .invoice-header {
            border-bottom: 3px solid var(--sovereign-primary);
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .company-info h1 {
            font-family: 'Emblema One', cursive;
            font-size: 2.5rem;
            color: var(--sovereign-primary);
            margin-bottom: 5px;
        }
        
        .company-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .invoice-meta {
            text-align: right;
        }
        
        .invoice-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--sovereign-primary);
            margin-bottom: 10px;
        }
        
        .invoice-date {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-box {
            background: var(--sovereign-secondary);
            padding: 20px;
            border-radius: var(--radius-md);
        }
        
        .info-box h3 {
            font-size: 1rem;
            color: var(--sovereign-primary);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-box p {
            color: var(--text-primary);
            line-height: 1.6;
            margin-bottom: 5px;
        }
        
        .rental-details {
            margin-bottom: 30px;
        }
        
        .rental-details h3 {
            font-size: 1.2rem;
            color: var(--sovereign-primary);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--sovereign-primary);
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
            background: var(--sovereign-secondary);
            border-radius: var(--radius-sm);
        }
        
        .detail-label {
            color: var(--text-secondary);
            font-weight: 600;
        }
        
        .detail-value {
            color: var(--text-primary);
            font-weight: bold;
        }
        
        .pricing-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .pricing-table th {
            background: var(--sovereign-primary);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .pricing-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .pricing-table tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-row {
            background: var(--sovereign-secondary);
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .total-row td {
            padding: 15px 12px;
            border-top: 2px solid var(--sovereign-primary);
        }
        
        .payment-info {
            background: #e8f4f8;
            padding: 20px;
            border-radius: var(--radius-md);
            margin: 30px 0;
            border-left: 4px solid var(--status-info);
        }
        
        .payment-info h4 {
            color: #0c5460;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
        }
        
        .notes {
            background: #fff3cd;
            padding: 15px;
            border-radius: var(--radius-md);
            margin-top: 20px;
            border-left: 4px solid var(--status-warning);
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
                    <td class="text-right" style="color: var(--status-success);">- <?php echo format_rupiah($pesanan['diskon']); ?></td>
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
                    <td class="text-right" style="color: var(--sovereign-primary);"><?php echo format_rupiah($pesanan['total_harga']); ?></td>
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
                <span class="sovereign-badge sovereign-badge-<?php echo $transaksi['status_bayar'] == 'verified' ? 'success' : 'warning'; ?>">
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
</body>
</html>
        <?php
        return ob_get_clean();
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