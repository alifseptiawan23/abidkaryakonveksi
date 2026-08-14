<?php
$status_labels = array('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai', 'Batal');
$status_map = array();
foreach ($status_breakdown as $status_item) {
    $status_map[$status_item->status] = (int) $status_item->total;
}

$status_chart_data = array();
foreach ($status_labels as $status_label) {
    $status_chart_data[] = isset($status_map[$status_label]) ? $status_map[$status_label] : 0;
}

$primary_fabric = !empty($fabric_recommendations) ? $fabric_recommendations[0] : NULL;
$active_qty = 0;
foreach ($fabric_recommendations as $fabric) {
    $active_qty += (int) $fabric->qty_aktif;
}

$summary_cards = array(
    array(
        'label' => 'Order Aktif',
        'value' => number_format((int) $summary->order_aktif, 0, ',', '.'),
        'description' => 'Pesanan yang masih perlu ditindak.',
        'icon' => 'fas fa-list-check',
        'tone' => 'deep'
    ),
    array(
        'label' => 'Qty Aktif',
        'value' => number_format($active_qty, 0, ',', '.') . ' pcs',
        'description' => 'Estimasi beban produksi berjalan.',
        'icon' => 'fas fa-shirt',
        'tone' => 'mid'
    ),
    array(
        'label' => 'Order Bulan Ini',
        'value' => number_format((int) $summary->order_bulan_ini, 0, ',', '.'),
        'description' => number_format((int) $summary->qty_bulan_ini, 0, ',', '.') . ' pcs masuk bulan ini.',
        'icon' => 'fas fa-calendar-days',
        'tone' => 'soft'
    ),
    array(
        'label' => 'Kain Prioritas',
        'value' => $primary_fabric ? $primary_fabric->nama_kain : '-',
        'description' => $primary_fabric ? number_format((int) $primary_fabric->estimasi_minggu_depan, 0, ',', '.') . ' pcs estimasi minggu depan.' : 'Belum ada data order.',
        'icon' => 'fas fa-boxes-stacked',
        'tone' => 'light'
    )
);
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 admin-dashboard-page decision-dashboard">
            <section class="admin-dashboard-shell">
                <section class="admin-dashboard-hero admin-dashboard-hero-full decision-hero">
                    <div class="admin-dashboard-hero-main">
                        <span class="admin-kicker">Dashboard Keputusan</span>
                        <h1>Prioritas produksi dan pembelian bahan</h1>
                        <p>Ringkasan ini membantu owner melihat kain yang perlu dibeli, warna yang paling dicari, dan order yang harus segera ditindak.</p>

                        <div class="admin-hero-meta">
                            <div class="admin-hero-meta-card">
                                <span>Periode</span>
                                <strong><?php echo date('d M Y'); ?></strong>
                            </div>
                            <div class="admin-hero-meta-card">
                                <span>Fokus Minggu Ini</span>
                                <strong><?php echo $primary_fabric ? $primary_fabric->nama_kain : 'Belum ada'; ?></strong>
                            </div>
                            <div class="admin-hero-meta-card">
                                <span>Perlu Konfirmasi</span>
                                <strong><?php echo number_format(isset($status_map['Menunggu Konfirmasi']) ? $status_map['Menunggu Konfirmasi'] : 0, 0, ',', '.'); ?> order</strong>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="admin-stat-grid admin-stat-grid-refresh">
                    <?php foreach ($summary_cards as $card): ?>
                        <article class="admin-stat-card tone-<?php echo $card['tone']; ?>">
                            <div class="admin-stat-icon"><i class="<?php echo $card['icon']; ?>"></i></div>
                            <div>
                                <span><?php echo $card['label']; ?></span>
                                <strong><?php echo $card['value']; ?></strong>
                                <p><?php echo $card['description']; ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>

                <section class="admin-dashboard-grid decision-dashboard-grid">
                    <div class="admin-dashboard-main-stack">
                        <section class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Rekomendasi Pembelian</span>
                                        <h2>Kain yang perlu disiapkan minggu depan</h2>
                                    </div>
                                    <span class="admin-card-caption">Order aktif + histori 28 hari</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table admin-dashboard-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Jenis Kain</th>
                                                <th>Order Aktif</th>
                                                <th>Qty Aktif</th>
                                                <th>7 Hari</th>
                                                <th>Rata-rata</th>
                                                <th>Estimasi</th>
                                                <th>Keputusan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($fabric_recommendations)): ?>
                                                <?php foreach ($fabric_recommendations as $fabric): ?>
                                                    <tr>
                                                        <td><strong><?php echo $fabric->nama_kain; ?></strong></td>
                                                        <td><?php echo number_format((int) $fabric->order_aktif, 0, ',', '.'); ?> order</td>
                                                        <td><?php echo number_format((int) $fabric->qty_aktif, 0, ',', '.'); ?> pcs</td>
                                                        <td><?php echo number_format((int) $fabric->qty_7_hari, 0, ',', '.'); ?> pcs</td>
                                                        <td><?php echo number_format((int) $fabric->rata_mingguan, 0, ',', '.'); ?> pcs</td>
                                                        <td><strong><?php echo number_format((int) $fabric->estimasi_minggu_depan, 0, ',', '.'); ?> pcs</strong></td>
                                                        <td><span class="decision-badge is-<?php echo $fabric->tone; ?>"><?php echo $fabric->rekomendasi; ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">Belum ada data kain dari order.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>

                        <section class="card admin-surface-card admin-chart-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Tren Permintaan</span>
                                        <h2>Order dan qty sepanjang tahun</h2>
                                    </div>
                                    <span class="admin-card-caption"><?php echo date('Y'); ?></span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="admin-chart-wrap">
                                    <canvas id="adminSalesChart"></canvas>
                                </div>
                            </div>
                        </section>

                        <section class="card admin-surface-card admin-orders-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Order Perlu Aksi</span>
                                        <h2>Pesanan aktif yang perlu dipantau</h2>
                                    </div>
                                    <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders'); ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> Lihat Order
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table admin-dashboard-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>No Transaksi</th>
                                                <th>Tanggal</th>
                                                <th>Customer</th>
                                                <th>Kebutuhan</th>
                                                <th>Qty</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($attention_orders)): ?>
                                                <?php foreach ($attention_orders as $order): ?>
                                                    <tr>
                                                        <td><strong><?php echo $order->no_transaksi; ?></strong></td>
                                                        <td><?php echo date('d M Y', strtotime($order->tanggal)); ?></td>
                                                        <td><?php echo !empty($order->nama_customer) ? $order->nama_customer : '-'; ?></td>
                                                        <td><?php echo trim(($order->nama_produk ?: '-') . ' / ' . ($order->nama_kain ?: '-') . ' / ' . ($order->nama_warna ?: '-')); ?></td>
                                                        <td><?php echo number_format((int) $order->jumlah, 0, ',', '.'); ?> pcs</td>
                                                        <td><span class="decision-status admin-status-badge" data-order-status="<?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada order aktif yang perlu ditindak.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="admin-dashboard-side-stack">
                        <section class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Estimasi Kain</span>
                                        <h2>Prioritas pcs minggu depan</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="decision-chart-small">
                                    <canvas id="fabricNeedChart"></canvas>
                                </div>
                            </div>
                        </section>

                        <section class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Status Order</span>
                                        <h2>Distribusi pekerjaan</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="decision-chart-small">
                                    <canvas id="statusChart"></canvas>
                                </div>
                                <div class="decision-status-list">
                                    <?php foreach ($status_labels as $label): ?>
                                        <div>
                                            <span><?php echo $label; ?></span>
                                            <strong><?php echo number_format(isset($status_map[$label]) ? $status_map[$label] : 0, 0, ',', '.'); ?></strong>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>

                        <section class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Warna Prioritas</span>
                                        <h2>Warna kain teratas 28 hari</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="decision-list">
                                    <?php if (!empty($top_fabric_colors)): ?>
                                        <?php foreach ($top_fabric_colors as $color): ?>
                                            <article class="decision-list-item">
                                                <span class="decision-swatch" style="--swatch-color: <?php echo htmlspecialchars(!empty($color->hex_color) ? $color->hex_color : '#D1D5DB', ENT_QUOTES, 'UTF-8'); ?>;"></span>
                                                <div>
                                                    <strong><?php echo $color->nama_warna; ?></strong>
                                                    <small><?php echo $color->nama_kain; ?> · <?php echo number_format((int) $color->total_qty, 0, ',', '.'); ?> pcs</small>
                                                </div>
                                            </article>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">Belum ada warna yang bisa dianalisis.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>

                        <section class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Produk Penggerak</span>
                                        <h2>Produk terlaris 28 hari</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="decision-list">
                                    <?php if (!empty($top_products)): ?>
                                        <?php foreach ($top_products as $product): ?>
                                            <article class="decision-rank-item">
                                                <div>
                                                    <strong><?php echo $product->nama_produk; ?></strong>
                                                    <small><?php echo number_format((int) $product->total_order, 0, ',', '.'); ?> order</small>
                                                </div>
                                                <span><?php echo number_format((int) $product->total_qty, 0, ',', '.'); ?> pcs</span>
                                            </article>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">Belum ada produk teratas.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>
            </section>
        </div>
    </main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        return;
    }

    var salesCanvas = document.getElementById('adminSalesChart');
    if (salesCanvas) {
        new Chart(salesCanvas, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($month_labels); ?>,
                datasets: [
                    {
                        label: 'Qty (pcs)',
                        data: <?php echo json_encode($chart_qty_data); ?>,
                        backgroundColor: 'rgba(14, 116, 144, 0.72)',
                        borderColor: 'rgba(14, 116, 144, 1)',
                        borderWidth: 1,
                        yAxisID: 'yQty'
                    },
                    {
                        label: 'Order',
                        data: <?php echo json_encode($chart_order_data); ?>,
                        type: 'line',
                        borderColor: 'rgba(245, 158, 11, 1)',
                        backgroundColor: 'rgba(245, 158, 11, 0.16)',
                        borderWidth: 3,
                        fill: false,
                        yAxisID: 'yOrder'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { position: 'bottom' },
                scales: {
                    yAxes: [
                        { id: 'yQty', position: 'left', ticks: { beginAtZero: true, precision: 0 } },
                        { id: 'yOrder', position: 'right', ticks: { beginAtZero: true, precision: 0 }, gridLines: { drawOnChartArea: false } }
                    ],
                    xAxes: [{ gridLines: { display: false } }]
                }
            }
        });
    }

    var fabricCanvas = document.getElementById('fabricNeedChart');
    if (fabricCanvas) {
        new Chart(fabricCanvas, {
            type: 'horizontalBar',
            data: {
                labels: <?php echo json_encode($fabric_chart_labels); ?>,
                datasets: [{
                    label: 'Estimasi pcs',
                    data: <?php echo json_encode($fabric_chart_data); ?>,
                    backgroundColor: 'rgba(22, 163, 74, 0.72)',
                    borderColor: 'rgba(22, 163, 74, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    xAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
                    yAxes: [{ gridLines: { display: false } }]
                }
            }
        });
    }

    var statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($status_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($status_chart_data); ?>,
                    backgroundColor: ['#0ea5e9', '#f59e0b', '#2563eb', '#16a34a', '#dc2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                cutoutPercentage: 68
            }
        });
    }
});
</script>
