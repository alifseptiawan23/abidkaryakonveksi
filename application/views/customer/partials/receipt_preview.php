<?php
$receipt_orders = isset($receipt_orders) && is_array($receipt_orders) ? $receipt_orders : array();
$receipt_direct = !empty($receipt_direct);
$receipt_company = array(
    'name' => 'KONVEKSI SERAGAM SABLON & BORDIR',
    'brand' => 'ABIDKARYA',
    'address_1' => 'Perum Mutiara Gading Timur Jl. Kenari Raya Blok Q2 No.5',
    'address_2' => 'Kel/Kec. Mustikajaya Kota Bekasi',
    'phone' => 'Tlp/Wa. 0812 5600 3737',
    'payment_title' => 'Cara Pembayaran',
    'payment_method' => 'Pembayaran resmi melalui Midtrans',
    'city' => 'Bekasi'
);

if (!function_exists('customer_receipt_size_breakdown')) {
    function customer_receipt_size_breakdown($order)
    {
        $sizes = array(
            'S' => isset($order->s) ? $order->s : 0,
            'M' => isset($order->m) ? $order->m : 0,
            'L' => isset($order->l) ? $order->l : 0,
            'XL' => isset($order->xl) ? $order->xl : 0,
            '2XL' => isset($order->size_2xl) ? $order->size_2xl : 0,
            '3XL' => isset($order->size_3xl) ? $order->size_3xl : 0,
            '4XL' => isset($order->size_4xl) ? $order->size_4xl : 0,
            '5XL' => isset($order->size_5xl) ? $order->size_5xl : 0
        );

        $result = array();

        foreach ($sizes as $label => $qty) {
            if ((int) $qty > 0) {
                $result[] = $label . ': ' . (int) $qty;
            }
        }

        return $result;
    }
}

if (!function_exists('customer_receipt_rupiah')) {
    function customer_receipt_rupiah($value)
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}
?>

<?php if ($receipt_direct): ?>
<?php
    $receipt_direct_invoice = !empty($receipt_orders) ? reset($receipt_orders) : NULL;
    $receipt_direct_title = $receipt_direct_invoice && !empty($receipt_direct_invoice->no_transaksi) ? $receipt_direct_invoice->no_transaksi : 'Invoice';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice <?php echo htmlspecialchars($receipt_direct_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="<?php echo base_url('assets/css/customer/modules/receipt.css'); ?>" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="receipt-direct-page">
    <div class="receipt-direct-toolbar">
        <button class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>
<?php endif; ?>

<?php foreach ($receipt_orders as $receipt_order): ?>
    <?php
    $receipt_id = 'receipt-preview-' . (int) $receipt_order->id;
    $size_breakdown = customer_receipt_size_breakdown($receipt_order);
    $receipt_customer_name = !empty($receipt_order->nama_customer) ? $receipt_order->nama_customer : (!empty($receipt_order->nama_lengkap) ? $receipt_order->nama_lengkap : (!empty($receipt_order->username) ? $receipt_order->username : 'Customer'));
    $receipt_customer_code = !empty($receipt_order->kode_customer) ? $receipt_order->kode_customer : '-';
    $receipt_customer_address = !empty($receipt_order->alamat) ? $receipt_order->alamat : '-';
    $receipt_customer_phone = !empty($receipt_order->no_wa) ? $receipt_order->no_wa : '-';
    $receipt_customer_email = !empty($receipt_order->email) ? $receipt_order->email : '-';
    $receipt_qty = isset($receipt_order->total_qty) && (int) $receipt_order->total_qty > 0 ? (int) $receipt_order->total_qty : (isset($receipt_order->jumlah) ? (int) $receipt_order->jumlah : 0);
    $receipt_total_harga = isset($receipt_order->total_harga) ? (float) $receipt_order->total_harga : (isset($receipt_order->subtotal) ? (float) $receipt_order->subtotal : 0);
    $receipt_biaya_lain_total = isset($receipt_order->harga_lain_lain) ? (float) $receipt_order->harga_lain_lain * max(1, $receipt_qty) : 0;
    $receipt_biaya_produk_total = max(0, $receipt_total_harga - $receipt_biaya_lain_total);
    $keterangan = array();

    if (!empty($receipt_order->nama_varian)) {
        $keterangan[] = 'Varian: ' . $receipt_order->nama_varian;
    }

    if (!empty($receipt_order->nama_warna)) {
        $keterangan[] = 'Warna: ' . $receipt_order->nama_warna;
    }

    if (!empty($receipt_order->nama_media_cetak)) {
        $keterangan[] = 'Media Cetak: ' . $receipt_order->nama_media_cetak;
    }
    ?>
    <?php if (!$receipt_direct): ?>
        <div class="receipt-preview-overlay" id="<?php echo $receipt_id; ?>" aria-hidden="true" hidden>
            <div class="receipt-preview-dialog" role="dialog" aria-modal="true" aria-label="Preview struk <?php echo htmlspecialchars($receipt_order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="receipt-preview-toolbar">
                    <button type="button" class="btn btn-outline-secondary btn-sm receipt-preview-close">Tutup</button>
                    <button type="button" class="btn btn-primary btn-sm receipt-preview-print">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>
    <?php endif; ?>

            <article class="receipt-sheet invoice-sheet receipt-source-user">
                <div class="invoice-header">
                    <img src="<?php echo base_url('assets/img/brand/logo-abid-karya-warna-2.png'); ?>" alt="Logo Abid Karya" class="invoice-logo">
                    <div class="brand-block">
                        <h1><?php echo $receipt_company['name']; ?></h1>
                        <p><?php echo $receipt_company['address_1']; ?></p>
                        <p><?php echo $receipt_company['address_2']; ?> | <?php echo $receipt_company['phone']; ?></p>
                    </div>
                </div>

                <div class="invoice-title">
                    <h2>INVOICE</h2>
                </div>

                <div class="top-meta">
                    <div class="meta-card">
                        <h3>Data Customer</h3>
                        <p><strong><?php echo htmlspecialchars($receipt_customer_name, ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p>Kode Customer: <?php echo htmlspecialchars($receipt_customer_code, ENT_QUOTES, 'UTF-8'); ?></p>
                        <p>Email: <?php echo htmlspecialchars($receipt_customer_email, ENT_QUOTES, 'UTF-8'); ?></p>
                        <p>Alamat: <?php echo htmlspecialchars($receipt_customer_address, ENT_QUOTES, 'UTF-8'); ?></p>
                        <p>No. HP / WA: <?php echo htmlspecialchars($receipt_customer_phone, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>

                    <div class="meta-card">
                        <h3>Info Invoice</h3>
                        <p>No. Invoice: <strong><?php echo htmlspecialchars($receipt_order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p>Tanggal Order: <?php echo date('d F Y', strtotime($receipt_order->tanggal)); ?></p>
                        <p>Status: <span class="receipt-status-badge" data-order-status="<?php echo htmlspecialchars($receipt_order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($receipt_order->status, ENT_QUOTES, 'UTF-8'); ?></span></p>
                        <p>Dicetak: <?php echo date('d F Y'); ?></p>
                    </div>
                </div>

                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 52px;">No</th>
                            <th>Nama Produk</th>
                            <th>Jenis Kain</th>
                            <th>Warna</th>
                            <th>Varian</th>
                            <th>Media Cetak</th>
                            <th style="width: 70px;">Qty</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td><?php echo !empty($receipt_order->nama_produk) ? strtoupper(htmlspecialchars($receipt_order->nama_produk, ENT_QUOTES, 'UTF-8')) : '-'; ?></td>
                            <td><?php echo !empty($receipt_order->nama_kain) ? strtoupper(htmlspecialchars($receipt_order->nama_kain, ENT_QUOTES, 'UTF-8')) : '-'; ?></td>
                            <td><?php echo !empty($receipt_order->nama_warna) ? strtoupper(htmlspecialchars($receipt_order->nama_warna, ENT_QUOTES, 'UTF-8')) : '-'; ?></td>
                            <td><?php echo !empty($receipt_order->nama_varian) ? strtoupper(htmlspecialchars($receipt_order->nama_varian, ENT_QUOTES, 'UTF-8')) : '-'; ?></td>
                            <td><?php echo !empty($receipt_order->nama_media_cetak) ? strtoupper(htmlspecialchars($receipt_order->nama_media_cetak, ENT_QUOTES, 'UTF-8')) : '-'; ?></td>
                            <td class="text-center"><?php echo (int) $receipt_order->jumlah; ?></td>
                            <td><?php echo !empty($keterangan) ? htmlspecialchars(implode(' | ', $keterangan), ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                        </tr>
                    </tbody>
                </table>

                <?php if (!empty($receipt_order->gambar)): ?>
                    <div class="size-box design-box">
                        <strong>Desain Baju:</strong>
                        <div>
                            <img src="<?php echo base_url('assets/uploads/' . $receipt_order->gambar); ?>" alt="Desain Order">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="receipt-extra-grid">
                    <div class="size-box">
                        <strong>Rincian Ukuran:</strong>
                        <?php echo !empty($size_breakdown) ? htmlspecialchars(implode(' | ', $size_breakdown), ENT_QUOTES, 'UTF-8') : 'Tidak ada rincian ukuran.'; ?>
                        <br>
                        <strong>Total Qty:</strong> <?php echo $receipt_qty; ?> pcs
                    </div>

                    <?php if (!empty($receipt_order->keterangan_lain_lain) || !empty($receipt_order->catatan_order)): ?>
                        <div class="size-box">
                            <?php if (!empty($receipt_order->keterangan_lain_lain)): ?>
                                <p><strong>Keterangan Lain-lain:</strong> <?php echo htmlspecialchars($receipt_order->keterangan_lain_lain, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($receipt_order->catatan_order)): ?>
                                <p><strong>Catatan Pesanan:</strong> <?php echo htmlspecialchars($receipt_order->catatan_order, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="receipt-summary-card">
                    <h3 class="receipt-summary-title">Ringkasan Harga</h3>
                    <div class="receipt-summary-row">
                        <span>Biaya Produk</span>
                        <span><?php echo customer_receipt_rupiah($receipt_biaya_produk_total); ?></span>
                    </div>
                    <div class="receipt-summary-row">
                        <span>Biaya Lain-lain</span>
                        <span><?php echo customer_receipt_rupiah($receipt_biaya_lain_total); ?></span>
                    </div>
                    <div class="receipt-summary-row receipt-summary-total">
                        <span>Total Biaya yang Harus Dibayar</span>
                        <span><?php echo customer_receipt_rupiah($receipt_total_harga); ?></span>
                    </div>
                </div>

                <div class="invoice-footer">
                    <div class="payment-box">
                        <h4><?php echo $receipt_company['payment_title']; ?></h4>
                        <p><?php echo $receipt_company['payment_method']; ?></p>
                        <p>Gunakan tombol pembayaran pada portal customer.</p>
                    </div>

                    <div class="signature-box">
                        <p><?php echo $receipt_company['city']; ?>, <?php echo date('d F Y'); ?></p>
                        <p>Hormat Kami,</p>
                        <div class="stamp">AK</div>
                        <p class="signature-name"><?php echo $receipt_company['brand']; ?></p>
                    </div>
                </div>
            </article>

    <?php if (!$receipt_direct): ?>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php if ($receipt_direct): ?>
</body>
</html>
<?php endif; ?>
