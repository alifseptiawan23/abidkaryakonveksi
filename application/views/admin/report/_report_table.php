<?php
if (!function_exists('report_rupiah')) {
    function report_rupiah($value)
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}

if (!function_exists('report_date')) {
    function report_date($date)
    {
        return !empty($date) ? date('d-m-Y', strtotime($date)) : '-';
    }
}
?>

<?php if ($report_type === 'ringkasan_penjualan'): ?>
    <?php if (!$summary): ?>
        <div class="report-empty">Data report tidak ditemukan</div>
    <?php else: ?>
        <div class="report-summary-grid">
            <div class="report-summary-item"><span>Total Order</span><strong><?php echo (int) $summary->total_order; ?></strong></div>
            <div class="report-summary-item"><span>Total Qty / Pcs</span><strong><?php echo (int) $summary->total_qty; ?></strong></div>
            <div class="report-summary-item"><span>Total Omzet</span><strong><?php echo report_rupiah($summary->total_omzet); ?></strong></div>
            <div class="report-summary-item"><span>Rata-rata Order</span><strong><?php echo report_rupiah($summary->rata_nilai_order); ?></strong></div>
            <div class="report-summary-item"><span>Order Selesai</span><strong><?php echo (int) $summary->total_selesai; ?></strong></div>
            <div class="report-summary-item"><span>Order Batal</span><strong><?php echo (int) $summary->total_batal; ?></strong></div>
            <div class="report-summary-item"><span>Order Proses</span><strong><?php echo (int) $summary->total_proses; ?></strong></div>
        </div>
    <?php endif; ?>
<?php elseif (empty($rows)): ?>
    <div class="report-empty">Data report tidak ditemukan</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped report-table">
            <?php if ($report_type === 'status_order'): ?>
                <thead><tr><th>Status</th><th>Total Order</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr><td><span class="admin-status-badge" data-order-status="<?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?></span></td><td><?php echo (int) $row->total_order; ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            <?php elseif ($report_type === 'produk_terlaris'): ?>
                <thead><tr><th>Nama Produk</th><th>Total Order</th><th>Total Qty</th><th>Total Omzet</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $row->total_order; ?></td>
                            <td><?php echo (int) $row->total_qty; ?></td>
                            <td><?php echo report_rupiah($row->total_omzet); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php elseif ($report_type === 'customer'): ?>
                <thead><tr><th>Customer</th><th>Kode</th><th>Total Order</th><th>Total Qty</th><th>Total Omzet</th><th>Order Terakhir</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row->nama_customer, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->kode_customer, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $row->total_order; ?></td>
                            <td><?php echo (int) $row->total_qty; ?></td>
                            <td><?php echo report_rupiah($row->total_omzet); ?></td>
                            <td><?php echo report_date($row->tanggal_terakhir); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php elseif ($report_type === 'omzet_bulanan'): ?>
                <thead><tr><th>Bulan</th><th>Total Order</th><th>Total Qty</th><th>Total Omzet</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row->bulan, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $row->total_order; ?></td>
                            <td><?php echo (int) $row->total_qty; ?></td>
                            <td><?php echo report_rupiah($row->total_omzet); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php elseif ($report_type === 'biaya_tambahan'): ?>
                <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Customer</th><th>Produk</th><th>Harga Lain-lain</th><th>Keterangan</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo report_date($row->tanggal); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_customer, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo report_rupiah($row->harga_lain_lain); ?></td>
                            <td><?php echo htmlspecialchars(!empty($row->keterangan_lain_lain) ? $row->keterangan_lain_lain : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="admin-status-badge" data-order-status="<?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php elseif ($report_type === 'detail_order'): ?>
                <thead>
                    <tr>
                        <th>No Transaksi</th><th>Tanggal</th><th>Customer</th><th>Produk</th><th>Jenis Kain</th><th>Media Cetak</th><th>Varian</th><th>Kombinasi Warna</th><th>Warna</th><th>Jumlah</th><th>Harga Produk</th><th>Harga Jenis Kain</th><th>Harga Media Cetak</th><th>Harga Varian</th><th>Harga Kombinasi</th><th>Harga Lain-lain</th><th>Harga Satuan</th><th>Subtotal</th><th>Total Harga</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo report_date($row->tanggal); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_customer, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_kain, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_varian, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_kombinasi_warna, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row->nama_warna, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $row->jumlah; ?></td>
                            <td><?php echo report_rupiah($row->harga_produk); ?></td>
                            <td><?php echo report_rupiah($row->harga_jenis_kain); ?></td>
                            <td><?php echo report_rupiah($row->harga_media_cetak); ?></td>
                            <td><?php echo report_rupiah($row->harga_varian); ?></td>
                            <td><?php echo report_rupiah($row->harga_kombinasi_warna); ?></td>
                            <td><?php echo report_rupiah($row->harga_lain_lain); ?></td>
                            <td><?php echo report_rupiah($row->harga_satuan); ?></td>
                            <td><?php echo report_rupiah($row->subtotal); ?></td>
                            <td><?php echo report_rupiah($row->total_harga); ?></td>
                            <td><span class="admin-status-badge" data-order-status="<?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row->status, ENT_QUOTES, 'UTF-8'); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php endif; ?>
        </table>
    </div>

    <?php if (isset($totals) && $totals): ?>
        <div class="report-total-box">
            Total Order: <strong><?php echo (int) $totals->total_order; ?></strong>
            &nbsp; | &nbsp; Total Qty: <strong><?php echo (int) $totals->total_qty; ?> pcs</strong>
            &nbsp; | &nbsp; Total Omzet: <strong><?php echo report_rupiah($totals->total_omzet); ?></strong>
        </div>
    <?php endif; ?>
<?php endif; ?>
