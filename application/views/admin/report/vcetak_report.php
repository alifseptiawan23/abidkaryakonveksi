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
$filter_labels = array(
    'status' => 'Status',
    'id_customer' => 'Customer',
    'id_produk' => 'Produk',
    'id_jenis_kain' => 'Jenis Kain',
    'id_media_cetak' => 'Media Cetak',
    'id_varian' => 'Varian',
    'id_kombinasi_warna' => 'Kombinasi Warna'
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak <?php echo htmlspecialchars($report_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            background: #eef2f7;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .print-toolbar {
            width: min(100%, 1120px);
            margin: 18px auto 0;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .report-print-sheet {
            width: min(100%, 1120px);
            margin: 12px auto 28px;
            padding: 28px;
            background: #fff;
            box-shadow: 0 14px 44px rgba(15, 23, 42, 0.14);
        }

        .report-print-header {
            border-bottom: 2px solid #1e2b62;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .report-print-header h1 {
            margin: 0;
            color: #1e2b62;
            font-size: 20px;
            font-weight: 800;
        }

        .report-print-header p,
        .report-meta p {
            margin: 3px 0;
            color: #475569;
            font-size: 12px;
        }

        .report-title {
            margin: 16px 0 10px;
            font-size: 18px;
            font-weight: 800;
            color: #111827;
        }

        .report-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .report-summary-item {
            border: 1px solid #cbd5e1;
            padding: 10px;
        }

        .report-summary-item span {
            display: block;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
        }

        .report-summary-item strong {
            display: block;
            margin-top: 5px;
            font-size: 15px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #94a3b8;
            padding: 5px 6px;
            vertical-align: top;
            white-space: nowrap;
        }

        .report-table th {
            background: #edf3ff;
            color: #1e2b62;
        }

        .report-empty,
        .report-total-box {
            border: 1px solid #cbd5e1;
            padding: 10px;
            margin-top: 10px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                background: #fff !important;
            }

            .print-toolbar {
                display: none !important;
            }

            .report-print-sheet {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .report-table {
                font-size: 9px;
            }

            .report-table th,
            .report-table td {
                padding: 3px 4px;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Cetak</button>
    </div>

    <main class="report-print-sheet">
        <header class="report-print-header">
            <h1>PT. Abid Karya Konveksi</h1>
            <p>KONVEKSI SERAGAM SABLON & BORDIR</p>
            <p>Perum Mutiara Gading Timur Jl. Kenari Raya Blok Q2 No.5, Mustikajaya Kota Bekasi</p>
        </header>

        <section class="report-meta">
            <h2 class="report-title"><?php echo htmlspecialchars($report_title, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p>Periode: <?php echo report_date($filters['tanggal_awal']); ?> sampai <?php echo report_date($filters['tanggal_akhir']); ?></p>
            <p>Dicetak: <?php echo date('d-m-Y H:i'); ?></p>
            <p>
                Filter:
                <?php
                    $active_filters = array();
                    foreach ($filter_labels as $key => $label) {
                        if (!empty($filters[$key])) {
                            $active_filters[] = $label . ' aktif';
                        }
                    }
                    echo !empty($active_filters) ? htmlspecialchars(implode(', ', $active_filters), ENT_QUOTES, 'UTF-8') : 'Semua data';
                ?>
            </p>
        </section>

        <?php $this->load->view('admin/report/_report_table', compact('report_type', 'rows', 'summary', 'totals')); ?>
    </main>
</body>
</html>
