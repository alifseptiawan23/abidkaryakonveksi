    <div class="customer-layout">
        <aside class="customer-sidebar" id="customerSidebar">
            <div class="sidebar-panel">
                <div class="sidebar-intro">
                    <p class="sidebar-label">Menu Customer</p>
                    <h1>Lihat produk, buat pesanan, dan cek riwayat dengan langkah yang lebih mudah dipahami.</h1>
                </div>

                <nav class="sidebar-nav">
                    <a href="<?php echo site_url('user/dashboard'); ?>" class="sidebar-link <?php echo (isset($current_page) && $current_page === 'dashboard') ? 'is-active' : ''; ?>">
                        <i class="fas fa-house"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="<?php echo site_url('user/katalog'); ?>" class="sidebar-link <?php echo (isset($current_page) && $current_page === 'katalog') ? 'is-active' : ''; ?>">
                        <i class="fas fa-shirt"></i>
                        <span>Lihat Produk</span>
                    </a>
                    <a href="<?php echo site_url('user/order'); ?>" class="sidebar-link <?php echo (isset($current_page) && $current_page === 'order') ? 'is-active' : ''; ?>">
                        <i class="fas fa-bag-shopping"></i>
                        <span>Buat Pesanan</span>
                    </a>
                    <a href="<?php echo site_url('user/history'); ?>" class="sidebar-link <?php echo (isset($current_page) && $current_page === 'history') ? 'is-active' : ''; ?>">
                        <i class="fas fa-clock-rotate-left"></i>
                        <span>Riwayat Pesanan</span>
                    </a>
                </nav>

                <div class="sidebar-social">
                    <a href="https://wa.me/62895428301018" target="_blank" rel="noopener" class="sidebar-social-link" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://instagram.com/abidkaryakonveksi" target="_blank" rel="noopener" class="sidebar-social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="mailto:halo@abidkonveksi.com" class="sidebar-social-link" aria-label="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </aside>

        <main class="customer-main">
            <div class="customer-content">
