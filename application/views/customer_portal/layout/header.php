<div class="customer-shell">
    <header class="customer-topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle-btn" type="button" id="sidebarToggleCustomer" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
            <a href="<?php echo site_url('user/dashboard'); ?>" class="brand-link">
                <img src="<?php echo base_url('assets/assets/img/logo%20abid%20karya%20warna%202.png'); ?>" alt="Logo Abid Karya" class="brand-mark">
                <span>
                    <strong>Abid Konveksi</strong>
                    <small>Portal Customer</small>
                </span>
            </a>
        </div>

        <div class="topbar-right">
            <?php if (!empty($is_logged_in_customer)): ?>
                <div class="account-pill">
                    <span class="account-dot"></span>
                    <span><?php echo htmlspecialchars(!empty($customer_name) ? $customer_name : 'Customer', ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-sm btn-outline-light topbar-action">Logout</a>
            <?php else: ?>
                <a href="<?php echo site_url('auth'); ?>" class="btn btn-sm btn-light topbar-action">Login</a>
                <a href="<?php echo site_url('auth/register'); ?>" class="btn btn-sm btn-warning topbar-action">Daftar</a>
            <?php endif; ?>
        </div>
    </header>
