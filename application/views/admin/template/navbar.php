<?php
$admin_name = 'Admin';
if ($this->session->userdata('nama')) {
    $admin_name = $this->session->userdata('nama');
} elseif ($this->session->userdata('username')) {
    $admin_name = $this->session->userdata('username');
}
?>
<body class="sb-nav-fixed admin-portal-body">
        <nav class="sb-topnav navbar navbar-expand admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle-btn" type="button" id="sidebarToggle" aria-label="Buka menu admin">
                    <i class="fas fa-bars"></i>
                </button>
                <a class="brand-link" href="<?php echo site_url('dashboard_abidkonveksi/index'); ?>">
                    <img src="<?php echo base_url('assets/img/brand/logo-abid-karya-warna-2.png'); ?>" alt="Logo Abid Karya" class="brand-mark">
                    <span>
                        <strong>Abid Konveksi</strong>
                        <small>Dashboard Admin</small>
                    </span>
                </a>
            </div>

            <div class="topbar-right">
                <div class="admin-notification" data-notification-root>
                    <button
                        type="button"
                        class="admin-notification-btn"
                        data-notification-toggle
                        data-notification-url="<?php echo site_url('dashboard_abidkonveksi/order_notifications'); ?>"
                        data-orders-url="<?php echo site_url('dashboard_abidkonveksi/lihat_orders'); ?>"
                        aria-label="Notifikasi order baru"
                        aria-expanded="false"
                    >
                        <i class="fas fa-bell"></i>
                        <span class="admin-notification-badge" data-notification-badge hidden>0</span>
                    </button>

                    <div class="admin-notification-menu" data-notification-menu hidden>
                        <div class="admin-notification-head">
                            <strong>Order Baru</strong>
                            <button type="button" data-notification-clear>Tandai dibaca</button>
                        </div>
                        <div class="admin-notification-list" data-notification-list>
                            <p class="admin-notification-empty">Belum ada order baru.</p>
                        </div>
                        <a class="admin-notification-link" href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders'); ?>">
                            Lihat semua order
                        </a>
                    </div>
                </div>

                <div class="account-pill">
                    <span class="account-dot"></span>
                    <span><?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-sm btn-outline-light topbar-action">Logout</a>
            </div>
        </nav>
