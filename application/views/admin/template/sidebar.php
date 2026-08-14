<?php
$ci =& get_instance();
$segment2 = $ci->uri->segment(2);

$is_produk = in_array($segment2, array('tambah_produk', 'tambah_produk_baru', 'lihat_produk', 'edit_produk'));
$is_customer = in_array($segment2, array('tambah_customer', 'lihat_customer', 'edit_customer', 'update_customer', 'simpan_customer', 'hapus_customer'));
$is_orders = in_array($segment2, array('tambah_orders', 'lihat_orders', 'edit_orders', 'update_orders', 'simpan_orders', 'hapus_orders', 'cetak_orders'));
$is_jenis_kain = in_array($segment2, array('tambah_jenis_kain', 'lihat_jenis_kain', 'edit_jenis_kain', 'update_jenis_kain', 'simpan_jenis_kain', 'hapus_jenis_kain'));
$is_warna = in_array($segment2, array('tambah_warna', 'lihat_warna', 'edit_warna', 'update_warna', 'simpan_warna', 'hapus_warna'));
$is_varian = in_array($segment2, array('tambah_varian_baju', 'lihat_varian_baju', 'edit_varian_baju', 'update_varian_baju', 'simpan_varian_baju', 'hapus_varian_baju'));
$is_media = in_array($segment2, array('tambah_media_cetak', 'lihat_media_cetak', 'edit_media_cetak', 'update_media_cetak', 'simpan_media_cetak', 'hapus_media_cetak'));
$is_kombinasi_warna = in_array($segment2, array('tambah_kombinasi_warna', 'lihat_kombinasi_warna', 'edit_kombinasi_warna', 'update_kombinasi_warna', 'simpan_kombinasi_warna', 'hapus_kombinasi_warna'));
$is_report = in_array($segment2, array('report', 'cetak_report'));
$is_dashboard = empty($segment2) || $segment2 === 'index';
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <aside class="sb-sidenav admin-sidebar" id="sidenavAccordion">
            <div class="admin-sidebar-inner">
                <div class="sidebar-panel">
                    <div class="sidebar-intro">
                        <p class="sidebar-label">Menu Admin</p>
                        <h1>Lihat data produk, customer, dan pesanan dari satu tempat.</h1>
                    </div>

                    <nav class="sidebar-nav admin-sidebar-nav">
                        <a class="sidebar-link <?php echo $is_dashboard ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/index'); ?>">
                            <i class="fas fa-house"></i>
                            <span>Dashboard</span>
                        </a>

                        <div class="admin-nav-group">
                            <p class="admin-nav-heading">Transaksi</p>
                            <a class="sidebar-link <?php echo $is_produk ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk'); ?>">
                                <i class="fas fa-box-open"></i>
                                <span>Produk</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_customer ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_customer'); ?>">
                                <i class="fas fa-users"></i>
                                <span>Customer</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_orders ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders'); ?>">
                                <i class="fas fa-bag-shopping"></i>
                                <span>Orders</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_report ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/report'); ?>">
                                <i class="fas fa-chart-line"></i>
                                <span>Report</span>
                            </a>
                        </div>

                        <div class="admin-nav-group">
                            <p class="admin-nav-heading">Master Data</p>
                            <a class="sidebar-link <?php echo $is_jenis_kain ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_jenis_kain'); ?>">
                                <i class="fas fa-boxes-stacked"></i>
                                <span>Jenis Kain</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_warna ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_warna'); ?>">
                                <i class="fas fa-palette"></i>
                                <span>Warna</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_varian ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_varian_baju'); ?>">
                                <i class="fas fa-shirt"></i>
                                <span>Varian Baju</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_kombinasi_warna ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_kombinasi_warna'); ?>">
                                <i class="fas fa-fill-drip"></i>
                                <span>Kombinasi Warna</span>
                            </a>
                            <a class="sidebar-link <?php echo $is_media ? 'is-active' : ''; ?>" href="<?php echo site_url('dashboard_abidkonveksi/lihat_media_cetak'); ?>">
                                <i class="fas fa-print"></i>
                                <span>Media Cetak</span>
                            </a>
                        </div>
                    </nav>

                    <div class="sidebar-note admin-sidebar-note">
                        <p class="sidebar-label">Akses Cepat</p>
                        <p>Buka menu sesuai data yang ingin dicek atau diubah.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
