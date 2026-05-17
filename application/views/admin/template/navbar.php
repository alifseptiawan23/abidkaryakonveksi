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
                    <img src="<?php echo base_url('assets/assets/img/logo%20abid%20karya%20warna%202.png'); ?>" alt="Logo Abid Karya" class="brand-mark">
                    <span>
                        <strong>Abid Konveksi</strong>
                        <small>Dashboard Admin</small>
                    </span>
                </a>
            </div>

            <div class="topbar-right">
                <div class="account-pill">
                    <span class="account-dot"></span>
                    <span><?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-sm btn-outline-light topbar-action">Logout</a>
            </div>
        </nav>
