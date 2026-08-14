<?php
$summary_done = isset($summary->selesai) ? (int) $summary->selesai : 0;
$summary_cancel = isset($summary->batal) ? (int) $summary->batal : 0;
?>
<section class="page-header-card">
    <div>
        <span class="section-kicker">Riwayat Pesanan</span>
        <h2>Di halaman ini Anda bisa melihat riwayat pesanan dengan lebih mudah.</h2>
        <p>Gunakan halaman ini untuk mengecek pesanan yang pernah dibuat, melihat status terakhir, dan membuka kembali detail order saat ingin pesan ulang.</p>
    </div>
    <div class="header-stat-boxes">
        <div>
            <strong><?php echo $summary_done; ?></strong>
            <span>Selesai</span>
        </div>
        <div>
            <strong><?php echo $summary_cancel; ?></strong>
            <span>Dibatalkan</span>
        </div>
    </div>
</section>

<?php if (!empty($history_success)): ?>
    <div class="alert alert-success customer-inline-alert"><?php echo htmlspecialchars($history_success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>
<?php if (!empty($history_error)): ?>
    <div class="alert alert-danger customer-inline-alert"><?php echo htmlspecialchars($history_error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($is_logged_in_customer)): ?>
    <?php if (!empty($orders)): ?>
        <section class="history-grid">
            <?php foreach ($orders as $order): ?>
                <?php
                // Amounts are derived from the locked order total, never from browser input.
                $total_harga = (int) round((float) $order->total_harga);
                $nominal_dp = intdiv($total_harga, 2);
                $nominal_pelunasan = $total_harga - $nominal_dp;
                $payment_status = !empty($order->payment_status) ? $order->payment_status : 'unpaid';
                $payment_labels = array(
                    'unpaid' => 'Belum bayar',
                    'dp_pending' => 'Menunggu pembayaran DP',
                    'dp_paid' => 'DP sudah lunas',
                    'final_pending' => 'Menunggu pelunasan',
                    'paid' => 'Lunas',
                    'cancelled' => 'Pembayaran dibatalkan'
                );
                $payment_label = isset($payment_labels[$payment_status]) ? $payment_labels[$payment_status] : $payment_status;
                // Successful rows in order_payments are the source of truth.
                $paid_amount = isset($order->paid_amount) ? max(0, (int) $order->paid_amount) : 0;
                $remaining_amount = max(0, $total_harga - $paid_amount);
                $harga_lain_lain = isset($order->harga_lain_lain) ? max(0, (int) round((float) $order->harga_lain_lain)) : 0;
                $total_harga_lain_lain = $harga_lain_lain * max(0, (int) $order->jumlah);
                $can_pay_dp = $order->status === 'Menunggu DP'
                    && !empty($order->price_locked_at)
                    && in_array($payment_status, array('unpaid', 'dp_pending'), TRUE);
                $can_pay_final = $order->status === 'Pelunasan'
                    && in_array($payment_status, array('dp_paid', 'final_pending'), TRUE);
                $payment_button_label = '';
                if ($can_pay_dp) {
                    $payment_button_label = $payment_status === 'dp_pending'
                        ? 'Lanjutkan Pembayaran DP'
                        : 'Bayar DP 50%';
                } elseif ($can_pay_final) {
                    $payment_button_label = $payment_status === 'final_pending'
                        ? 'Lanjutkan Pelunasan'
                        : 'Bayar Pelunasan';
                }
                ?>
                <article class="history-card">
                    <div class="history-top">
                        <div>
                            <span class="history-code"><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></span>
                            <h3><?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></h3>
                        </div>
                        <span class="status-chip" data-order-status="<?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="history-meta">
                        <span><i class="fas fa-calendar-days"></i> <?php echo date('d M Y', strtotime($order->tanggal)); ?></span>
                        <span><i class="fas fa-box"></i> <?php echo (int) $order->jumlah; ?> pcs</span>
                        <span><i class="fas fa-money-bill-wave"></i> <?php echo isset($order->total_harga) ? 'Rp ' . number_format((float) $order->total_harga, 0, ',', '.') : 'Rp 0'; ?></span>
                        <span><i class="fas fa-palette"></i> <?php echo !empty($order->nama_warna) ? htmlspecialchars($order->nama_warna, ENT_QUOTES, 'UTF-8') : '-'; ?></span>
                    </div>

                    <div class="history-detail-grid">
                        <div>
                            <small>Varian</small>
                            <strong><?php echo !empty($order->nama_varian) ? htmlspecialchars($order->nama_varian, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                        <div>
                            <small>Media Cetak</small>
                            <strong><?php echo !empty($order->nama_media_cetak) ? htmlspecialchars($order->nama_media_cetak, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                        <div>
                            <small>Jenis Kain</small>
                            <strong><?php echo !empty($order->nama_kain) ? htmlspecialchars($order->nama_kain, ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
                        </div>
                    </div>

                    <?php if ($harga_lain_lain > 0 || !empty($order->keterangan_lain_lain)): ?>
                        <div class="history-extra-charge">
                            <div>
                                <small>Tambahan dari admin</small>
                                <strong><?php echo !empty($order->keterangan_lain_lain)
                                    ? htmlspecialchars($order->keterangan_lain_lain, ENT_QUOTES, 'UTF-8')
                                    : 'Biaya tambahan pesanan'; ?></strong>
                            </div>
                            <div class="history-extra-charge-amount">
                                <small>Rp <?php echo number_format($harga_lain_lain, 0, ',', '.'); ?> / pcs</small>
                                <strong>Total Rp <?php echo number_format($total_harga_lain_lain, 0, ',', '.'); ?></strong>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="payment-summary-card">
                        <div class="payment-summary-heading">
                            <div>
                                <small>Status pembayaran</small>
                                <strong><?php echo htmlspecialchars($payment_label, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <span class="payment-chip payment-<?php echo htmlspecialchars($payment_status, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($payment_label, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <div class="payment-amount-grid">
                            <div><small>Total harga terbaru</small><strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong></div>
                            <div><small>DP 50%</small><strong>Rp <?php echo number_format($nominal_dp, 0, ',', '.'); ?></strong></div>
                            <div><small>Terbayar</small><strong>Rp <?php echo number_format($paid_amount, 0, ',', '.'); ?></strong></div>
                            <div><small>Sisa tagihan</small><strong>Rp <?php echo number_format($remaining_amount, 0, ',', '.'); ?></strong></div>
                        </div>

                        <?php if ($payment_status === 'dp_paid' && $order->status !== 'Pelunasan'): ?>
                            <div class="payment-info-note">DP Lunas — pesanan sedang diproduksi.</div>
                        <?php elseif ($payment_status === 'paid'): ?>
                            <div class="payment-success-note">Pembayaran telah lunas. Terima kasih.</div>
                        <?php elseif ($order->status === 'Batal' || $payment_status === 'cancelled'): ?>
                            <div class="payment-cancel-note">Order dibatalkan dan tidak dapat dibayar.</div>
                        <?php endif; ?>

                        <div class="payment-message" aria-live="polite"></div>
                    </div>

                    <div class="history-actions">
                        <?php if ($can_pay_dp || $can_pay_final): ?>
                            <?php if (!empty($midtrans_configured)): ?>
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm history-action history-action--payment js-midtrans-pay"
                                    data-payment-url="<?php echo $can_pay_dp
                                        ? site_url('customer/payment/dp/' . (int) $order->id)
                                        : site_url('customer/payment/pelunasan/' . (int) $order->id); ?>"
                                    data-sync-url="<?php echo site_url('customer/payment/sinkronisasi/' . (int) $order->id); ?>"
                                    data-default-label="<?php echo htmlspecialchars($payment_button_label, ENT_QUOTES, 'UTF-8'); ?>"
                                >
                                    <i class="fas fa-qrcode"></i>
                                    <?php echo htmlspecialchars($payment_button_label, ENT_QUOTES, 'UTF-8'); ?>
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-secondary btn-sm history-action" disabled>Pembayaran Belum Tersedia</button>
                            <?php endif; ?>
                        <?php elseif ($order->status === 'Menunggu Konfirmasi'): ?>
                            <button type="button" class="btn btn-secondary btn-sm history-action" disabled>Menunggu Konfirmasi Admin</button>
                        <?php elseif ($order->status === 'Menunggu DP' && empty($order->price_locked_at)): ?>
                            <button type="button" class="btn btn-secondary btn-sm history-action" disabled>Menunggu Penguncian Harga</button>
                        <?php elseif ($payment_status === 'paid'): ?>
                            <span class="payment-action-paid"><i class="fas fa-circle-check"></i> Lunas</span>
                        <?php endif; ?>

                        <a href="<?php echo htmlspecialchars($order->whatsapp_url, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-success btn-sm history-action history-action--whatsapp"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i> Konsultasi WhatsApp
                        </a>

                        <button type="button" class="btn btn-outline-primary btn-sm history-action history-action--receipt receipt-preview-trigger" data-receipt-target="receipt-preview-<?php echo (int) $order->id; ?>">
                            <i class="fas fa-receipt" aria-hidden="true"></i> Preview Struk
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
        <?php
        $receipt_orders = $orders;
        $this->load->view('customer/partials/receipt_preview', array('receipt_orders' => $receipt_orders));
        ?>
    <?php else: ?>
        <section class="empty-state-card large">
            <h3>Riwayat pesanan masih kosong</h3>
            <p>Setelah Anda mengirim pesanan, daftar transaksi akan otomatis muncul di halaman ini.</p>
            <a href="<?php echo site_url('user/order'); ?>" class="btn btn-warning">Buka halaman pesanan</a>
        </section>
    <?php endif; ?>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Silakan login untuk melihat riwayat pesanan Anda</h3>
        <p>Riwayat pesanan hanya ditampilkan untuk akun yang sedang login agar data pesanan tetap aman dan tidak tercampur dengan milik orang lain.</p>
        <a href="<?php echo site_url('auth'); ?>" class="btn btn-dark">Login Sekarang</a>
    </section>
<?php endif; ?>

<?php $this->load->view('customer/partials/midtrans_payment_script'); ?>
