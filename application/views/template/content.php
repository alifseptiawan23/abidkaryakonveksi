<?php
$summary_cards = array(
    array(
        'label' => 'Total Produk',
        'value' => number_format((int) $summary->total_produk, 0, ',', '.'),
        'description' => 'Produk aktif yang siap dipakai di katalog dan form order.',
        'icon' => 'fas fa-box-open',
        'tone' => 'deep'
    ),
    array(
        'label' => 'Total Customer',
        'value' => number_format((int) $summary->total_customer, 0, ',', '.'),
        'description' => 'Database customer yang sudah tersimpan di sistem.',
        'icon' => 'fas fa-users',
        'tone' => 'mid'
    ),
    array(
        'label' => 'Order Bulan Ini',
        'value' => number_format((int) $summary->order_bulan_ini, 0, ',', '.'),
        'description' => number_format((int) $summary->qty_bulan_ini, 0, ',', '.') . ' pcs masuk pada bulan berjalan.',
        'icon' => 'fas fa-bag-shopping',
        'tone' => 'soft'
    ),
    array(
        'label' => 'Order Selesai',
        'value' => number_format((int) $summary->order_selesai, 0, ',', '.'),
        'description' => 'Akumulasi order yang sudah berstatus selesai.',
        'icon' => 'fas fa-clipboard-check',
        'tone' => 'light'
    )
);

$spotlight_metrics = array(
    array(
        'label' => 'Order Aktif',
        'value' => number_format((int) $summary->order_aktif, 0, ',', '.'),
        'description' => 'Masih menunggu konfirmasi, pembayaran, atau sedang diproses produksi.',
        'icon' => 'fas fa-bolt',
        'accent' => ''
    ),
    array(
        'label' => 'Total Order',
        'value' => number_format((int) $summary->total_order, 0, ',', '.'),
        'description' => 'Semua order yang pernah tercatat di sistem admin.',
        'icon' => 'fas fa-layer-group',
        'accent' => ''
    ),
    array(
        'label' => 'Total Qty',
        'value' => number_format((int) $summary->total_qty, 0, ',', '.') . ' pcs',
        'description' => 'Akumulasi jumlah pesanan dari seluruh detail order yang tersimpan.',
        'icon' => 'fas fa-ruler-combined',
        'accent' => ''
    ),
    array(
        'label' => 'Order Batal',
        'value' => number_format((int) $summary->order_batal, 0, ',', '.'),
        'description' => 'Pantau untuk evaluasi penawaran dan follow up customer.',
        'icon' => 'fas fa-triangle-exclamation',
        'accent' => 'is-alert'
    )
);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 admin-dashboard-page">
            <section class="admin-dashboard-shell">
                <section class="admin-dashboard-hero admin-dashboard-hero-full">
                    <div class="admin-dashboard-hero-main">
                        <span class="admin-kicker">Dashboard Admin</span>
                        <h1>Panel operasional yang lebih ringkas untuk pantau order, customer, dan progres produksi.</h1>
                        <p>Semua data inti dirangkum di satu layar supaya admin bisa cepat lihat performa bulan ini, jumlah order aktif, dan order terbaru yang perlu ditindaklanjuti.</p>

                        <div class="admin-hero-meta">
                            <div class="admin-hero-meta-card">
                                <span>Periode Aktif</span>
                                <strong><?php echo date('F Y'); ?></strong>
                            </div>
                            <div class="admin-hero-meta-card">
                                <span>Order Aktif</span>
                                <strong><?php echo number_format((int) $summary->order_aktif, 0, ',', '.'); ?></strong>
                            </div>
                            <div class="admin-hero-meta-card">
                                <span>Total Qty</span>
                                <strong><?php echo number_format((int) $summary->total_qty, 0, ',', '.'); ?> pcs</strong>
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

                <section class="admin-dashboard-grid">
                    <div class="admin-dashboard-main-stack">
                        <div class="card admin-surface-card admin-chart-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Ringkasan Grafik</span>
                                        <h2>Penjualan dan order bulanan</h2>
                                    </div>
                                    <span class="admin-card-caption"><?php echo date('Y'); ?></span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="admin-chart-wrap">
                                    <canvas id="adminSalesChart"></canvas>
                                </div>
                                <p class="admin-chart-note mb-0">Grafik menampilkan total qty terjual per bulan dan jumlah order masuk selama tahun <?php echo date('Y'); ?>.</p>
                            </div>
                        </div>

                        <section class="card admin-surface-card admin-orders-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Order Terbaru</span>
                                        <h2>Daftar order yang baru masuk</h2>
                                    </div>
                                    <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders'); ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> Lihat Semua Order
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
                                                <th>Produk</th>
                                                <th>Spesifikasi</th>
                                                <th>Qty</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($dashboard_orders)): ?>
                                                <?php foreach ($dashboard_orders as $order): ?>
                                                    <?php
                                                    $spec = array();
                                                    if (!empty($order->nama_varian)) { $spec[] = $order->nama_varian; }
                                                    if (!empty($order->nama_kain)) { $spec[] = $order->nama_kain; }
                                                    if (!empty($order->nama_warna)) { $spec[] = $order->nama_warna; }

                                                    $status_class = 'bg-light text-dark';
                                                    if ($order->status === 'Selesai') {
                                                        $status_class = 'bg-success';
                                                    } elseif ($order->status === 'Batal') {
                                                        $status_class = 'bg-danger';
                                                    } elseif ($order->status === 'Proses') {
                                                        $status_class = 'bg-primary';
                                                    } elseif ($order->status === 'Menunggu Pembayaran') {
                                                        $status_class = 'bg-warning text-dark';
                                                    } elseif ($order->status === 'Menunggu Konfirmasi') {
                                                        $status_class = 'bg-info text-dark';
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <div class="admin-order-cell">
                                                                <strong><?php echo $order->no_transaksi; ?></strong>
                                                                <?php if (!empty($order->kode_customer)): ?>
                                                                    <small><?php echo $order->kode_customer; ?></small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                        <td><?php echo date('d M Y', strtotime($order->tanggal)); ?></td>
                                                        <td><?php echo !empty($order->nama_customer) ? $order->nama_customer : '-'; ?></td>
                                                        <td><?php echo !empty($order->nama_produk) ? $order->nama_produk : '-'; ?></td>
                                                        <td><?php echo !empty($spec) ? implode(' / ', $spec) : '-'; ?></td>
                                                        <td><?php echo number_format((int) $order->jumlah, 0, ',', '.'); ?> pcs</td>
                                                        <td><span class="badge <?php echo $status_class; ?>"><?php echo $order->status; ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">Belum ada order yang bisa ditampilkan.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="admin-dashboard-side-stack">
                        <div class="card admin-surface-card">
                            <div class="card-header">
                                <div class="admin-card-headline">
                                    <div>
                                        <span class="admin-panel-kicker">Sorotan Operasional</span>
                                        <h2>Status penting hari ini</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="admin-spotlight-grid">
                                    <?php foreach ($spotlight_metrics as $metric): ?>
                                        <article class="admin-spotlight-card <?php echo $metric['accent']; ?>">
                                            <div class="admin-spotlight-icon"><i class="<?php echo $metric['icon']; ?>"></i></div>
                                            <div>
                                                <span><?php echo $metric['label']; ?></span>
                                                <strong><?php echo $metric['value']; ?></strong>
                                                <p><?php echo $metric['description']; ?></p>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </section>
        </div>
    </main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('adminSalesChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($month_labels); ?>,
            datasets: [
                {
                    label: 'Qty Terjual (pcs)',
                    data: <?php echo json_encode($chart_qty_data); ?>,
                    backgroundColor: 'rgba(10, 65, 116, 0.72)',
                    borderColor: 'rgba(10, 65, 116, 1)',
                    borderWidth: 1,
                    borderRadius: 8,
                    yAxisID: 'yQty'
                },
                {
                    label: 'Jumlah Order',
                    data: <?php echo json_encode($chart_order_data); ?>,
                    type: 'line',
                    borderColor: 'rgba(123, 189, 232, 1)',
                    backgroundColor: 'rgba(123, 189, 232, 0.18)',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: false,
                    yAxisID: 'yOrder'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom'
            },
            scales: {
                yAxes: [
                    {
                        id: 'yQty',
                        position: 'left',
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        },
                        gridLines: {
                            color: 'rgba(0, 29, 57, 0.08)'
                        }
                    },
                    {
                        id: 'yOrder',
                        position: 'right',
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        },
                        gridLines: {
                            drawOnChartArea: false
                        }
                    }
                ],
                xAxes: [
                    {
                        gridLines: {
                            display: false
                        }
                    }
                ]
            }
        }
    });
});
</script>
