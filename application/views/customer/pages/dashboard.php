<?php
$hero_image = base_url('assets/uploads/produk_1777109895.png');
?>

<section class="home-hero">
    <div class="home-hero-copy">
        <span class="eyebrow">PT. Abid Karya Konveksi</span>
        <h1>Pesan seragam atau produk dengan mudah dan praktis</h1>
        <p>Buat seragam dengan harga terjangkau dan kualitas premium</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-light btn-lg">Lihat Produk</a>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-outline-light btn-lg">Mulai Order</a>
        </div>
    </div>

    <div class="home-hero-photo">
        <img src="<?php echo $hero_image; ?>" alt="Produk Abid Karya Konveksi">
    </div>
</section>

<section class="home-section-grid">
    <article class="content-card home-info-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Mulai Dari Mana?</span>
                <h3>Alur pemesanan dibuat singkat supaya mudah diikuti</h3>
            </div>
        </div>

        <div class="home-step-list">
            <div class="home-step-item">
                <span>1</span>
                <div>
                    <h4>Pilih produk</h4>
                    <p>Buka katalog untuk melihat model dan contoh produk yang tersedia.</p>
                </div>
            </div>
            <div class="home-step-item">
                <span>2</span>
                <div>
                    <h4>Isi detail order</h4>
                    <p>Tentukan bahan, warna, ukuran, jumlah, media cetak, dan upload desain.</p>
                </div>
            </div>
            <div class="home-step-item">
                <span>3</span>
                <div>
                    <h4>Konfirmasi ke admin</h4>
                    <p>Setelah submit, pilih bayar sekarang atau nanti. Konsultasi WhatsApp tersedia pada menu Riwayat.</p>
                </div>
            </div>
        </div>

         <div class="section-heading">
            <div>
                <br><br>
                <span class="section-kicker">Siapkan Sebelum Order</span>
                <h3>Data ini membantu admin memproses pesanan lebih cepat</h3>
            </div>
        </div>

        <div class="home-check-list">
            <div><i class="fas fa-check"></i><span>Jenis produk dan varian yang diinginkan</span></div>
            <div><i class="fas fa-check"></i><span>Total jumlah pesanan dan rincian ukuran</span></div>
            <div><i class="fas fa-check"></i><span>Warna, jenis kain, dan media cetak</span></div>
            <div><i class="fas fa-check"></i><span>File desain, logo, atau contoh referensi</span></div>
        </div>
<Br><br>
         <div class="section-heading">
        <div>
            <span class="section-kicker">Sorotan Produk</span>
            <h3>Produk yang bisa langsung Anda lihat dan pesan</h3>
        </div>
        <a href="<?php echo site_url('user/katalog'); ?>">Lihat semua produk</a>
    
    </div>

    <div class="home-product-grid">
        <?php foreach ($hero_products as $product): ?>
            <article class="home-product-card">
                <div class="home-product-image">
                    <?php if (!empty($product->gambar)): ?>
                        <img src="<?php echo base_url('assets/uploads/' . $product->gambar); ?>" alt="<?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php else: ?>
                        <span><i class="fas fa-shirt"></i></span>
                    <?php endif; ?>
                </div>
                <div class="home-product-body">
                    <span>Produk custom</span>
                    <h4><?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?></h4>
                    <a href="<?php echo site_url('user/mulai_order/' . $product->id_produk); ?>" class="text-order-link <?php echo empty($is_logged_in_customer) ? 'requires-login-order' : ''; ?>" data-login-message="Silakan login terlebih dahulu agar Anda bisa melanjutkan pemesanan produk ini." data-login-url="<?php echo site_url('auth?redirect=' . rawurlencode('user/order?produk=' . $product->id_produk)); ?>">Pilih produk ini</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    </article>



<?php if (!empty($is_logged_in_customer)): ?>
    <section class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Pesanan Saya</span>
                <h3>Ringkasan pesanan terakhir Anda</h3>
            </div>
            <a href="<?php echo site_url('user/history'); ?>">Buka riwayat</a>
        </div>

        <?php if (!empty($customer_orders)): ?>
            <div class="order-quick-grid">
                <?php foreach ($customer_orders as $order): ?>
                    <article class="order-quick-card">
                        <div class="order-quick-top">
                            <strong><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span class="status-chip" data-order-status="<?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <h4><?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></h4>
                        <p><?php echo date('d M Y', strtotime($order->tanggal)); ?> | <?php echo (int) $order->jumlah; ?> pcs</p>
                        <button type="button" class="text-order-link receipt-preview-trigger" data-receipt-target="receipt-preview-<?php echo (int) $order->id; ?>">Preview struk</button>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state-card">
                <h3>Belum ada pesanan</h3>
                <p>Mulai pilih produk dan kirim pesanan pertama Anda melalui halaman order.</p>
                <a href="<?php echo site_url('user/order'); ?>" class="btn btn-primary">Mulai Order</a>
            </div>
        <?php endif; ?>
    </section>
    <?php
    $receipt_orders = $customer_orders;
    $this->load->view('customer/partials/receipt_preview', array('receipt_orders' => $receipt_orders));
    ?>
<?php endif; ?>
