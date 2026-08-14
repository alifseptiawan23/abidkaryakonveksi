<?php
if (!function_exists('report_rupiah')) {
    function report_rupiah($value)
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}

if (!function_exists('report_date')) {
    function report_date($date)
    {
        return !empty($date) ? date('d-m-Y', strtotime($date)) : '-';
    }
}

$rows = is_array($result) ? $result : array();
$summary = is_object($result) ? $result : NULL;
?>
<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-3 mt-3 report-card">
            <div class="card-header">
                <div>
                    <h5 class="mb-1">Report</h5>
                    <small class="text-muted">Filter dan cetak laporan bisnis Abid Konveksi.</small>
                </div>
            </div>

            <div class="card-body">
                <form action="<?php echo site_url('dashboard_abidkonveksi/report'); ?>" method="get" class="report-filter-form">
                    <div class="report-filter-grid">
                        <div class="form-group">
                            <label>Jenis Report</label>
                            <select name="jenis_report" class="form-control">
                                <?php foreach ($report_types as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $report_type === $key ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Awal</label>
                            <input type="date" name="tanggal_awal" class="form-control" value="<?php echo htmlspecialchars($filters['tanggal_awal'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" class="form-control" value="<?php echo htmlspecialchars($filters['tanggal_akhir'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="form-group">
                            <label>Status Order</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <?php foreach ($status_options as $status): ?>
                                    <option value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $filters['status'] === $status ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Customer</label>
                            <select name="id_customer" class="form-control">
                                <option value="">Semua Customer</option>
                                <?php foreach ($customer_options as $customer): ?>
                                    <option value="<?php echo (int) $customer->id; ?>" <?php echo (string) $filters['id_customer'] === (string) $customer->id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($customer->nama_customer . ' - ' . $customer->kode_customer, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Produk</label>
                            <select name="id_produk" class="form-control">
                                <option value="">Semua Produk</option>
                                <?php foreach ($produk_options as $produk): ?>
                                    <option value="<?php echo (int) $produk->id_produk; ?>" <?php echo (string) $filters['id_produk'] === (string) $produk->id_produk ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($produk->nama_produk, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kain</label>
                            <select name="id_jenis_kain" class="form-control">
                                <option value="">Semua Jenis Kain</option>
                                <?php foreach ($jenis_kain_options as $jenis_kain): ?>
                                    <option value="<?php echo (int) $jenis_kain->id_jenis_kain; ?>" <?php echo (string) $filters['id_jenis_kain'] === (string) $jenis_kain->id_jenis_kain ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($jenis_kain->nama_kain, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Media Cetak</label>
                            <select name="id_media_cetak" class="form-control">
                                <option value="">Semua Media Cetak</option>
                                <?php foreach ($media_cetak_options as $media): ?>
                                    <option value="<?php echo (int) $media->id_media_cetak; ?>" <?php echo (string) $filters['id_media_cetak'] === (string) $media->id_media_cetak ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($media->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Varian</label>
                            <select name="id_varian" class="form-control">
                                <option value="">Semua Varian</option>
                                <?php foreach ($varian_options as $varian): ?>
                                    <option value="<?php echo (int) $varian->id_varian; ?>" <?php echo (string) $filters['id_varian'] === (string) $varian->id_varian ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($varian->nama_varian, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kombinasi Warna</label>
                            <select name="id_kombinasi_warna" class="form-control">
                                <option value="">Semua Kombinasi Warna</option>
                                <?php foreach ($kombinasi_warna_options as $kombinasi): ?>
                                    <option value="<?php echo (int) $kombinasi->id_kombinasi_warna; ?>" <?php echo (string) $filters['id_kombinasi_warna'] === (string) $kombinasi->id_kombinasi_warna ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kombinasi->nama_kombinasi_warna, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="report-actions">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-filter"></i> Tampilkan
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/report'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                        <a href="<?php echo $print_url; ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
                            <i class="fas fa-print"></i> Cetak Report
                        </a>
                    </div>
                </form>

                <div class="report-result-head">
                    <div>
                        <h5><?php echo htmlspecialchars($report_title, ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p>Periode <?php echo report_date($filters['tanggal_awal']); ?> sampai <?php echo report_date($filters['tanggal_akhir']); ?></p>
                    </div>
                </div>

                <?php $this->load->view('admin/report/_report_table', compact('report_type', 'rows', 'summary', 'totals')); ?>
            </div>
        </div>
    </div>
</main>

<style>
    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
    }

    .report-filter-form label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    .report-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: flex-end;
        margin-top: 14px;
    }

    .report-result-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 22px 0 12px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }

    .report-result-head h5,
    .report-result-head p {
        margin: 0;
    }

    .report-result-head p {
        color: #64748b;
        font-size: 13px;
    }

    .report-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .report-summary-item {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px;
        background: #fff;
    }

    .report-summary-item span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .report-summary-item strong {
        display: block;
        margin-top: 6px;
        color: #0f172a;
        font-size: 20px;
    }

    .report-table th,
    .report-table td {
        white-space: nowrap;
        vertical-align: middle;
    }

    .report-empty {
        padding: 24px;
        text-align: center;
        color: #64748b;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
    }

    .report-total-box {
        margin-top: 12px;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
    }

    @media (max-width: 1200px) {
        .report-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .report-filter-grid,
        .report-summary-grid {
            grid-template-columns: 1fr;
        }

        .report-actions {
            justify-content: stretch;
        }
    }
</style>
