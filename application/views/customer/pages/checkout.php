<?php
$total = (int) round((float) $order->total_harga);
$dp = intdiv($total, 2);
$paid = isset($order->paid_amount) ? max(0, (int) $order->paid_amount) : 0;
$remaining = max(0, $total - $paid);
$payment_status = !empty($order->payment_status) ? $order->payment_status : 'unpaid';
$can_pay_dp = $order->status === 'Menunggu DP'
    && !empty($order->price_locked_at)
    && in_array($payment_status, array('unpaid', 'dp_pending'), TRUE);
?>

<section class="created-order-payment-card checkout-payment-page" aria-labelledby="checkout-order-number">
    <div class="created-payment-heading">
        <div>
            <span class="section-kicker">Pembayaran Pesanan</span>
            <h2 id="checkout-order-number"><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p>Gateway Midtrans dibuka otomatis. Pilih metode pembayaran yang Anda inginkan untuk membayar DP.</p>
        </div>
        <span class="status-chip" data-order-status="<?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="created-payment-amounts">
        <div class="payment-amount-tile"><small>Total harga pesanan</small><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></div>
        <div class="payment-amount-tile payment-amount-tile--dp"><small>DP 50% wajib dibayar</small><strong>Rp <?php echo number_format($dp, 0, ',', '.'); ?></strong></div>
        <div class="payment-amount-tile"><small>Sudah dibayar</small><strong>Rp <?php echo number_format($paid, 0, ',', '.'); ?></strong></div>
        <div class="payment-amount-tile"><small>Sisa tagihan</small><strong>Rp <?php echo number_format($remaining, 0, ',', '.'); ?></strong></div>
    </div>

    <div class="checkout-process-note">
        <i class="fas fa-circle-info" aria-hidden="true"></i>
        <span>Bayar DP 50% untuk melanjutkan pesanan ke tahap produksi.</span>
    </div>

    <div class="created-payment-gateway">
        <div class="payment-gateway-copy">
            <span class="payment-gateway-icon"><i class="fas fa-shield-halved" aria-hidden="true"></i></span>
            <div>
                <strong>Secure Payment by Midtrans</strong>
                <small>Jika jendela pembayaran tertutup, tekan tombol Buka Midtrans untuk melanjutkan.</small>
            </div>
        </div>
        <div class="created-payment-actions">
            <?php if ($can_pay_dp && !empty($midtrans_configured)): ?>
                <button
                    type="button"
                    class="btn btn-primary checkout-primary-action js-midtrans-pay"
                    data-payment-url="<?php echo site_url('customer/payment/dp/' . (int) $order->id); ?>"
                    data-sync-url="<?php echo site_url('customer/payment/sinkronisasi/' . (int) $order->id); ?>"
                    data-default-label="Buka Midtrans"
                    data-auto-open="1"
                ><i class="fas fa-qrcode"></i> Buka Midtrans</button>
            <?php else: ?>
                <button type="button" class="btn btn-secondary" disabled>Pembayaran Belum Tersedia</button>
            <?php endif; ?>

            <a href="<?php echo site_url('user/history'); ?>" class="btn btn-outline-primary checkout-secondary-action">Bayar Nanti</a>
        </div>
        <div class="payment-message" aria-live="polite"></div>
    </div>
</section>

<?php $this->load->view('customer/partials/midtrans_payment_script'); ?>
