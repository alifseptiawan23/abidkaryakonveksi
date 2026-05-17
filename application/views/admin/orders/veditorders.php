<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <?php foreach ($orders as $o) { ?>

                <form action="<?php echo site_url('dashboard_abidkonveksi/update_orders')?>" method="post" id="order-form" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?php echo $o->id ?>">
                    <input type="hidden" name="id_detail" value="<?php echo isset($o->id_detail) ? $o->id_detail : ''; ?>">

<!-- NO TRANSAKSI (Readonly) -->
                    <div class="form-group">
                        <label>No Transaksi</label>
                        <input type="text" class="form-control" name="no_transaksi" 
                               value="<?php echo $o->no_transaksi ?>" readonly required>
                    </div>

                    <!-- TANGGAL -->
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" 
                               value="<?php echo $o->tanggal ?>" required>
                    </div>

                    <!-- CUSTOMER -->
                    <div class="form-group">
                        <label>Customer</label>
                        <select class="form-control" name="id_customer" required>
                            <?php foreach($customer as $c): ?>
                                <option value="<?php echo $c->id ?>" 
                                    <?php echo ($c->id == $o->id_customer) ? 'selected' : '' ?>>
                                    <?php echo $c->nama_customer ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- PRODUK -->
                    <div class="form-group">
                        <label>Produk</label>
                        <select class="form-control" name="id_produk" id="id_produk" required>
                            <?php foreach($produk as $p): ?>
                                <option value="<?php echo $p->id_produk ?>" 
                                    <?php echo ($p->id_produk == $o->id_produk) ? 'selected' : '' ?>>
                                    <?php echo $p->nama_produk ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted" id="product-category-note">Produk yang dipilih akan menyesuaikan pilihan detail.</small>
                    </div>

                    <!-- VARIAN -->
                    <div class="form-group">
                        <label>Varian</label>
                        <select class="form-control" name="id_varian" id="id_varian" data-label="Varian">
                            <option value="">-- Pilih Varian --</option>
                            <?php foreach($varian as $v): ?>
                                <option value="<?php echo $v->id_varian ?>" 
                                    data-produk="<?php echo isset($v->id_produk) ? (int) $v->id_produk : '' ?>"
                                    <?php echo ($v->id_varian == $o->id_varian) ? 'selected' : '' ?>>
                                    <?php echo $v->nama_varian ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_varian_note">Beberapa varian bisa dipakai untuk semua produk.</small>
                    </div>

                    <!-- JENIS KAIN -->
                    <div class="form-group">
                        <label>Jenis Kain</label>
                        <select class="form-control" name="id_jenis_kain" id="id_jenis_kain" data-label="Jenis Kain" required>
                            <option value="">-- Pilih Jenis Kain --</option>
                            <?php foreach($jenis_kain as $jk): ?>
                                <option value="<?php echo $jk->id_jenis_kain ?>" 
                                    data-produk="<?php echo isset($jk->id_produk) ? (int) $jk->id_produk : '' ?>"
                                    <?php echo ($jk->id_jenis_kain == $o->id_jenis_kain) ? 'selected' : '' ?>>
                                    <?php echo $jk->nama_kain ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_jenis_kain_note">Pilihan jenis kain akan menyesuaikan produk.</small>
                    </div>

                    <!-- WARNA -->
                    <div class="form-group">
                        <label>Warna</label>
                        <select class="form-control d-none color-select-native" name="id_warna" id="id_warna" data-label="Warna" required>
                            <option value="">-- Pilih Warna --</option>
                            <?php foreach($warna as $w): ?>
                                <option value="<?php echo $w->id_warna ?>" 
                                    data-kain="<?php echo isset($w->id_jenis_kain) ? (int) $w->id_jenis_kain : '' ?>"
                                    data-color="<?php echo htmlspecialchars(!empty($w->hex_color) ? $w->hex_color : '#D1D5DB', ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($w->id_warna == $o->id_warna) ? 'selected' : '' ?>>
                                    <?php echo $w->nama_warna ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="color-picker" id="id_warna_picker" data-empty-text="Belum ada warna untuk jenis kain ini."></div>
                        <small class="text-muted color-picker-value" id="id_warna_value">Belum memilih warna.</small>
                        <small class="text-muted select-status-note" id="id_warna_note">Pilihan warna akan menyesuaikan produk.</small>
                    </div>

                    <div class="form-group">
                        <label>Media Cetak</label>
                        <select class="form-control" name="id_media_cetak" id="id_media_cetak" data-label="Media Cetak">
                            <option value="">-- Pilih Media Cetak --</option>
                            <?php foreach($media_cetak as $mc): ?>
                                <option value="<?php echo $mc->id_media_cetak ?>" 
                                    data-produk="<?php echo isset($mc->id_produk) ? (int) $mc->id_produk : '' ?>"
                                    <?php echo ($mc->id_media_cetak == $o->id_media_cetak) ? 'selected' : '' ?>>
                                    <?php echo $mc->nama_media_cetak ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_media_cetak_note">Pilihan media cetak akan menyesuaikan produk.</small>
                    </div>

                    <!-- UKURAN PER SIZE -->
                    <div class="form-group size-compact-wrap">
                        <label>Jumlah per Ukuran</label>
                        <div class="row g-2">
                            <?php foreach ($size_fields as $size): ?>
                                <?php
                                    $property = 'size_' . $size;
                                    $input_name = 'size_' . $size;
                                    $value = 0;

                                    if (in_array($size, array('s', 'm', 'l', 'xl'))) {
                                        $value = isset($o->$size) ? $o->$size : 0;
                                    } else {
                                        $value = isset($o->$property) ? $o->$property : 0;
                                    }
                                ?>
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                    <label class="form-label mb-1 size-label"><?php echo strtoupper($size) ?></label>
                                    <input type="number" class="form-control form-control-sm size-input text-center" name="<?php echo $input_name; ?>" value="<?php echo (int) $value; ?>" min="0">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Total akan dihitung otomatis dari semua ukuran. Minimal 12 pcs.</small>
                    </div>

                    <div class="form-group">
                        <label>Total Jumlah (Qty)</label>
                        <input type="number" class="form-control form-control-sm" id="total_jumlah" 
                               value="<?php echo isset($o->jumlah) ? (int) $o->jumlah : 0; ?>" min="0" readonly>
                    </div>

                    <div class="alert alert-warning py-2 px-3 d-none" id="minimum-order-alert">
                        Minimal pesanan 12 pcs.
                    </div>

                    <div class="form-group mb-3">
                        <label>Gambar Desain</label>
                        <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/*">
                        <small class="text-muted">Kosongkan jika gambar desain tidak ingin diganti.</small>
                    </div>

                    <?php if (!empty($o->gambar)): ?>
                    <div class="form-group mb-3">
                        <label>Gambar Desain Saat Ini</label><br>
                        <img src="<?php echo base_url('assets/uploads/' . $o->gambar); ?>" alt="Gambar desain order" class="img-thumbnail" style="max-width: 220px; height: auto;">
                    </div>
                    <?php endif; ?>

                    <!-- STATUS -->
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" required>
                            <option value="Menunggu Konfirmasi" <?= ($o->status == 'Menunggu Konfirmasi') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                            <option value="Menunggu Pembayaran" <?= ($o->status == 'Menunggu Pembayaran') ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                            <option value="Proses" <?= ($o->status == 'Proses') ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= ($o->status == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                            <option value="Batal" <?= ($o->status == 'Batal') ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>

                    <!-- CREATED INFO -->
                    <div class="form-group">
                        <label>Dibuat Pada</label>
                        <input type="text" class="form-control" 
                               value="<?php echo $o->created_at ? date('d-m-Y H:i:s', strtotime($o->created_at)) : '-' ?>" readonly>
                    </div>

                    <br>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save"></i> Update Order
                    </button>

                    <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_orders')?>" 
                       class="btn btn-secondary btn-sm">Batal</a>

                </form>

                <?php } ?>

            </div>
        </div>
    </div>
</main>

<style>
    .size-compact-wrap .size-label {
        font-size: 12px;
        font-weight: 600;
    }

    .size-compact-wrap .size-input {
        max-width: 78px;
    }

    .select-status-note {
        display: block;
        margin-top: 4px;
    }

    .color-picker {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 10px;
    }

    .color-swatch-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 2px solid rgba(15, 23, 42, 0.18);
        background: var(--swatch-color, #d1d5db);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .color-swatch-btn:hover {
        transform: translateY(-1px);
    }

    .color-swatch-btn.is-selected {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px #fff inset, 0 0 0 2px #0f172a;
    }

    .color-swatch-btn[hidden] {
        display: none;
    }

    .color-picker-empty {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .color-picker-value {
        display: block;
        margin-top: 8px;
    }
</style>

<script>
    (function () {
        var sizeInputs = document.querySelectorAll('.size-input');
        var totalInput = document.getElementById('total_jumlah');
        var minimumAlert = document.getElementById('minimum-order-alert');
        var orderForm = document.getElementById('order-form');
        var productSelect = document.getElementById('id_produk');
        var varianSelect = document.getElementById('id_varian');
        var mediaCetakSelect = document.getElementById('id_media_cetak');
        var kainSelect = document.getElementById('id_jenis_kain');
        var warnaSelect = document.getElementById('id_warna');
        var productNote = document.getElementById('product-category-note');
        var minimumOrder = 12;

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

            var emptyState = pickerElement.querySelector('.color-picker-empty');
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
                button.className = 'color-swatch-btn';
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
            emptyState.className = 'color-picker-empty';
            emptyState.textContent = pickerElement.getAttribute('data-empty-text') || 'Belum ada warna yang tersedia.';
            pickerElement.appendChild(emptyState);

            syncColorPicker(selectElement);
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
                    firstOption.text = '-- Pilih ' + selectElement.getAttribute('data-label') + ' --';
                } else if (!hasVisibleOption) {
                    firstOption.text = '-- Tidak ada opsi untuk produk ini --';
                } else {
                    firstOption.text = '-- Pilih ' + selectElement.getAttribute('data-label') + ' --';
                }
            }

            if (noteElement) {
                if (!productId) {
                    noteElement.textContent = 'Pilih produk dulu agar pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' menyesuaikan.';
                } else if (!hasVisibleOption) {
                    noteElement.textContent = 'Belum ada pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' untuk produk ini.';
                } else {
                    noteElement.textContent = 'Pilihan ' + selectElement.getAttribute('data-label').toLowerCase() + ' sudah menyesuaikan produk.';
                }
            }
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
                    ? '-- Tidak ada warna untuk jenis kain ini --'
                    : '-- Pilih Warna --';
            }

            if (noteElement) {
                noteElement.textContent = !kainId
                    ? 'Pilih jenis kain dulu agar warna menyesuaikan.'
                    : hasVisibleOption
                        ? 'Pilihan warna sudah menyesuaikan jenis kain.'
                        : 'Belum ada warna untuk jenis kain ini.';
            }

            syncColorPicker(warnaSelect);
        }

        function syncProductFilters() {
            var productId = productSelect.value;

            if (productNote) {
                productNote.textContent = productId
                    ? 'Pilihan detail sudah menyesuaikan produk.'
                    : 'Pilih produk dulu agar pilihan detail menyesuaikan.';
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

            totalInput.value = total;

            if (total > 0 && total < minimumOrder) {
                minimumAlert.classList.remove('d-none');
            } else {
                minimumAlert.classList.add('d-none');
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
                minimumAlert.classList.remove('d-none');
            }
        });
    })();
</script>
