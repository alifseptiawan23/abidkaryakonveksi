<?php
$summary_total = isset($summary->total_orders) ? (int) $summary->total_orders : 0;
$summary_active = isset($summary->aktif) ? (int) $summary->aktif : 0;
$summary_done = isset($summary->selesai) ? (int) $summary->selesai : 0;
?>
<section class="hero-panel">
    <div class="hero-copy">
        <span class="eyebrow">PT. Abid Karya Konveksi</span>
        <h2>Tempat yang memudahkan Anda melihat produk, memahami cara pesan, dan menyiapkan order dari awal sampai selesai.</h2>
        <p>Halaman ini dibuat agar semua customer lebih mudah memahami fungsi setiap menu: mulai dari melihat produk, mengirim pesanan, sampai mengecek riwayat order yang pernah dibuat.</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-warning btn-lg">Lihat Produk</a>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-outline-light btn-lg">Lihat Cara Pesan</a>
        </div>
    </div>

    <div class="hero-card-grid">
        <article class="metric-card warm">
            <span>Jumlah produk</span>
            <strong><?php echo (int) $product_count; ?></strong>
            <small>Produk yang saat ini bisa Anda lihat di halaman katalog</small>
        </article>
        <article class="metric-card soft">
            <span>Pesanan aktif</span>
            <strong><?php echo $summary_active; ?></strong>
            <small><?php echo !empty($is_logged_in_customer) ? 'Pesanan yang masih sedang diproses di akun Anda' : 'Data ini akan muncul setelah Anda login'; ?></small>
        </article>
        <article class="metric-card dark">
            <span>Pesanan selesai</span>
            <strong><?php echo $summary_done; ?></strong>
            <small>Jumlah pesanan yang sudah selesai diproses</small>
        </article>
        <article class="metric-card muted">
            <span>Total pesanan</span>
            <strong><?php echo $summary_total; ?></strong>
            <small>Jumlah seluruh pesanan yang tersimpan di akun Anda</small>
        </article>
    </div>
</section>

<section class="content-grid two-up">
    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Tentang PT</span>
                <h3>Kami membantu proses pesanan dari pilihan produk sampai hasil jadi</h3>
            </div>
        </div>

        <div class="info-stack">
            <p>PT. Abid Karya Konveksi melayani kebutuhan seragam, apparel, dan produk custom dengan langkah yang lebih terarah, mulai dari memilih model, menentukan bahan, mengisi ukuran, sampai proses produksi.</p>
            <p>Portal customer ini dibuat supaya Anda tidak bingung saat ingin memesan: Anda bisa lihat produk dulu, membaca petunjuk order, lalu menyiapkan informasi yang dibutuhkan sebelum mengirim pesanan.</p>
        </div>
    </article>

    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Keunggulan</span>
                <h3>Manfaat yang bisa Anda dapatkan dari portal ini</h3>
            </div>
        </div>

        <div class="checklist-grid">
            <div class="check-item"><i class="fas fa-check"></i><span>Anda bisa melihat produk yang tersedia tanpa harus bertanya satu per satu</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Anda boleh melihat-lihat katalog terlebih dahulu tanpa login</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Login cukup dilakukan saat Anda siap mengirim pesanan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Riwayat pesanan tersimpan rapi sehingga lebih mudah saat ingin pesan lagi</span></div>
        </div>
    </article>
</section>

<section class="content-card">
    <div class="section-heading">
        <div>
            <span class="section-kicker">Cara Order Online</span>
            <h3>Langkah sederhana agar Anda tahu cara pesan dari awal</h3>
        </div>
        <a href="<?php echo site_url('user/order'); ?>">Buka halaman pesanan</a>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <i class="fas fa-magnifying-glass"></i>
            <h4>1. Lihat produk</h4>
            <p>Anda bisa membuka beranda dan katalog tanpa login untuk melihat model, foto produk, dan kisaran harga.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-right-to-bracket"></i>
            <h4>2. Login saat ingin pesan</h4>
            <p>Login dibutuhkan saat Anda mulai mengirim pesanan agar data order dan riwayat pesanan tersimpan di akun Anda.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-file-lines"></i>
            <h4>3. Siapkan data pesanan</h4>
            <p>Nama produk, jumlah, ukuran, warna, jenis kain, media cetak, dan file desain akan membantu admin memproses pesanan Anda lebih cepat.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-box-open"></i>
            <h4>4. Cek perkembangan pesanan</h4>
            <p>Setelah pesanan dikirim, Anda bisa membuka riwayat pesanan untuk melihat status order yang sedang atau sudah diproses.</p>
        </article>
    </div>
</section>

<section class="content-grid two-up">
    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Informasi yang Dibutuhkan</span>
                <h3>Siapkan informasi ini sebelum mengirim pesanan</h3>
            </div>
        </div>

        <div class="checklist-grid">
            <div class="check-item"><i class="fas fa-check"></i><span>Nama produk atau kode produk yang ingin Anda pesan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jumlah total pesanan dan pembagian ukuran</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jenis kain, warna, dan model atau varian yang diinginkan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jenis cetak atau bordir yang ingin digunakan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>File desain, logo, atau contoh gambar referensi</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Target waktu jadi atau perkiraan tanggal kebutuhan</span></div>
        </div>
    </article>

    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Sorotan Katalog</span>
                <h3>Contoh produk yang bisa langsung Anda lihat</h3>
            </div>
            <a href="<?php echo site_url('user/katalog'); ?>">Lihat semua produk</a>
        </div>

        <div class="product-preview-grid">
            <?php foreach ($hero_products as $product): ?>
                <div class="mini-product-card">
                    <div class="mini-product-image">
                        <?php if (!empty($product->gambar)): ?>
                            <img src="<?php echo base_url('assets/uploads/' . $product->gambar); ?>" alt="<?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php else: ?>
                            <span><i class="fas fa-shirt"></i></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4><?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?></h4>
                        <p>Produk custom</p>
                        <a href="<?php echo site_url('user/mulai_order/' . $product->id_produk); ?>" class="text-order-link <?php echo empty($is_logged_in_customer) ? 'requires-login-order' : ''; ?>" data-login-message="Silakan login terlebih dahulu agar Anda bisa melanjutkan pemesanan produk ini." data-login-url="<?php echo site_url('auth?redirect=' . rawurlencode('user/order?produk=' . $product->id_produk)); ?>">Pilih produk ini</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="content-card">
    <div class="section-heading">
        <div>
            <span class="section-kicker">Aktivitas Terkini</span>
            <h3>Contoh pesanan yang baru masuk atau sedang diproses</h3>
        </div>
    </div>

    <div class="timeline-list">
        <?php foreach ($recent_orders as $order): ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                    <strong><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                    <p><?php echo htmlspecialchars($order->nama_customer, ENT_QUOTES, 'UTF-8'); ?> memesan <?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'produk custom'; ?>.</p>
                </div>
                <span class="status-chip"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($is_logged_in_customer)): ?>
    <section class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Pesanan Saya</span>
                <h3>Ringkasan pesanan milik Anda</h3>
            </div>
            <a href="<?php echo site_url('user/history'); ?>">Buka riwayat pesanan</a>
        </div>

        <div class="order-quick-grid">
            <?php foreach ($customer_orders as $order): ?>
                <article class="order-quick-card">
                    <div class="order-quick-top">
                        <strong><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                        <span class="status-chip"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <h4><?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></h4>
                    <p><?php echo date('d M Y', strtotime($order->tanggal)); ?> | <?php echo (int) $order->jumlah; ?> pcs</p>
                    <a href="<?php echo site_url('user/cetak_order/' . $order->id); ?>" class="text-order-link" target="_blank">Cetak bukti pesanan</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
