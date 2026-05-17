<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice <?php echo $invoice->no_transaksi; ?></title>
    <link href="<?php echo base_url('assets/css/styles.css'); ?>" rel="stylesheet" />
    <style>
        body {
            margin: 0;
            background: #eef2f7;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .print-toolbar {
            width: 100%;
            max-width: 960px;
            margin: 24px auto 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .invoice-sheet {
            width: 100%;
            max-width: 960px;
            margin: 16px auto 40px;
            background: #ffffff;
            padding: 32px 38px 40px;
            box-shadow: 0 18px 60px rgba(15, 23, 42, 0.12);
        }

        .invoice-header {
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 3px solid #263d7a;
            padding-bottom: 18px;
        }

        .brand-mark {
            width: 88px;
            height: 88px;
            border-radius: 24px;
            background: linear-gradient(145deg, #6fd3ff, #335bcb 65%, #1f2f73);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 1px;
            flex-shrink: 0;
        }

        .brand-block h1 {
            margin: 0;
            font-size: 22px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #1e2b62;
        }

        .brand-block p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #374151;
        }

        .invoice-title {
            text-align: center;
            margin: 28px 0 22px;
        }

        .invoice-title h2 {
            margin: 0;
            font-size: 34px;
            letter-spacing: 1px;
            color: #1e2b62;
            font-weight: 800;
        }

        .top-meta {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 18px;
            margin-bottom: 22px;
        }

        .meta-card {
            border: 1px solid #cbd5e1;
            padding: 14px 16px;
        }

        .meta-card h3 {
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 700;
            color: #1e2b62;
            text-transform: uppercase;
        }

        .meta-card p {
            margin: 4px 0;
            font-size: 14px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #94a3b8;
            padding: 10px 8px;
            font-size: 13px;
            vertical-align: top;
        }

        .invoice-table th {
            background: #edf3ff;
            text-align: center;
            color: #1e2b62;
            font-weight: 700;
        }

        .text-center {
            text-align: center;
        }

        .size-box {
            margin-top: 14px;
            border: 1px solid #cbd5e1;
            padding: 12px 14px;
            font-size: 13px;
        }

        .size-box strong {
            color: #1e2b62;
        }

        .invoice-footer {
            margin-top: 32px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 22px;
            align-items: end;
        }

        .payment-box h4,
        .signature-box h4 {
            margin: 0 0 10px;
            font-size: 16px;
            color: #1e2b62;
            font-weight: 800;
        }

        .payment-box p,
        .signature-box p {
            margin: 4px 0;
            font-size: 14px;
        }

        .payment-box .account {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .signature-box {
            text-align: center;
        }

        .stamp {
            width: 120px;
            height: 120px;
            margin: 10px auto 8px;
            border: 3px solid #3b82f6;
            color: #1e40af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            transform: rotate(-8deg);
        }

        .signature-name {
            margin-top: 8px;
            font-weight: 700;
        }

        @media print {
            body {
                background: #fff;
            }

            .print-toolbar {
                display: none !important;
            }

            .invoice-sheet {
                box-shadow: none;
                margin: 0 auto;
                max-width: none;
                padding: 20px 24px 28px;
            }
        }

        @media (max-width: 768px) {
            .invoice-sheet {
                padding: 22px 18px 28px;
            }

            .invoice-header,
            .top-meta,
            .invoice-footer {
                grid-template-columns: 1fr;
                display: grid;
            }

            .invoice-header {
                justify-items: start;
            }

            .invoice-title h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <button class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>

    <div class="invoice-sheet">
        <div class="invoice-header">
            <div class="brand-mark">AK</div>
            <div class="brand-block">
                <h1><?php echo $company['name']; ?></h1>
                <p><?php echo $company['address_1']; ?></p>
                <p><?php echo $company['address_2']; ?> | <?php echo $company['phone']; ?></p>
            </div>
        </div>

        <div class="invoice-title">
            <h2>INVOICE</h2>
        </div>

        <div class="top-meta">
            <div class="meta-card">
                <h3>Data Customer</h3>
                <p><strong><?php echo $invoice->nama_customer; ?></strong></p>
                <p>Kode Customer: <?php echo !empty($invoice->kode_customer) ? $invoice->kode_customer : '-'; ?></p>
                <p>Alamat: <?php echo !empty($invoice->alamat) ? $invoice->alamat : '-'; ?></p>
                <p>No. HP: <?php echo !empty($invoice->no_hp) ? $invoice->no_hp : '-'; ?></p>
            </div>

            <div class="meta-card">
                <h3>Info Invoice</h3>
                <p>No. Invoice: <strong><?php echo $invoice->no_transaksi; ?></strong></p>
                <p>Tanggal Order: <?php echo date('d F Y', strtotime($invoice->tanggal)); ?></p>
                <p>Status: <?php echo $invoice->status; ?></p>
                <p>Dicetak: <?php echo date('d F Y'); ?></p>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 52px;">No</th>
                    <th>Nama Produk</th>
                    <th>Jenis Kain</th>
                    <th>Warna</th>
                    <th>Varian</th>
                    <th>Media Cetak</th>
                    <th style="width: 70px;">Qty</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td><?php echo !empty($invoice->nama_produk) ? strtoupper($invoice->nama_produk) : '-'; ?></td>
                    <td><?php echo !empty($invoice->nama_kain) ? strtoupper($invoice->nama_kain) : '-'; ?></td>
                    <td><?php echo !empty($invoice->nama_warna) ? strtoupper($invoice->nama_warna) : '-'; ?></td>
                    <td><?php echo !empty($invoice->nama_varian) ? strtoupper($invoice->nama_varian) : '-'; ?></td>
                    <td><?php echo !empty($invoice->nama_media_cetak) ? strtoupper($invoice->nama_media_cetak) : '-'; ?></td>
                    <td class="text-center"><?php echo (int) $invoice->jumlah; ?></td>
                    <td>
                        <?php echo !empty($keterangan) ? implode('<br>', $keterangan) : '-'; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <?php if (!empty($invoice->gambar)): ?>
        <div class="size-box" style="margin-top: 18px;">
            <strong>Desain Baju:</strong>
            <div style="margin-top: 12px;">
                <img src="<?php echo base_url('assets/uploads/' . $invoice->gambar); ?>" alt="Desain Order" style="max-width: 260px; width: 100%; height: auto; border: 1px solid #cbd5e1; padding: 6px; background: #fff;">
            </div>
        </div>
        <?php endif; ?>

        <div class="size-box">
            <strong>Rincian Ukuran:</strong>
            <?php echo !empty($size_breakdown) ? implode(' | ', $size_breakdown) : 'Tidak ada rincian ukuran.'; ?>
        </div>

        <div class="invoice-footer">
            <div class="payment-box">
                <h4><?php echo $company['payment_title']; ?></h4>
                <p><?php echo $company['payment_method']; ?></p>
                <p><strong><?php echo $company['bank_name']; ?></strong></p>
                <p class="account"><?php echo $company['bank_account']; ?></p>
                <p><strong><?php echo $company['bank_holder']; ?></strong></p>
            </div>

            <div class="signature-box">
                <p><?php echo $company['city']; ?>, <?php echo date('d F Y'); ?></p>
                <p>Hormat Kami,</p>
                <div class="stamp">AK</div>
                <p class="signature-name"><?php echo $company['brand']; ?></p>
            </div>
        </div>
    </div>

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</body>
</html>
