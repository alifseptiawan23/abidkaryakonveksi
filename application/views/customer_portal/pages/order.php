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
        <h2>Halaman ini digunakan untuk membuat pesanan dengan langkah yang jelas dan berurutan.</h2>
        <p>Anda bisa membaca alurnya lebih dulu. Saat sudah siap memesan, pilih produk, isi detail pesanan, lalu kirim data order. Minimal pesanan tetap 12 pcs.</p>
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

<?php if (!empty($is_logged_in_customer)): ?>
    <section class="customer-order-form-card">
        <div class="customer-order-form-head">
            <h2>Form Pesanan</h2>
            <p>Silakan isi data pesanan Anda dengan lengkap. Minimal pesanan <?php echo (int) $minimum_order_qty; ?> pcs.</p>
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
                            <option value="<?php echo $p->id_produk; ?>" <?php echo $selected_product_id === (int) $p->id_produk ? 'selected' : ''; ?>>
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
                            <option value="<?php echo $v->id_varian; ?>" data-produk="<?php echo isset($v->id_produk) ? (int) $v->id_produk : ''; ?>" <?php echo $selected_varian_id === (int) $v->id_varian ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($v->nama_varian, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="customer-field-note" id="id_varian_note">Pilihan varian akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
                </div>

                <div class="customer-field">
                    <label for="id_jenis_kain">Jenis Kain</label>
                    <select name="id_jenis_kain" id="id_jenis_kain" class="customer-select" data-label="Jenis Kain" required>
                        <option value="">Pilih Jenis Kain</option>
                        <?php foreach ($jenis_kain as $jk): ?>
                            <option value="<?php echo $jk->id_jenis_kain; ?>" data-produk="<?php echo isset($jk->id_produk) ? (int) $jk->id_produk : ''; ?>" <?php echo $selected_kain_id === (int) $jk->id_jenis_kain ? 'selected' : ''; ?>>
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
                            <option value="<?php echo $w->id_warna; ?>" data-kain="<?php echo isset($w->id_jenis_kain) ? (int) $w->id_jenis_kain : ''; ?>" data-color="<?php echo htmlspecialchars(!empty($w->hex_color) ? $w->hex_color : '#D1D5DB', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_warna_id === (int) $w->id_warna ? 'selected' : ''; ?>>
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
                <select name="id_media_cetak" id="id_media_cetak" class="customer-select" data-label="Media Cetak">
                    <option value="">Pilih Media Cetak</option>
                    <?php foreach ($media_cetak as $mc): ?>
                        <option value="<?php echo $mc->id_media_cetak; ?>" data-produk="<?php echo isset($mc->id_produk) ? (int) $mc->id_produk : ''; ?>" <?php echo $selected_media_cetak_id === (int) $mc->id_media_cetak ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($mc->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="customer-field-note" id="id_media_cetak_note">Pilihan media cetak akan disesuaikan otomatis dengan produk yang Anda pilih.</small>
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
                            <input type="number" min="0" value="<?php echo isset($order_old[$field_name]) ? (int) $order_old[$field_name] : 0; ?>" name="<?php echo $field_name; ?>" id="<?php echo $field_name; ?>" class="size-input">
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="customer-order-note" id="minimum-order-note">*Jumlah pesanan belum memenuhi batas minimum yaitu <?php echo (int) $minimum_order_qty; ?> pcs.</p>
            </div>

            <p class="customer-submit-help">Setelah pesanan dikirim, Anda akan diarahkan ke WhatsApp admin untuk konfirmasi, konsultasi desain, dan pengecekan detail order.</p>
            <button type="submit" class="customer-submit-btn">Kirim Pesanan Sekarang</button>
        </form>
    </section>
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
                <h3>Belum ada pesanan aktif</h3>
                <p>Silakan isi form di atas untuk mengirim pesanan pertama Anda.</p>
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

    .customer-color-picker {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    .customer-color-swatch {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 2px solid rgba(15, 23, 42, 0.18);
        background: var(--swatch-color, #d1d5db);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .customer-color-swatch:hover {
        transform: translateY(-1px);
    }

    .customer-color-swatch.is-selected {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px #fff inset, 0 0 0 2px #0f172a;
    }

    .customer-color-swatch[hidden] {
        display: none;
    }

    .customer-color-empty {
        color: #6c757d;
        font-size: 0.9rem;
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

                var optionProduct = String(option.getAttribute('data-produk') || '').trim();
                var isVisible = !productId || !optionProduct || optionProduct === productId;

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

                var optionKain = String(option.getAttribute('data-kain') || '').trim();
                var isVisible = !kainId || !optionKain || optionKain === kainId;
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
            updateProductSelectState(mediaCetakSelect, productId);
            updateProductSelectState(kainSelect, productId);
            updateWarnaState();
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

        buildColorPicker(warnaSelect);
        productSelect.addEventListener('change', syncProductFilters);
        kainSelect.addEventListener('change', updateWarnaState);
        warnaSelect.addEventListener('change', function () {
            syncColorPicker(warnaSelect);
        });

        syncProductFilters();
        updateTotalJumlah();

        orderForm.addEventListener('submit', function (event) {
            if (updateTotalJumlah() < minimumOrder) {
                event.preventDefault();
                minimumOrderNote.classList.add('is-visible');
            }
        });
    })();
</script>
