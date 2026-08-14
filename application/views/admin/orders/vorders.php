<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-3 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_orders')?>" class="btn btn-outline-primary btn-sm"> 
                    <i class="fas fa-plus"></i> Tambah Order
                </a>
            </div> 

            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Transaksi</th>
                                <th>Tanggal</th>
                                <th>Customer</th>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Kombinasi Warna</th>
                                <th>Media Cetak</th>
                                <th>Jenis Kain</th> <!-- Diubah dari Bahan -->
                                <th>Warna</th>
                                <th>Desain</th>
                                <th>Detail Ukuran</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $no = 1;
                            $status_flow = array('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai');
                            foreach($orders as $o){ 
                                $ukuran_detail = array();
                                $current_status = !empty($o->status) ? $o->status : 'Menunggu Konfirmasi';
                                $current_status_index = array_search($current_status, $status_flow, TRUE);
                                $status_options = array($current_status);
                                $status_locked = ($current_status === 'Selesai' || $current_status === 'Batal');
                                $payment_status = !empty($o->payment_status) ? $o->payment_status : 'unpaid';
                                $payment_attempts = isset($o->payment_attempts) ? (int) $o->payment_attempts : 0;
                                $next_status = (!$status_locked && $current_status_index !== FALSE && isset($status_flow[$current_status_index + 1]))
                                    ? $status_flow[$current_status_index + 1]
                                    : NULL;
                                $can_advance = $next_status !== NULL;

                                if ($next_status === 'Proses' && $payment_status !== 'dp_paid') {
                                    $can_advance = FALSE;
                                }
                                if ($next_status === 'Pelunasan' && $payment_status !== 'dp_paid') {
                                    $can_advance = FALSE;
                                }
                                if ($next_status === 'Selesai' && $payment_status !== 'paid') {
                                    $can_advance = FALSE;
                                }
                                if ($can_advance) {
                                    $status_options[] = $next_status;
                                }
                                if (!$status_locked && $payment_attempts === 0 && !in_array('Batal', $status_options, TRUE)) {
                                    $status_options[] = 'Batal';
                                }

                                if (!empty($o->s)) { $ukuran_detail[] = 'S: ' . $o->s; }
                                if (!empty($o->m)) { $ukuran_detail[] = 'M: ' . $o->m; }
                                if (!empty($o->l)) { $ukuran_detail[] = 'L: ' . $o->l; }
                                if (!empty($o->xl)) { $ukuran_detail[] = 'XL: ' . $o->xl; }
                                if (!empty($o->size_2xl)) { $ukuran_detail[] = '2XL: ' . $o->size_2xl; }
                                if (!empty($o->size_3xl)) { $ukuran_detail[] = '3XL: ' . $o->size_3xl; }
                                if (!empty($o->size_4xl)) { $ukuran_detail[] = '4XL: ' . $o->size_4xl; }
                                if (!empty($o->size_5xl)) { $ukuran_detail[] = '5XL: ' . $o->size_5xl; }

                                $status_class_map = array(
                                    'Menunggu Konfirmasi' => 'status-confirm',
                                    'Menunggu DP' => 'status-payment',
                                    'Proses' => 'status-process',
                                    'Pelunasan' => 'status-ready',
                                    'Selesai' => 'status-done',
                                    'Batal' => 'status-cancel'
                                );
                                $status_class = isset($status_class_map[$current_status]) ? $status_class_map[$current_status] : 'status-default';
                                $payment_label_map = array(
                                    'unpaid' => 'Belum Bayar',
                                    'dp_pending' => 'Menunggu DP',
                                    'dp_paid' => 'DP Lunas',
                                    'final_pending' => 'Menunggu Pelunasan',
                                    'paid' => 'Lunas',
                                    'cancelled' => 'Dibatalkan'
                                );
                                $payment_label = isset($payment_label_map[$payment_status]) ? $payment_label_map[$payment_status] : $payment_status;
                            ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->no_transaksi) ? $o->no_transaksi : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo !empty($o->tanggal) ? date('d-m-Y', strtotime($o->tanggal)) : '-'; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars(!empty($o->nama_customer) ? $o->nama_customer : 'Customer', ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <?php if (!empty($o->kode_customer)): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($o->kode_customer, ENT_QUOTES, 'UTF-8'); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_produk) ? $o->nama_produk : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_varian) ? $o->nama_varian : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_kombinasi_warna) ? $o->nama_kombinasi_warna : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_media_cetak) ? $o->nama_media_cetak : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_kain) ? $o->nama_kain : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($o->nama_warna) ? $o->nama_warna : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (!empty($o->gambar)): ?>
                                        <div class="design-cell">
                                            <a href="<?php echo base_url('assets/uploads/' . $o->gambar); ?>" target="_blank" rel="noopener noreferrer">
                                                <img src="<?php echo base_url('assets/uploads/' . $o->gambar); ?>" alt="Desain Order" class="img-thumbnail design-thumb">
                                            </a>
                                            <a href="<?php echo site_url('dashboard_abidkonveksi/download_desain/' . $o->id_detail); ?>" class="btn btn-outline-primary btn-sm design-download-btn" title="Download desain">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo !empty($ukuran_detail) ? implode(', ', $ukuran_detail) : '-'; ?></td>
                                <td><?php echo isset($o->jumlah) ? (int) $o->jumlah : 1; ?></td>
                                <td><?php echo isset($o->total_harga) ? 'Rp ' . number_format((float) $o->total_harga, 0, ',', '.') : 'Rp 0'; ?></td>
                                <td>
                                    <span class="payment-status-badge payment-<?php echo htmlspecialchars($payment_status, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($payment_label, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                    <small class="payment-paid-amount">
                                        Terbayar: Rp <?php echo number_format(isset($o->paid_amount) ? (float) $o->paid_amount : 0, 0, ',', '.'); ?>
                                    </small>
                                </td>
                                <td>
                                    <select
                                        class="form-control form-control-sm js-order-status order-status-select <?php echo $status_class; ?>"
                                        data-order-id="<?php echo (int) $o->id; ?>"
                                        data-current-status="<?php echo htmlspecialchars($current_status, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-payment-status="<?php echo htmlspecialchars($payment_status, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-payment-attempts="<?php echo $payment_attempts; ?>"
                                        <?php echo $status_locked ? 'disabled' : ''; ?>
                                    >
                                        <?php foreach ($status_options as $status_option): ?>
                                            <option value="<?php echo htmlspecialchars($status_option, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $status_option === $current_status ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($status_option, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <button type="button"
                                       class="btn btn-info btn-sm receipt-preview-trigger"
                                       data-receipt-target="receipt-preview-<?php echo (int) $o->id; ?>">
                                       <i class="fas fa-print"></i>
                                    </button>

                                    <?php if (empty($o->price_locked_at) && $payment_status === 'unpaid'): ?>
                                        <a href="<?php echo site_url('dashboard_abidkonveksi/edit_orders/'.$o->id) ?>" class="btn btn-warning btn-sm" title="Edit order">
                                           <i class="fas fa-pencil"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($payment_attempts === 0): ?>
                                        <form action="<?php echo site_url('dashboard_abidkonveksi/hapus_orders/'.$o->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus order"><i class="fas fa-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                </div>             
            </div>
        </div>
    </div>
</main>

<style>
    .design-cell {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    .design-thumb {
        width: 70px;
        height: 70px;
        object-fit: cover;
    }

    .design-download-btn {
        width: 34px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .order-status-select {
        min-width: 178px;
        border: 0;
        border-radius: 999px;
        font-weight: 800;
        font-size: 12px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.18);
    }

    .order-status-select:disabled {
        opacity: 0.86;
    }

    .order-status-select.status-confirm {
        background: rgba(14, 165, 233, 0.14);
        color: #0369a1;
    }

    .order-status-select.status-payment {
        background: rgba(245, 158, 11, 0.18);
        color: #92400e;
    }

    .order-status-select.status-process {
        background: rgba(37, 99, 235, 0.14);
        color: #1d4ed8;
    }

    .order-status-select.status-ready {
        background: rgba(124, 58, 237, 0.14);
        color: #6d28d9;
    }

    .payment-status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #e2e8f0;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-dp_paid,
    .payment-paid { background: #dcfce7; color: #166534; }
    .payment-dp_pending,
    .payment-final_pending { background: #fef3c7; color: #92400e; }
    .payment-cancelled { background: #fee2e2; color: #991b1b; }

    .payment-paid-amount {
        display: block;
        margin-top: 5px;
        color: #64748b;
        white-space: nowrap;
    }

    .order-status-select.status-done {
        background: rgba(22, 163, 74, 0.15);
        color: #166534;
    }

    .order-status-select.status-cancel {
        background: rgba(220, 38, 38, 0.14);
        color: #991b1b;
    }

    .order-status-select.status-default {
        background: rgba(100, 116, 139, 0.14);
        color: #334155;
    }
</style>

<?php
    $receipt_orders = isset($orders) && is_array($orders) ? $orders : array();
    $this->load->view('customer/partials/receipt_preview', array('receipt_orders' => $receipt_orders));
?>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        var statusFlow = ['Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai'];
        var updateStatusUrl = '<?php echo site_url('dashboard_abidkonveksi/update_status_orders'); ?>';
        var csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
        var csrfHash = <?php echo json_encode($this->security->get_csrf_hash()); ?>;

        $('#dataTable').DataTable({
            "order": [[1, "desc"]], // kolom ke-1 = No Transaksi
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/Indonesian.json"
            }
        });

        function showStatusMessage(type, message) {
            var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            var alert = $('<div class="alert ' + alertClass + ' js-status-alert"></div>').text(message);

            $('.js-status-alert').remove();
            $('.card-body').first().prepend(alert);

            setTimeout(function() {
                alert.fadeOut(250, function() {
                    $(this).remove();
                });
            }, 3000);
        }

        function nextStatusOptions(status, paymentStatus, paymentAttempts) {
            var options = [status];
            var index = statusFlow.indexOf(status);

            if (status === 'Selesai' || status === 'Batal') {
                return options;
            }

            var nextStatus = index !== -1 ? statusFlow[index + 1] : null;
            var canAdvance = Boolean(nextStatus);

            if (nextStatus === 'Proses' || nextStatus === 'Pelunasan') {
                canAdvance = paymentStatus === 'dp_paid';
            }
            if (nextStatus === 'Selesai') {
                canAdvance = paymentStatus === 'paid';
            }
            if (canAdvance) {
                options.push(nextStatus);
            }

            if (Number(paymentAttempts || 0) === 0) {
                options.push('Batal');
            }
            return options;
        }

        function statusClass(status) {
            var map = {
                'Menunggu Konfirmasi': 'status-confirm',
                'Menunggu DP': 'status-payment',
                'Proses': 'status-process',
                'Pelunasan': 'status-ready',
                'Selesai': 'status-done',
                'Batal': 'status-cancel'
            };

            return map[status] || 'status-default';
        }

        function applyStatusColor(select, status) {
            select
                .removeClass('status-confirm status-payment status-process status-ready status-done status-cancel status-default')
                .addClass(statusClass(status));
        }

        function rebuildStatusSelect(select, status, paymentStatus) {
            paymentStatus = paymentStatus || select.data('payment-status') || 'unpaid';
            var options = nextStatusOptions(status, paymentStatus, select.data('payment-attempts'));

            select.empty();
            options.forEach(function(option) {
                select.append($('<option></option>').val(option).text(option));
            });

            select.val(status);
            select.data('current-status', status);
            select.attr('data-current-status', status);
            select.data('payment-status', paymentStatus);
            select.attr('data-payment-status', paymentStatus);
            select.prop('disabled', status === 'Selesai' || status === 'Batal');
            applyStatusColor(select, status);
        }

        $(document).on('change', '.js-order-status', function() {
            var select = $(this);
            var orderId = select.data('order-id');
            var previousStatus = select.data('current-status');
            var newStatus = select.val();

            select.prop('disabled', true);

            var requestData = {
                id: orderId,
                status: newStatus
            };
            requestData[csrfName] = csrfHash;

            $.ajax({
                url: updateStatusUrl,
                method: 'POST',
                dataType: 'json',
                data: requestData
            }).done(function(response) {
                if (response && response.success) {
                    rebuildStatusSelect(select, response.status, response.payment_status);
                    showStatusMessage('success', response.message || 'Status order sudah diperbarui.');
                    return;
                }

                rebuildStatusSelect(select, previousStatus);
                showStatusMessage('error', response && response.message ? response.message : 'Status belum berhasil diperbarui.');
            }).fail(function() {
                rebuildStatusSelect(select, previousStatus);
                showStatusMessage('error', 'Status belum berhasil diperbarui.');
            }).always(function() {
                if (select.val() !== 'Selesai' && select.val() !== 'Batal') {
                    select.prop('disabled', false);
                }
            });
        });
    });
</script>
