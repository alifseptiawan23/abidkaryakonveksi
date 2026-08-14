<div class="customer-shell">
    <header class="customer-topbar">
        <div class="topbar-left">
            <a href="<?php echo site_url('user/dashboard'); ?>" class="brand-link">
                <img src="<?php echo base_url('assets/img/brand/logo-abid-karya-warna-2.png'); ?>" alt="Logo Abid Karya" class="brand-mark">
                <span>
                    <strong>Abidkarya Konveksi</strong>
                    <small>Portal Customer</small>
                </span>
            </a>
        </div>

        <button class="customer-nav-toggle" type="button" id="customerNavToggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>

        <nav class="customer-navbar" id="customerNavbarMenu" aria-label="Menu customer">
            <a href="<?php echo site_url('user/dashboard'); ?>" class="customer-nav-link <?php echo (isset($current_page) && $current_page === 'dashboard') ? 'is-active' : ''; ?>">Beranda</a>
            <a href="<?php echo site_url('user/katalog'); ?>" class="customer-nav-link <?php echo (isset($current_page) && $current_page === 'katalog') ? 'is-active' : ''; ?>">Produk</a>
            <a href="<?php echo site_url('user/history'); ?>" class="customer-nav-link <?php echo (isset($current_page) && $current_page === 'history') ? 'is-active' : ''; ?>">Riwayat</a>
            <div class="nav-contact-menu" id="customerContactMenu">
                <button class="customer-nav-link nav-contact-toggle" type="button" id="customerContactToggle" aria-expanded="false" aria-haspopup="true">
                    <b>Kontak Kami</b>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="nav-contact-dropdown" aria-labelledby="customerContactToggle">
                    <a href="https://wa.me/62895428301018" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://instagram.com/abidkaryakonveksi" target="_blank" rel="noopener">
                        <i class="fab fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="mailto:halo@abidkonveksi.com">
                        <i class="fas fa-envelope"></i>
                        <span>Email</span>
                    </a>
                </div>
            </div>
        </nav>

        <div class="topbar-right">
            <?php if (!empty($is_logged_in_customer)): ?>
                <div class="account-menu" id="customerAccountMenu">
                    <button class="account-pill account-menu-toggle" type="button" id="customerAccountToggle" aria-expanded="false" aria-haspopup="true">
                        <span class="account-dot"></span>
                        <span><?php echo htmlspecialchars(!empty($customer_name) ? $customer_name : 'Customer', ENT_QUOTES, 'UTF-8'); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="account-dropdown" aria-labelledby="customerAccountToggle">
                        <a href="<?php echo site_url('user/profile'); ?>" class="<?php echo (isset($current_page) && $current_page === 'profile') ? 'is-active' : ''; ?>">
                            <i class="fas fa-user-pen"></i>
                            <span>Profil Saya</span>
                        </a>
                        <a href="<?php echo site_url('auth/logout'); ?>">
                            <i class="fas fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo site_url('auth'); ?>" class="btn btn-sm btn-light topbar-action">Login</a>
                <a href="<?php echo site_url('auth/register'); ?>" class="btn btn-sm btn-warning topbar-action">Daftar</a>
            <?php endif; ?>
        </div>
    </header>
