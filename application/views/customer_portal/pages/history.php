<?php
$summary_done = isset($summary->selesai) ? (int) $summary->selesai : 0;
$summary_cancel = isset($summary->batal) ? (int) $summary->batal : 0;
?>
<section class="page-header-card">
    <div>
        <span class="section-kicker">Riwayat Pesanan</span>
        <h2>Di halaman ini Anda bisa melihat riwayat pesanan dengan lebih mudah.</h2>
        <p>Gunakan halaman ini untuk mengecek pesanan yang pernah dibuat, melihat status terakhir, dan membuka kembali detail order saat ingin pesan ulang.</p>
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
            <h3>Riwayat pesanan masih kosong</h3>
            <p>Setelah Anda mengirim pesanan, daftar transaksi akan otomatis muncul di halaman ini.</p>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-warning">Buka halaman pesanan</a>
        </section>
    <?php endif; ?>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Silakan login untuk melihat riwayat pesanan Anda</h3>
        <p>Riwayat pesanan hanya ditampilkan untuk akun yang sedang login agar data pesanan tetap aman dan tidak tercampur dengan milik orang lain.</p>
        <a href="<?php echo site_url('auth'); ?>" class="btn btn-dark">Login Sekarang</a>
    </section>
<?php endif; ?>
