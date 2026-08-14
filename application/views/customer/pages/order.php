<?php
$summary_active = isset($summary->aktif) ? (int) $summary->aktif : 0;
$summary_total = isset($summary->total_orders) ? (int) $summary->total_orders : 0;
$order_old = isset($order_old) && is_array($order_old) ? $order_old : array();
$selected_product_id = !empty($order_old['id_produk']) ? (int) $order_old['id_produk'] : (!empty($selected_product->id_produk) ? (int) $selected_product->id_produk : 0);
$selected_varian_id = !empty($order_old['id_varian']) ? (int) $order_old['id_varian'] : 0;
$selected_kombinasi_warna_id = !empty($order_old['id_kombinasi_warna']) ? (int) $order_old['id_kombinasi_warna'] : 0;
$selected_kain_id = !empty($order_old['id_jenis_kain']) ? (int) $order_old['id_jenis_kain'] : 0;
$selected_warna_id = !empty($order_old['id_warna']) ? (int) $order_old['id_warna'] : 0;
$selected_media_cetak_id = !empty($order_old['id_media_cetak']) ? (int) $order_old['id_media_cetak'] : 0;
?>

<section class="page-header-card accent">
    <div>
        <span class="section-kicker">Order Customer</span>
        <h2>Halaman ini digunakan untuk membuat pesanan dengan langkah yang jelas dan berurutan.</h2>
        <p>Anda bisa membaca alurnya lebih dulu. Saat sudah siap memesan, pilih produk, isi detail pesanan, lalu kirim data order. Minimal <?php echo (int) $minimum_order_qty; ?> pcs dan maksimal <?php echo (int) $maximum_order_qty; ?> pcs.</p>
    </div>
    <div class="header-stat-boxes">
        <div>
            <strong><?php echo $summary_total; ?></strong>
            <span>Total pesanan</span>
        </div>
        <div>
            <strong><?php echo $summary_active; ?></strong>
            <span>Masih aktif</span>
        </div>
    </div>
</section>

<?php if (!empty($selected_product)): ?>
    <section class="content-card selected-product-highlight">
        <div class="selected-product-media">
            <?php if (!empty($selected_product->gambar)): ?>
                <img src="<?php echo base_url('assets/uploads/' . $selected_product->gambar); ?>" alt="<?php echo htmlspecialchars($selected_product->nama_produk, ENT_QUOTES, 'UTF-8'); ?>">
            <?php else: ?>
                <div class="catalog-placeholder"><i class="fas fa-shirt"></i></div>
            <?php endif; ?>
        </div>
        <div class="selected-product-copy">
            <span class="section-kicker">Produk Dipilih</span>
            <h3><?php echo htmlspecialchars($selected_product->nama_produk, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo !empty($selected_product->deskripsi) ? htmlspecialchars($selected_product->deskripsi, ENT_QUOTES, 'UTF-8') : 'Produk ini dapat disesuaikan dengan kebutuhan pesanan Anda.'; ?></p>
            <div class="selected-product-meta">
                <span>Produk custom</span>
                <strong>Rp <?php echo number_format((float) $selected_product->harga, 0, ',', '.'); ?></strong>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($is_logged_in_customer) && empty($profile_complete)): ?>
    <section class="empty-state-card large">
        <h3>Lengkapi profil sebelum membuat pesanan</h3>
        <p>Nama lengkap, alamat, dan No WhatsApp wajib diisi agar admin bisa memproses pesanan dan membuat invoice dengan benar.</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('user/profile?redirect=' . rawurlencode(!empty($selected_product_id) ? 'user/order?produk=' . $selected_product_id : 'user/order')); ?>" class="btn btn-dark">Lengkapi Profil</a>
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-outline-dark">Lihat Produk</a>
        </div>
    </section>
<?php elseif (!empty($is_logged_in_customer)): ?>
    <?php if (!empty($created_order)): ?>
        <?php
        $created_total = (int) round((float) $created_order->total_harga);
        $created_dp = intdiv($created_total, 2);
        $created_final = $created_total - $created_dp;
        $created_payment_status = !empty($created_order->payment_status) ? $created_order->payment_status : 'unpaid';
        $created_payment_labels = array(
            'unpaid' => 'Belum Bayar',
            'dp_pending' => 'Menunggu Pembayaran DP',
            'dp_paid' => 'DP Lunas',
            'final_pending' => 'Menunggu Pelunasan',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan'
        );
        $created_payment_label = isset($created_payment_labels[$created_payment_status])
            ? $created_payment_labels[$created_payment_status]
            : $created_payment_status;
        $created_paid = isset($created_order->paid_amount) ? max(0, (int) $created_order->paid_amount) : 0;
        $created_remaining = max(0, $created_total - $created_paid);
        $created_can_pay_dp = $created_order->status === 'Menunggu DP'
            && !empty($created_order->price_locked_at)
            && in_array($created_payment_status, array('unpaid', 'dp_pending'), TRUE);
        ?>
        <section class="created-order-payment-card">
            <?php if (!empty($order_success)): ?>
                <div class="alert alert-success customer-inline-alert"><?php echo htmlspecialchars($order_success, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <div class="created-payment-heading">
                <div>
                    <span class="section-kicker">Pesanan Berhasil Dibuat</span>
                    <h2><?php echo htmlspecialchars($created_order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p>Checkout DP Midtrans akan dibuka otomatis. Jika popup tertutup, gunakan tombol Bayar Sekarang.</p>
                </div>
                <div class="created-payment-statuses">
                    <span class="status-chip" data-order-status="<?php echo htmlspecialchars($created_order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($created_order->status, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="payment-chip payment-<?php echo htmlspecialchars($created_payment_status, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($created_payment_label, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
            </div>

            <div class="created-payment-amounts">
                <div><small>Total order</small><strong>Rp <?php echo number_format($created_total, 0, ',', '.'); ?></strong></div>
                <div><small>DP 50%</small><strong>Rp <?php echo number_format($created_dp, 0, ',', '.'); ?></strong></div>
                <div><small>Pelunasan</small><strong>Rp <?php echo number_format($created_final, 0, ',', '.'); ?></strong></div>
                <div><small>Sisa tagihan</small><strong>Rp <?php echo number_format($created_remaining, 0, ',', '.'); ?></strong></div>
            </div>

            <div class="created-payment-gateway">
                <div>
                    <span><i class="fas fa-shield-halved"></i> Pembayaran Midtrans</span>
                    <small>Virtual Account bank, QRIS, dan metode aktif lainnya akan tampil melalui Snap.</small>
                </div>
                <div class="created-payment-actions">
                    <?php if ($created_can_pay_dp && !empty($midtrans_configured)): ?>
                        <?php $created_button_label = $created_payment_status === 'dp_pending' ? 'Lanjutkan Pembayaran DP' : 'Bayar Sekarang'; ?>
                        <button
                            type="button"
                            class="btn btn-primary js-midtrans-pay"
                            data-payment-url="<?php echo site_url('customer/payment/dp/' . (int) $created_order->id); ?>"
                            data-sync-url="<?php echo site_url('customer/payment/sinkronisasi/' . (int) $created_order->id); ?>"
                            data-default-label="<?php echo htmlspecialchars($created_button_label, ENT_QUOTES, 'UTF-8'); ?>"
                            data-auto-open="1"
                        ><i class="fas fa-qrcode"></i> <?php echo htmlspecialchars($created_button_label, ENT_QUOTES, 'UTF-8'); ?></button>
                    <?php elseif ($created_order->status === 'Menunggu Konfirmasi'): ?>
                        <button type="button" class="btn btn-secondary" disabled>Menunggu Konfirmasi Admin</button>
                    <?php elseif ($created_can_pay_dp): ?>
                        <button type="button" class="btn btn-secondary" disabled>Pembayaran Belum Tersedia</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled><?php echo htmlspecialchars($created_payment_label, ENT_QUOTES, 'UTF-8'); ?></button>
                    <?php endif; ?>

                    <a href="<?php echo site_url('user/history'); ?>" class="btn btn-outline-primary">Bayar Nanti</a>
                </div>
                <div class="payment-message" aria-live="polite"></div>
            </div>
        </section>
    <?php else: ?>
    <section class="customer-order-form-card">
        <div class="customer-order-form-head">
            <h2>Form Pesanan</h2>
            <p>Silakan isi data pesanan Anda dengan lengkap. Minimal <?php echo (int) $minimum_order_qty; ?> pcs dan maksimal <?php echo (int) $maximum_order_qty; ?> pcs.</p>
        </div>

        <?php if (!empty($order_error)): ?>
            <div class="alert alert-danger customer-inline-alert"><?php echo htmlspecialchars($order_error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if (!empty($order_success)): ?>
            <div class="alert alert-success customer-inline-alert"><?php echo htmlspecialchars($order_success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="<?php echo site_url('customer/order/kirim'); ?>" method="post" enctype="multipart/form-data" id="customer-order-form">
            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
            <div class="customer-order-grid">
                <div class="customer-field">
                    <label for="id_produk">Produk</label>
                    <select name="id_produk" id="id_produk" class="customer-select" required>
                        <option value="">Pilih Produk</option>
                        <?php foreach ($produk as $p): ?>
                            <option value="<?php echo $p->id_produk; ?>" data-price="<?php echo (int) round((float) $p->harga); ?>" <?php echo $selected_product_id === (int) $p->id_produk ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="product-category-note">Pilih produk terlebih dahulu agar pilihan detail pesanan menyesuaikan jenis produk.</small>
                </div>

                <div class="customer-field">
                    <label for="id_varian">Varian Baju</label>
                    <select name="id_varian" id="id_varian" class="customer-select" data-label="Varian" required>
                        <option value="">Pilih Varian</option>
                        <?php foreach ($varian as $v): ?>
                            <option value="<?php echo $v->id_varian; ?>" data-price="<?php echo (int) round((float) $v->harga_varian); ?>" data-produk="<?php echo htmlspecialchars(isset($v->product_ids) ? $v->product_ids : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_varian_id === (int) $v->id_varian ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($v->nama_varian, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_varian_note">Pilihan varian akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
                </div>

                <div class="customer-field">
                    <label for="id_kombinasi_warna">Kombinasi Warna</label>
                    <select name="id_kombinasi_warna" id="id_kombinasi_warna" class="customer-select" data-label="Kombinasi Warna">
                        <option value="">Pilih Kombinasi Warna</option>
                        <?php foreach ($kombinasi_warna as $kw): ?>
                            <option value="<?php echo $kw->id_kombinasi_warna; ?>" data-price="<?php echo (int) round((float) $kw->harga_kombinasi_warna); ?>" data-produk="<?php echo htmlspecialchars(isset($kw->product_ids) ? $kw->product_ids : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_kombinasi_warna_id === (int) $kw->id_kombinasi_warna ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kw->nama_kombinasi_warna, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_kombinasi_warna_note">Pilihan kombinasi warna akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
                </div>

                <div class="customer-field">
                    <label for="id_jenis_kain">Jenis Kain</label>
                    <select name="id_jenis_kain" id="id_jenis_kain" class="customer-select" data-label="Jenis Kain" required>
                        <option value="">Pilih Jenis Kain</option>
                        <?php foreach ($jenis_kain as $jk): ?>
                            <option value="<?php echo $jk->id_jenis_kain; ?>" data-price="<?php echo (int) round((float) $jk->harga_kain); ?>" data-produk="<?php echo htmlspecialchars(isset($jk->product_ids) ? $jk->product_ids : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_kain_id === (int) $jk->id_jenis_kain ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jk->nama_kain, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_jenis_kain_note">Pilihan jenis kain akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
                </div>

                <div class="customer-field">
                    <label for="id_warna">Warna</label>
                    <select name="id_warna" id="id_warna" class="customer-select customer-select-native d-none" data-label="Warna" required>
                        <option value="">Pilih Warna</option>
                        <?php foreach ($warna as $w): ?>
                            <option value="<?php echo $w->id_warna; ?>" data-kain="<?php echo htmlspecialchars(isset($w->kain_ids) ? $w->kain_ids : '', ENT_QUOTES, 'UTF-8'); ?>" data-color="<?php echo htmlspecialchars(!empty($w->hex_color) ? $w->hex_color : '#D1D5DB', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_warna_id === (int) $w->id_warna ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="customer-color-picker" id="id_warna_picker" data-empty-text="Belum ada warna untuk jenis kain ini."></div>
                    <small class="customer-field-note customer-color-value" id="id_warna_value">Belum memilih warna.</small>
                    <small class="customer-field-note" id="id_warna_note">Pilihan warna akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
                </div>
            </div>

            <div class="customer-field customer-field-spacer">
                <label for="id_media_cetak">Media Cetak (Opsional)</label>
                <select name="id_media_cetak" id="id_media_cetak" class="customer-select" data-label="Media Cetak" data-strict-product="1">
                    <option value="">Pilih Media Cetak</option>
                    <?php foreach ($media_cetak as $mc): ?>
                            <option value="<?php echo $mc->id_media_cetak; ?>" data-price="<?php echo (int) round((float) $mc->harga_media_cetak); ?>" data-produk="<?php echo htmlspecialchars(isset($mc->product_ids) ? $mc->product_ids : '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_media_cetak_id === (int) $mc->id_media_cetak ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($mc->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="customer-field-note" id="id_media_cetak_note">Pilihan media cetak akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
            </div>

            <div class="customer-field customer-field-spacer">
                <label for="catatan_order">Catatan Pesanan</label>
                <textarea name="catatan_order" id="catatan_order" class="customer-select" rows="3" placeholder="Catatan tambahan untuk admin"><?php echo isset($order_old['catatan_order']) ? htmlspecialchars($order_old['catatan_order'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                <small class="customer-field-note">Opsional.</small>
            </div>

            <div class="customer-upload-wrap">
                <label for="gambar">Upload desain atau contoh gambar (opsional)</label>
                <input type="file" name="gambar" id="gambar" class="customer-file-input" accept=".jpg,.jpeg,.png,.webp,image/*">
                <small>Format file: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 10MB.</small>
            </div>

            <div class="customer-size-wrap">
                <div class="size-head-row">
                    <label>Rincian ukuran per pcs</label>
                    <span class="size-total-badge">Total jumlah: <strong id="total_jumlah">0</strong> pcs</span>
                </div>

                <div class="customer-size-grid">
                    <?php foreach ($size_fields as $size): ?>
                        <?php $field_name = 'size_' . $size; ?>
                        <div class="customer-size-item">
                            <label for="<?php echo $field_name; ?>"><?php echo strtoupper($size); ?></label>
                            <input type="number" min="0" max="<?php echo (int) $maximum_order_qty; ?>" value="<?php echo isset($order_old[$field_name]) ? (int) $order_old[$field_name] : 0; ?>" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" class="size-input">
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="customer-order-note" id="minimum-order-note">*Jumlah pesanan belum memenuhi batas minimum yaitu <?php echo (int) $minimum_order_qty; ?> pcs.</p>
                <p class="customer-order-note" id="maximum-order-note">*Jumlah pesanan melebihi batas maksimal yaitu <?php echo (int) $maximum_order_qty; ?> pcs.</p>
            </div>

            <label class="customer-confirmation-choice" for="requires_confirmation">
                <input type="checkbox" name="requires_confirmation" id="requires_confirmation" value="1" <?php echo !empty($order_old['requires_confirmation']) ? 'checked' : ''; ?>>
                <span>
                    <strong>Saya membutuhkan konsultasi variasi di luar katalog</strong>
                    <small>Pilih ini jika bahan, model, cetak, atau variasi yang dibutuhkan belum tersedia. Pesanan akan menunggu konfirmasi dan penyesuaian harga dari admin sebelum DP.</small>
                </span>
            </label>

            <aside class="live-price-card" aria-live="polite">
                <div class="live-price-heading">
                    <div>
                        <span class="section-kicker">Estimasi Harga Live</span>
                        <h3>Total pesanan Anda</h3>
                    </div>
                    <strong id="live_total_harga">Rp 0</strong>
                </div>
                <div class="live-price-breakdown">
                    <div><span>Harga produk</span><strong id="live_harga_produk">Rp 0</strong></div>
                    <div><span>Tambahan jenis kain</span><strong id="live_harga_kain">Rp 0</strong></div>
                    <div><span>Tambahan media cetak</span><strong id="live_harga_media">Rp 0</strong></div>
                    <div><span>Tambahan varian</span><strong id="live_harga_varian">Rp 0</strong></div>
                    <div><span>Tambahan kombinasi warna</span><strong id="live_harga_kombinasi">Rp 0</strong></div>
                    <div class="live-price-unit"><span>Harga satuan</span><strong id="live_harga_satuan">Rp 0</strong></div>
                    <div><span>Total jumlah</span><strong><span id="live_total_qty">0</span> pcs</strong></div>
                    <div class="live-price-total live-price-highlight"><span>Total harga</span><strong id="live_total_harga_detail">Rp 0</strong></div>
                    <div class="live-price-dp live-price-highlight"><span>DP 50% yang harus dibayar</span><strong id="live_dp">Rp 0</strong></div>
                    <div><span>Estimasi pelunasan</span><strong id="live_pelunasan">Rp 0</strong></div>
                </div>
                <small>Estimasi frontend. Nominal final tetap dihitung ulang dan dikunci oleh server.</small>
            </aside>

            <p class="customer-submit-help">Setelah pesanan tersimpan, checkout DP Midtrans akan terbuka otomatis. Anda tetap dapat memilih bayar nanti dari menu Riwayat.</p>
            <button type="submit" class="customer-submit-btn">Kirim Pesanan Sekarang</button>
        </form>
    </section>
    <?php endif; ?>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Silakan login untuk mulai membuat pesanan</h3>
        <p>Setelah login sebagai customer, form pesanan lengkap akan muncul di halaman ini dan Anda bisa langsung mengisi detail order.</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('auth?redirect=' . rawurlencode(!empty($selected_product_id) ? 'user/order?produk=' . $selected_product_id : 'user/order')); ?>" class="btn btn-dark">Login untuk Membuat Pesanan</a>
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-outline-dark">Kembali Lihat Produk</a>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($is_logged_in_customer)): ?>
    <section class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Pesanan Aktif</span>
                <h3>Pesanan yang sedang berjalan di akun Anda</h3>
            </div>
        </div>

        <?php if (!empty($active_orders)): ?>
            <div class="table-responsive">
                <table class="table customer-table">
                    <thead>
                        <tr>
                            <th>No Transaksi</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($active_orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order->no_transaksi, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo date('d M Y', strtotime($order->tanggal)); ?></td>
                                <td><?php echo !empty($order->nama_produk) ? htmlspecialchars($order->nama_produk, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                <td><?php echo (int) $order->jumlah; ?> pcs</td>
                                <td><span class="status-chip" data-order-status="<?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td>
                                    <button type="button" class="btn btn-outline-primary btn-sm receipt-preview-trigger" data-receipt-target="receipt-preview-<?php echo (int) $order->id; ?>">Preview Struk</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state-card">
                <h3>Belum ada pesanan aktif</h3>
                <p>Silakan isi form di atas untuk mengirim pesanan pertama Anda.</p>
            </div>
        <?php endif; ?>
    </section>
    <?php
    $receipt_orders = $active_orders;
    $this->load->view('customer/partials/receipt_preview', array('receipt_orders' => $receipt_orders));
    ?>
<?php endif; ?>

<script>
    (function () {
        var sizeInputs = document.querySelectorAll('.size-input');
        var totalQty = document.getElementById('total_jumlah');
        var minimumOrderNote = document.getElementById('minimum-order-note');
        var maximumOrderNote = document.getElementById('maximum-order-note');
        var orderForm = document.getElementById('customer-order-form');
        var productSelect = document.getElementById('id_produk');
        var varianSelect = document.getElementById('id_varian');
        var kombinasiWarnaSelect = document.getElementById('id_kombinasi_warna');
        var mediaCetakSelect = document.getElementById('id_media_cetak');
        var kainSelect = document.getElementById('id_jenis_kain');
        var warnaSelect = document.getElementById('id_warna');
        var minimumOrder = <?php echo (int) $minimum_order_qty; ?>;
        var maximumOrder = <?php echo (int) $maximum_order_qty; ?>;
        var livePriceElements = {
            product: document.getElementById('live_harga_produk'),
            fabric: document.getElementById('live_harga_kain'),
            print: document.getElementById('live_harga_media'),
            variant: document.getElementById('live_harga_varian'),
            combination: document.getElementById('live_harga_kombinasi'),
            unit: document.getElementById('live_harga_satuan'),
            qty: document.getElementById('live_total_qty'),
            total: document.getElementById('live_total_harga'),
            totalDetail: document.getElementById('live_total_harga_detail'),
            dp: document.getElementById('live_dp'),
            final: document.getElementById('live_pelunasan')
        };

        if (!orderForm) {
            return;
        }

        function updateProductSelectState(selectElement, productId) {
            var firstOption = selectElement.options[0];
            var noteElement = document.getElementById(selectElement.id + '_note');
            var hasVisibleOption = false;
            var selectedOptionStillVisible = false;

            Array.prototype.forEach.call(selectElement.options, function (option, index) {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                var optionProducts = String(option.getAttribute('data-produk') || '').split(',').map(function (item) {
                    return item.trim();
                }).filter(Boolean);
                var strictProduct = selectElement.getAttribute('data-strict-product') === '1';
                var isVisible = !productId || (!strictProduct && optionProducts.length === 0) || optionProducts.indexOf(productId) !== -1;

                option.hidden = !isVisible;

                if (isVisible) {
                    hasVisibleOption = true;
                }

                if (isVisible && option.selected) {
                    selectedOptionStillVisible = true;
                }
            });

            if (!selectedOptionStillVisible) {
                selectElement.value = '';
            }

            selectElement.disabled = !!productId && !hasVisibleOption;

            if (firstOption) {
                if (!productId) {
                    firstOption.text = 'Pilih ' + selectElement.getAttribute('data-label');
                } else if (!hasVisibleOption) {
                    firstOption.text = 'Tidak ada opsi untuk produk ini';
                } else {
                    firstOption.text = 'Pilih ' + selectElement.getAttribute('data-label');
                }
            }

            if (noteElement) {
                if (!productId) {
                    noteElement.textContent = 'Pilih produk terlebih dahulu agar pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' menyesuaikan.';
                } else if (!hasVisibleOption) {
                    noteElement.textContent = 'Belum ada pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' untuk produk ini.';
                } else {
                    noteElement.textContent = 'Pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' sudah menyesuaikan produk.';
                }
            }
        }

        function syncColorPicker(selectElement) {
            var pickerElement = document.getElementById(selectElement.id + '_picker');
            var valueElement = document.getElementById(selectElement.id + '_value');
            var hasVisibleSwatch = false;

            if (!pickerElement) {
                return;
            }

            Array.prototype.forEach.call(pickerElement.querySelectorAll('[data-value]'), function (button) {
                var option = selectElement.querySelector('option[value="' + button.getAttribute('data-value') + '"]');
                var isVisible = !!option && !option.hidden;
                var isSelected = !!option && option.selected && isVisible;

                button.hidden = !isVisible;
                button.classList.toggle('is-selected', isSelected);

                if (isVisible) {
                    hasVisibleSwatch = true;
                }
            });

            var emptyState = pickerElement.querySelector('.customer-color-empty');
            if (emptyState) {
                emptyState.hidden = hasVisibleSwatch;
            }

            if (valueElement) {
                var selectedOption = selectElement.options[selectElement.selectedIndex];
                valueElement.textContent = selectedOption && selectedOption.value
                    ? 'Warna terpilih: ' + selectedOption.text
                    : 'Belum memilih warna.';
            }
        }

        function buildColorPicker(selectElement) {
            var pickerElement = document.getElementById(selectElement.id + '_picker');

            if (!pickerElement) {
                return;
            }

            pickerElement.innerHTML = '';

            Array.prototype.forEach.call(selectElement.options, function (option, index) {
                var button;

                if (index === 0) {
                    return;
                }

                button = document.createElement('button');
                button.type = 'button';
                button.className = 'customer-color-swatch';
                button.setAttribute('data-value', option.value);
                button.setAttribute('title', option.text);
                button.setAttribute('aria-label', option.text);
                button.style.setProperty('--swatch-color', option.getAttribute('data-color') || '#D1D5DB');

                button.addEventListener('click', function () {
                    selectElement.value = option.value;
                    Array.prototype.forEach.call(selectElement.options, function (item) {
                        item.selected = item.value === option.value;
                    });
                    syncColorPicker(selectElement);
                });

                pickerElement.appendChild(button);
            });

            var emptyState = document.createElement('div');
            emptyState.className = 'customer-color-empty';
            emptyState.textContent = pickerElement.getAttribute('data-empty-text') || 'Belum ada warna yang tersedia.';
            pickerElement.appendChild(emptyState);

            syncColorPicker(selectElement);
        }

        function updateWarnaState() {
            var kainId = kainSelect.value;
            var firstOption = warnaSelect.options[0];
            var noteElement = document.getElementById('id_warna_note');
            var hasVisibleOption = false;
            var selectedOptionStillVisible = false;

            Array.prototype.forEach.call(warnaSelect.options, function (option, index) {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                var optionKainIds = String(option.getAttribute('data-kain') || '').split(',').map(function (item) {
                    return item.trim();
                }).filter(Boolean);
                var isVisible = !kainId || optionKainIds.indexOf(kainId) !== -1;
                option.hidden = !isVisible;

                if (isVisible) {
                    hasVisibleOption = true;
                }

                if (isVisible && option.selected) {
                    selectedOptionStillVisible = true;
                }
            });

            if (!selectedOptionStillVisible) {
                warnaSelect.value = '';
            }

            warnaSelect.disabled = !!kainId && !hasVisibleOption;

            if (firstOption) {
                firstOption.text = kainId && !hasVisibleOption
                    ? 'Tidak ada warna untuk jenis kain ini'
                    : 'Pilih Warna';
            }

            if (noteElement) {
                noteElement.textContent = !kainId
                    ? 'Pilih jenis kain terlebih dahulu agar warna menyesuaikan.'
                    : hasVisibleOption
                        ? 'Pilihan warna sudah menyesuaikan jenis kain.'
                        : 'Belum ada warna untuk jenis kain ini.';
            }

            syncColorPicker(warnaSelect);
        }

        function syncProductFilters() {
            var productId = productSelect.value;
            var productCategoryNote = document.getElementById('product-category-note');

            if (productCategoryNote) {
                productCategoryNote.textContent = productId
                    ? 'Pilihan detail pesanan sudah disesuaikan otomatis dengan produk.'
                    : 'Pilih produk terlebih dahulu agar detail pesanan menyesuaikan jenis produk.';
            }

            updateProductSelectState(varianSelect, productId);
            updateProductSelectState(kombinasiWarnaSelect, productId);
            updateProductSelectState(mediaCetakSelect, productId);
            updateProductSelectState(kainSelect, productId);
            updateWarnaState();
            updateTotalJumlah();
        }

        function selectedPrice(selectElement) {
            if (!selectElement || !selectElement.value) {
                return 0;
            }

            var option = selectElement.options[selectElement.selectedIndex];
            return option ? Math.max(0, parseInt(option.getAttribute('data-price') || '0', 10)) : 0;
        }

        function formatRupiah(value) {
            return 'Rp ' + Math.max(0, Math.round(value || 0)).toLocaleString('id-ID');
        }

        // This is display-only; submit_order recalculates all prices from DB.
        function updateLivePrice(totalItems) {
            if (!livePriceElements.total) {
                return;
            }

            var prices = {
                product: selectedPrice(productSelect),
                fabric: selectedPrice(kainSelect),
                print: selectedPrice(mediaCetakSelect),
                variant: selectedPrice(varianSelect),
                combination: selectedPrice(kombinasiWarnaSelect)
            };
            var unitPrice = prices.product + prices.fabric + prices.print + prices.variant + prices.combination;
            var totalPrice = unitPrice * Math.max(0, totalItems || 0);
            var dp = Math.floor(totalPrice / 2);
            var finalPayment = totalPrice - dp;

            livePriceElements.product.textContent = formatRupiah(prices.product);
            livePriceElements.fabric.textContent = formatRupiah(prices.fabric);
            livePriceElements.print.textContent = formatRupiah(prices.print);
            livePriceElements.variant.textContent = formatRupiah(prices.variant);
            livePriceElements.combination.textContent = formatRupiah(prices.combination);
            livePriceElements.unit.textContent = formatRupiah(unitPrice);
            livePriceElements.qty.textContent = totalItems;
            livePriceElements.total.textContent = formatRupiah(totalPrice);
            livePriceElements.totalDetail.textContent = formatRupiah(totalPrice);
            livePriceElements.dp.textContent = formatRupiah(dp);
            livePriceElements.final.textContent = formatRupiah(finalPayment);
        }

        function updateTotalJumlah() {
            var total = 0;

            sizeInputs.forEach(function (input) {
                var value = Math.max(0, parseInt(input.value || 0, 10));

                if (value > maximumOrder) {
                    value = maximumOrder;
                    input.value = maximumOrder;
                }

                total += value;
            });

            totalQty.textContent = total;

            if (total > 0 && total < minimumOrder) {
                minimumOrderNote.classList.add('is-visible');
            } else {
                minimumOrderNote.classList.remove('is-visible');
            }

            if (maximumOrderNote) {
                if (total > maximumOrder) {
                    maximumOrderNote.classList.add('is-visible');
                } else {
                    maximumOrderNote.classList.remove('is-visible');
                }
            }

            updateLivePrice(total);

            return total;
        }

        sizeInputs.forEach(function (input) {
            input.addEventListener('input', updateTotalJumlah);
        });

        buildColorPicker(warnaSelect);
        productSelect.addEventListener('change', syncProductFilters);
        kainSelect.addEventListener('change', function () {
            updateWarnaState();
            updateTotalJumlah();
        });
        [varianSelect, kombinasiWarnaSelect, mediaCetakSelect].forEach(function (selectElement) {
            selectElement.addEventListener('change', updateTotalJumlah);
        });
        warnaSelect.addEventListener('change', function () {
            syncColorPicker(warnaSelect);
        });

        syncProductFilters();
        updateTotalJumlah();

        orderForm.addEventListener('submit', function (event) {
            var total = updateTotalJumlah();

            if (total < minimumOrder) {
                event.preventDefault();
                minimumOrderNote.classList.add('is-visible');
                return;
            }

            if (total > maximumOrder) {
                event.preventDefault();
                if (maximumOrderNote) {
                    maximumOrderNote.classList.add('is-visible');
                }
                return;
            }
        });
    })();
</script>

<?php $this->load->view('customer/partials/midtrans_payment_script'); ?>

