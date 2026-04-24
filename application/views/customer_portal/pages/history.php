<?php
$summary_done = isset($summary->selesai) ? (int) $summary->selesai : 0;
$summary_cancel = isset($summary->batal) ? (int) $summary->batal : 0;
?>
<section class="page-header-card">
    <div>
        <span class="section-kicker">History</span>
        <h2>Riwayat pesanan customer tersusun lebih rapi dan mudah dicek ulang.</h2>
        <p>Halaman ini membantu Anda melihat transaksi sebelumnya, status terakhir, dan detail pesanan untuk kebutuhan reorder.</p>
    </div>
    <div class="header-stat-boxes">
        <div>
            <strong><?php echo $summary_done; ?></strong>
            <span>Selesai</span>
        </div>
        <div>
            <strong><?php echo $summary_cancel; ?></strong>
            <span>Dibatalkan</span>
        </div>
    </div>
</section>

<?php if (!empty($is_logged_in_customer)): ?>
    <?php if (!empty($orders)): ?>
        <section class="history-grid">
            <?php foreach ($orders as $order): ?>
                <article class="history-card">
                    <div class="history-top">
                        <div>
                            <span class="history-code"><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></span>
                            <h3><?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></h3>
                        </div>
                        <span class="status-chip"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="history-meta">
                        <span><i class="fas fa-calendar-days"></i> <?php echo date('d M Y', strtotime($order->tanggal)); ?></span>
                        <span><i class="fas fa-box"></i> <?php echo (int) $order->jumlah; ?> pcs</span>
                        <span><i class="fas fa-palette"></i> <?php echo !empty($order->nama_warna) ? htmlspecialchars($order->nama_warna, ENT_QUOTES, 'UTF-8') : '-'; ?></span>
                    </div>

                    <div class="history-detail-grid">
                        <div>
                            <small>Varian</small>
                            <strong><?php echo !empty($order->nama_varian) ? htmlspecialchars($order->nama_varian, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                        <div>
                            <small>Media Cetak</small>
                            <strong><?php echo !empty($order->nama_media_cetak) ? htmlspecialchars($order->nama_media_cetak, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                        <div>
                            <small>Jenis Kain</small>
                            <strong><?php echo !empty($order->nama_kain) ? htmlspecialchars($order->nama_kain, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                    </div>

                    <div style="margin-top: 16px;">
                        <a href="<?php echo site_url('user/cetak_order/' . $order->id); ?>" class="btn btn-outline-primary btn-sm" target="_blank">Cetak Struk</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <section class="empty-state-card large">
            <h3>History pesanan masih kosong</h3>
            <p>Begitu Anda memiliki order, daftar transaksi akan muncul di halaman ini.</p>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-warning">Mulai dari halaman order</a>
        </section>
    <?php endif; ?>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Login untuk melihat history pribadi</h3>
        <p>History hanya ditampilkan untuk akun customer yang sedang login agar data pesanan tetap rapi dan aman.</p>
        <a href="<?php echo site_url('auth'); ?>" class="btn btn-dark">Login Sekarang</a>
    </section>
<?php endif; ?>
