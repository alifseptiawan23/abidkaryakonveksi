<?php
$summary_total = isset($summary->total_orders) ? (int) $summary->total_orders : 0;
$summary_active = isset($summary->aktif) ? (int) $summary->aktif : 0;
$summary_done = isset($summary->selesai) ? (int) $summary->selesai : 0;
?>
<section class="hero-panel">
    <div class="hero-copy">
        <span class="eyebrow">PT. Abid Karya Konveksi</span>
        <h2>Konveksi custom untuk seragam, komunitas, promosi, dan kebutuhan produksi skala kecil sampai besar.</h2>
        <p>Landing page customer ini dibuat agar calon customer bisa memahami cara order online, melihat katalog produk, dan menyiapkan informasi penting sebelum mulai memesan.</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-warning btn-lg">Lihat Katalog</a>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-outline-light btn-lg">Pelajari Alur Order</a>
        </div>
    </div>

    <div class="hero-card-grid">
        <article class="metric-card warm">
            <span>Produk unggulan</span>
            <strong><?php echo (int) $product_count; ?></strong>
            <small>Diambil langsung dari katalog produk terbaru</small>
        </article>
        <article class="metric-card soft">
            <span>Order aktif</span>
            <strong><?php echo $summary_active; ?></strong>
            <small><?php echo !empty($is_logged_in_customer) ? 'Order customer yang sedang login' : 'Akan tampil setelah customer login'; ?></small>
        </article>
        <article class="metric-card dark">
            <span>Order selesai</span>
            <strong><?php echo $summary_done; ?></strong>
            <small>Ringkasan pesanan yang sudah tuntas diproses</small>
        </article>
        <article class="metric-card muted">
            <span>Total pesanan</span>
            <strong><?php echo $summary_total; ?></strong>
            <small>Data ini aktif saat customer sudah masuk akun</small>
        </article>
    </div>
</section>

<section class="content-grid two-up">
    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Tentang PT</span>
                <h3>Partner produksi yang siap bantu dari ide sampai hasil jadi</h3>
            </div>
        </div>

        <div class="info-stack">
            <p>PT. Abid Karya Konveksi melayani kebutuhan apparel dan seragam custom dengan alur kerja yang lebih terstruktur, mulai dari konsultasi model, pemilihan bahan, penentuan ukuran, sampai finalisasi produksi.</p>
            <p>Website customer ini dibuat supaya calon pemesan bisa lebih siap sebelum order: tahu produk yang tersedia, paham alur order online, dan tahu informasi apa saja yang perlu disiapkan agar proses produksi berjalan lebih cepat.</p>
        </div>
    </article>

    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Keunggulan</span>
                <h3>Kenapa order lewat portal ini lebih enak</h3>
            </div>
        </div>

        <div class="checklist-grid">
            <div class="check-item"><i class="fas fa-check"></i><span>Katalog langsung ambil data dari produk yang tersedia</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Customer bisa lihat-lihat dulu tanpa harus login</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Login hanya diperlukan saat benar-benar ingin order</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Riwayat pesanan tetap tersimpan rapi untuk reorder</span></div>
        </div>
    </article>
</section>

<section class="content-card">
    <div class="section-heading">
        <div>
            <span class="section-kicker">Cara Order Online</span>
            <h3>Edukasi singkat supaya customer tahu alur pesan dari awal</h3>
        </div>
        <a href="<?php echo site_url('user/order'); ?>">Buka halaman order</a>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <i class="fas fa-magnifying-glass"></i>
            <h4>1. Lihat katalog</h4>
            <p>Customer bisa masuk landing page dan katalog tanpa login untuk melihat model, foto produk, kategori, dan kisaran harga.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-right-to-bracket"></i>
            <h4>2. Login saat mau order</h4>
            <p>Login baru dibutuhkan ketika customer menekan tombol order agar proses pemesanan dan history tersimpan rapi.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-file-lines"></i>
            <h4>3. Siapkan informasi</h4>
            <p>Nama produk, jumlah, ukuran, warna, jenis kain, media cetak, dan file desain akan sangat membantu mempercepat proses.</p>
        </article>
        <article class="feature-card">
            <i class="fas fa-box-open"></i>
            <h4>4. Pantau progres</h4>
            <p>Setelah login dan order dibuat, customer bisa membuka history untuk memantau status pesanan yang pernah masuk.</p>
        </article>
    </div>
</section>

<section class="content-grid two-up">
    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Informasi yang Dibutuhkan</span>
                <h3>Siapkan data ini sebelum order</h3>
            </div>
        </div>

        <div class="checklist-grid">
            <div class="check-item"><i class="fas fa-check"></i><span>Nama atau kode produk yang ingin dipesan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jumlah total dan pembagian size</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jenis kain, warna, dan model/varian</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Jenis cetak atau bordir yang diinginkan</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>File desain atau referensi visual</span></div>
            <div class="check-item"><i class="fas fa-check"></i><span>Deadline atau estimasi kebutuhan acara</span></div>
        </div>
    </article>

    <article class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Sorotan Katalog</span>
                <h3>Produk yang bisa langsung dilihat dan dipilih</h3>
            </div>
            <a href="<?php echo site_url('user/katalog'); ?>">Lihat semua</a>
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
                        <p><?php echo !empty($product->nama_kategori) ? htmlspecialchars($product->nama_kategori, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></p>
                        <a href="<?php echo site_url('user/mulai_order/' . $product->id_produk); ?>" class="text-order-link <?php echo empty($is_logged_in_customer) ? 'requires-login-order' : ''; ?>" data-login-message="Untuk mulai memesan dari katalog, silakan login sebagai customer terlebih dahulu." data-login-url="<?php echo site_url('auth?redirect=' . rawurlencode('user/order?produk=' . $product->id_produk)); ?>">Pesan produk ini</a>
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
            <h3>Contoh order yang baru diproses</h3>
        </div>
    </div>

    <div class="timeline-list">
        <?php foreach ($recent_orders as $order): ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                    <strong><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                    <p><?php echo htmlspecialchars($order->nama_customer, ENT_QUOTES, 'UTF-8'); ?> memesan <?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'produk custom'; ?></p>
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
                <h3>Ringkasan pesanan customer yang sedang login</h3>
            </div>
            <a href="<?php echo site_url('user/history'); ?>">Buka history</a>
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
                    <a href="<?php echo site_url('user/cetak_order/' . $order->id); ?>" class="text-order-link" target="_blank">Cetak struk</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
