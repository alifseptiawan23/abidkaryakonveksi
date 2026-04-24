<section class="page-header-card">
    <div>
        <span class="section-kicker">Katalog</span>
        <h2>Pilih model yang paling cocok untuk kebutuhan produksi Anda.</h2>
        <p>Semua data di halaman ini diambil dari tabel produk. Meski produknya masih sedikit, tampilannya tetap rapi dan siap bertambah seiring data baru masuk.</p>
    </div>
    <div class="category-pills">
        <?php foreach ($categories as $category): ?>
            <span><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($products)): ?>
    <section class="catalog-grid catalog-grid-showcase">
        <?php foreach ($products as $product): ?>
            <article class="catalog-card catalog-card-showcase">
                <div class="catalog-image catalog-image-showcase">
                    <?php if (!empty($product->gambar)): ?>
                        <img src="<?php echo base_url('assets/uploads/' . $product->gambar); ?>" alt="<?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php else: ?>
                        <div class="catalog-placeholder"><i class="fas fa-shirt"></i></div>
                    <?php endif; ?>
                    <span class="catalog-badge"><?php echo !empty($product->nama_kategori) ? htmlspecialchars($product->nama_kategori, ENT_QUOTES, 'UTF-8') : 'Produk Custom'; ?></span>
                </div>
                <div class="catalog-body catalog-body-showcase">
                    <span class="catalog-label">Kode Produk <?php echo htmlspecialchars($product->kode_produk, ENT_QUOTES, 'UTF-8'); ?></span>
                    <h3><?php echo htmlspecialchars($product->nama_produk, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo !empty($product->deskripsi) ? htmlspecialchars($product->deskripsi, ENT_QUOTES, 'UTF-8') : 'Produk siap dikustom sesuai kebutuhan Anda.'; ?></p>
                    <div class="catalog-meta-line">
                        <span>Harga Mulai</span>
                        <strong>Rp <?php echo number_format((float) $product->harga, 0, ',', '.'); ?></strong>
                    </div>
                    <div class="catalog-actions catalog-actions-showcase">
                        <a href="<?php echo site_url('user/mulai_order/' . $product->id_produk); ?>" class="btn btn-light catalog-order-btn <?php echo empty($is_logged_in_customer) ? 'requires-login-order' : ''; ?>" data-login-message="Silakan login dulu untuk melanjutkan pemesanan produk ini. Setelah login, Anda bisa langsung isi form order." data-login-url="<?php echo site_url('auth?redirect=' . rawurlencode('user/order?produk=' . $product->id_produk)); ?>">Pesan Produk Ini</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Produk masih kosong</h3>
        <p>Begitu data produk ditambahkan ke tabel `produk`, katalog customer akan menampilkannya otomatis di halaman ini.</p>
    </section>
<?php endif; ?>
