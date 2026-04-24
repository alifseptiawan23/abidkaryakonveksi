<?php
$summary_active = isset($summary->aktif) ? (int) $summary->aktif : 0;
$summary_total = isset($summary->total_orders) ? (int) $summary->total_orders : 0;
$order_old = isset($order_old) && is_array($order_old) ? $order_old : array();
$selected_product_id = !empty($order_old['id_produk']) ? (int) $order_old['id_produk'] : (!empty($selected_product->id_produk) ? (int) $selected_product->id_produk : 0);
$selected_varian_id = !empty($order_old['id_varian']) ? (int) $order_old['id_varian'] : 0;
$selected_kain_id = !empty($order_old['id_jenis_kain']) ? (int) $order_old['id_jenis_kain'] : 0;
$selected_warna_id = !empty($order_old['id_warna']) ? (int) $order_old['id_warna'] : 0;
$selected_media_cetak_id = !empty($order_old['id_media_cetak']) ? (int) $order_old['id_media_cetak'] : 0;
?>

<section class="page-header-card accent">
    <div>
        <span class="section-kicker">Order Customer</span>
        <h2>Customer tidak perlu login untuk melihat alur, tapi login diperlukan saat mengirim pesanan.</h2>
        <p>Pilih produk, tentukan spesifikasi, lalu isi rincian ukuran. Minimal order tetap 12 pcs agar proses produksi bisa langsung ditindaklanjuti.</p>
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
            <p><?php echo !empty($selected_product->deskripsi) ? htmlspecialchars($selected_product->deskripsi, ENT_QUOTES, 'UTF-8') : 'Produk ini siap dikustom sesuai kebutuhan Anda.'; ?></p>
            <div class="selected-product-meta">
                <span><?php echo !empty($selected_product->nama_kategori) ? htmlspecialchars($selected_product->nama_kategori, ENT_QUOTES, 'UTF-8') : 'Produk custom'; ?></span>
                <strong>Rp <?php echo number_format((float) $selected_product->harga, 0, ',', '.'); ?></strong>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($is_logged_in_customer)): ?>
    <section class="customer-order-form-card">
        <div class="customer-order-form-head">
            <h2>Form Pemesanan Pakaian</h2>
            <p>Silakan isi detail pesanan Anda. Minimal order <?php echo (int) $minimum_order_qty; ?> Pcs.</p>
        </div>

        <?php if (!empty($order_error)): ?>
            <div class="alert alert-danger customer-inline-alert"><?php echo $order_error; ?></div>
        <?php endif; ?>

        <?php if (!empty($order_success)): ?>
            <div class="alert alert-success customer-inline-alert"><?php echo $order_success; ?></div>
        <?php endif; ?>

        <form action="<?php echo site_url('user/submit_order'); ?>" method="post" enctype="multipart/form-data" id="customer-order-form">
            <div class="customer-order-grid">
                <div class="customer-field">
                    <label for="id_produk">Produk</label>
                    <select name="id_produk" id="id_produk" class="customer-select" required>
                        <option value="">Pilih Produk</option>
                        <?php foreach ($produk as $p): ?>
                            <option value="<?php echo $p->id_produk; ?>" data-kategori="<?php echo isset($p->id_kategori) ? (int) $p->id_kategori : ''; ?>" data-kategori-label="<?php echo isset($p->nama_kategori) ? htmlspecialchars($p->nama_kategori, ENT_QUOTES, 'UTF-8') : ''; ?>" <?php echo $selected_product_id === (int) $p->id_produk ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="product-category-note">Pilih produk terlebih dahulu agar detail order menyesuaikan kategori.</small>
                </div>

                <div class="customer-field">
                    <label for="id_varian">Varian Baju</label>
                    <select name="id_varian" id="id_varian" class="customer-select" data-label="Varian" required>
                        <option value="">Pilih Varian</option>
                        <?php foreach ($varian as $v): ?>
                            <option value="<?php echo $v->id_varian; ?>" data-kategori="<?php echo isset($v->id_kategori) ? (int) $v->id_kategori : ''; ?>" <?php echo $selected_varian_id === (int) $v->id_varian ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($v->nama_varian, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_varian_note">Varian umum tetap bisa dipakai untuk semua kategori produk.</small>
                </div>

                <div class="customer-field">
                    <label for="id_jenis_kain">Jenis Kain</label>
                    <select name="id_jenis_kain" id="id_jenis_kain" class="customer-select" data-label="Jenis Kain" required>
                        <option value="">Pilih Jenis Kain</option>
                        <?php foreach ($jenis_kain as $jk): ?>
                            <option value="<?php echo $jk->id_jenis_kain; ?>" data-kategori="<?php echo isset($jk->id_kategori) ? (int) $jk->id_kategori : ''; ?>" <?php echo $selected_kain_id === (int) $jk->id_jenis_kain ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jk->nama_kain, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_jenis_kain_note">Jenis kain akan difilter otomatis sesuai kategori produk.</small>
                </div>

                <div class="customer-field">
                    <label for="id_warna">Warna</label>
                    <select name="id_warna" id="id_warna" class="customer-select" data-label="Warna" required>
                        <option value="">Pilih Warna</option>
                        <?php foreach ($warna as $w): ?>
                            <option value="<?php echo $w->id_warna; ?>" data-kategori="<?php echo isset($w->id_kategori) ? (int) $w->id_kategori : ''; ?>" <?php echo $selected_warna_id === (int) $w->id_warna ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_warna_note">Warna akan difilter otomatis sesuai kategori produk.</small>
                </div>
            </div>

            <div class="customer-field customer-field-spacer">
                <label for="id_media_cetak">Media Cetak (Opsional)</label>
                <select name="id_media_cetak" id="id_media_cetak" class="customer-select" data-label="Media Cetak">
                    <option value="">Pilih Media Cetak</option>
                    <?php foreach ($media_cetak as $mc): ?>
                        <option value="<?php echo $mc->id_media_cetak; ?>" data-kategori="<?php echo isset($mc->id_kategori) ? (int) $mc->id_kategori : ''; ?>" <?php echo $selected_media_cetak_id === (int) $mc->id_media_cetak ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($mc->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="customer-field-note" id="id_media_cetak_note">Media cetak akan difilter otomatis sesuai kategori produk.</small>
            </div>

            <div class="customer-upload-wrap">
                <label for="gambar">Upload Desain Gambar / Mockup (Opsional)</label>
                <input type="file" name="gambar" id="gambar" class="customer-file-input" accept=".jpg,.jpeg,.png,.webp,image/*">
                <small>Format: JPG, JPEG, PNG, WEBP. Maksimal 10MB.</small>
            </div>

            <div class="customer-size-wrap">
                <div class="size-head-row">
                    <label>Rincian Ukuran (Pcs)</label>
                    <span class="size-total-badge">Total Qty: <strong id="total_jumlah">0</strong> Pcs</span>
                </div>

                <div class="customer-size-grid">
                    <?php foreach ($size_fields as $size): ?>
                        <?php $field_name = 'size_' . $size; ?>
                        <div class="customer-size-item">
                            <label for="<?php echo $field_name; ?>"><?php echo strtoupper($size); ?></label>
                            <input type="number" min="0" value="<?php echo isset($order_old[$field_name]) ? (int) $order_old[$field_name] : 0; ?>" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" class="size-input">
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="customer-order-note" id="minimum-order-note">*Total order belum memenuhi batas minimum (<?php echo (int) $minimum_order_qty; ?> Pcs).</p>
            </div>

            <p class="customer-submit-help">Setelah pesanan dikirim, Anda akan langsung diarahkan ke WhatsApp admin untuk lanjut konsultasi desain dan validasi mockup.</p>
            <button type="submit" class="customer-submit-btn">Kirim Pesanan</button>
        </form>
    </section>
<?php else: ?>
    <section class="empty-state-card large">
        <h3>Login untuk mulai mengisi form pesanan</h3>
        <p>Begitu login sebagai customer, form pemesanan lengkap akan muncul di halaman ini dan Anda bisa langsung kirim detail order.</p>
        <div class="hero-actions">
            <a href="<?php echo site_url('auth?redirect=' . rawurlencode(!empty($selected_product_id) ? 'user/order?produk=' . $selected_product_id : 'user/order')); ?>" class="btn btn-dark">Login untuk Order</a>
            <a href="<?php echo site_url('user/katalog'); ?>" class="btn btn-outline-dark">Kembali ke Katalog</a>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($is_logged_in_customer)): ?>
    <section class="content-card">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Pesanan Aktif</span>
                <h3>Pesanan customer yang sedang login</h3>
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
                                <td><span class="status-chip"><?php echo htmlspecialchars($order->status, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td>
                                    <a href="<?php echo site_url('user/cetak_order/' . $order->id); ?>" class="btn btn-outline-primary btn-sm" target="_blank">Cetak Struk</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state-card">
                <h3>Belum ada order aktif</h3>
                <p>Silakan isi form di atas dan kirim pesanan pertama Anda.</p>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<style>
    .customer-field-note {
        display: block;
        margin-top: 6px;
        color: #6c757d;
        font-size: 0.85rem;
    }
</style>

<script>
    (function () {
        var sizeInputs = document.querySelectorAll('.size-input');
        var totalQty = document.getElementById('total_jumlah');
        var minimumOrderNote = document.getElementById('minimum-order-note');
        var orderForm = document.getElementById('customer-order-form');
        var productSelect = document.getElementById('id_produk');
        var varianSelect = document.getElementById('id_varian');
        var mediaCetakSelect = document.getElementById('id_media_cetak');
        var kainSelect = document.getElementById('id_jenis_kain');
        var warnaSelect = document.getElementById('id_warna');
        var minimumOrder = <?php echo (int) $minimum_order_qty; ?>;

        if (!orderForm) {
            return;
        }

        function parseCategoryList(text) {
            var rawValue = String(text || '').trim();

            if (!rawValue) {
                return [];
            }

            return rawValue
                .split(/[\r\n,;|]+/)
                .map(function (item) {
                    return String(item || '').trim();
                })
                .filter(Boolean);
        }

        function updateSelectState(selectElement, productCategory, productCategoryLabel) {
            var firstOption = selectElement.options[0];
            var noteElement = document.getElementById(selectElement.id + '_note');
            var hasVisibleOption = false;
            var selectedOptionStillVisible = false;
            var hasGlobalOption = false;

            Array.prototype.forEach.call(selectElement.options, function (option, index) {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                var allowedCategories = parseCategoryList(option.getAttribute('data-kategori'));
                var isVisible = !productCategory || allowedCategories.length === 0 || allowedCategories.indexOf(productCategory) !== -1;

                if (allowedCategories.length === 0) {
                    hasGlobalOption = true;
                }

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

            selectElement.disabled = !!productCategory && !hasVisibleOption;

            if (firstOption) {
                if (!productCategory) {
                    firstOption.text = 'Pilih ' + selectElement.getAttribute('data-label');
                } else if (!hasVisibleOption) {
                    firstOption.text = 'Tidak ada opsi untuk kategori ini';
                } else {
                    firstOption.text = 'Pilih ' + selectElement.getAttribute('data-label');
                }
            }

            if (noteElement) {
                if (!productCategory) {
                    noteElement.textContent = 'Pilih produk terlebih dahulu agar daftar ' + selectElement.getAttribute('data-label').toLowerCase() + ' menyesuaikan.';
                } else if (!hasVisibleOption) {
                    noteElement.textContent = 'Belum ada ' + selectElement.getAttribute('data-label').toLowerCase() + ' yang cocok untuk kategori ' + productCategoryLabel + '.';
                } else if (hasGlobalOption) {
                    noteElement.textContent = 'Menampilkan opsi ' + selectElement.getAttribute('data-label').toLowerCase() + ' untuk kategori ' + productCategoryLabel + ', termasuk opsi umum.';
                } else {
                    noteElement.textContent = 'Menampilkan opsi ' + selectElement.getAttribute('data-label').toLowerCase() + ' khusus kategori ' + productCategoryLabel + '.';
                }
            }
        }

        function syncCategoryFilters() {
            var selectedProduct = productSelect.options[productSelect.selectedIndex];
            var productCategory = selectedProduct ? String(selectedProduct.getAttribute('data-kategori') || '').trim() : '';
            var productCategoryLabel = selectedProduct ? String(selectedProduct.getAttribute('data-kategori-label') || '').trim() : '';
            var productCategoryNote = document.getElementById('product-category-note');

            if (productCategoryNote) {
                productCategoryNote.textContent = productCategoryLabel
                    ? 'Kategori produk aktif: ' + productCategoryLabel + '. Opsi di bawah sudah difilter otomatis.'
                    : 'Pilih produk terlebih dahulu agar detail order menyesuaikan kategori.';
            }

            updateSelectState(varianSelect, productCategory, productCategoryLabel);
            updateSelectState(mediaCetakSelect, productCategory, productCategoryLabel);
            updateSelectState(kainSelect, productCategory, productCategoryLabel);
            updateSelectState(warnaSelect, productCategory, productCategoryLabel);
        }

        function updateTotalJumlah() {
            var total = 0;

            sizeInputs.forEach(function (input) {
                total += parseInt(input.value || 0, 10);
            });

            totalQty.textContent = total;

            if (total > 0 && total < minimumOrder) {
                minimumOrderNote.classList.add('is-visible');
            } else {
                minimumOrderNote.classList.remove('is-visible');
            }

            return total;
        }

        sizeInputs.forEach(function (input) {
            input.addEventListener('input', updateTotalJumlah);
        });

        productSelect.addEventListener('change', syncCategoryFilters);

        syncCategoryFilters();
        updateTotalJumlah();

        orderForm.addEventListener('submit', function (event) {
            if (updateTotalJumlah() < minimumOrder) {
                event.preventDefault();
                minimumOrderNote.classList.add('is-visible');
            }
        });
    })();
</script>
