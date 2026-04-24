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
                                    data-kategori="<?php echo isset($p->id_kategori) ? (int) $p->id_kategori : '' ?>"
                                    data-kategori-label="<?php echo isset($p->nama_kategori) ? htmlspecialchars($p->nama_kategori, ENT_QUOTES, 'UTF-8') : '' ?>"
                                    <?php echo ($p->id_produk == $o->id_produk) ? 'selected' : '' ?>>
                                    <?php echo $p->nama_produk ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted" id="product-category-note">Produk yang dipilih akan memfilter opsi detail secara otomatis.</small>
                    </div>

                    <!-- VARIAN -->
                    <div class="form-group">
                        <label>Varian</label>
                        <select class="form-control" name="id_varian" id="id_varian" data-label="Varian">
                            <option value="">-- Pilih Varian --</option>
                            <?php foreach($varian as $v): ?>
                                <option value="<?php echo $v->id_varian ?>" 
                                    data-kategori="<?php echo isset($v->id_kategori) ? (int) $v->id_kategori : '' ?>"
                                    <?php echo ($v->id_varian == $o->id_varian) ? 'selected' : '' ?>>
                                    <?php echo $v->nama_varian ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_varian_note">Varian umum tetap bisa dipakai untuk semua kategori produk.</small>
                    </div>

                    <!-- JENIS KAIN -->
                    <div class="form-group">
                        <label>Jenis Kain</label>
                        <select class="form-control" name="id_jenis_kain" id="id_jenis_kain" data-label="Jenis Kain" required>
                            <option value="">-- Pilih Jenis Kain --</option>
                            <?php foreach($jenis_kain as $jk): ?>
                                <option value="<?php echo $jk->id_jenis_kain ?>" 
                                    data-kategori="<?php echo isset($jk->id_kategori) ? (int) $jk->id_kategori : '' ?>"
                                    <?php echo ($jk->id_jenis_kain == $o->id_jenis_kain) ? 'selected' : '' ?>>
                                    <?php echo $jk->nama_kain ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_jenis_kain_note">Jenis kain akan difilter otomatis sesuai kategori produk.</small>
                    </div>

                    <!-- WARNA -->
                    <div class="form-group">
                        <label>Warna</label>
                        <select class="form-control" name="id_warna" id="id_warna" data-label="Warna" required>
                            <option value="">-- Pilih Warna --</option>
                            <?php foreach($warna as $w): ?>
                                <option value="<?php echo $w->id_warna ?>" 
                                    data-kategori="<?php echo isset($w->id_kategori) ? (int) $w->id_kategori : '' ?>"
                                    <?php echo ($w->id_warna == $o->id_warna) ? 'selected' : '' ?>>
                                    <?php echo $w->nama_warna ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_warna_note">Warna akan difilter otomatis sesuai kategori produk.</small>
                    </div>

                    <div class="form-group">
                        <label>Media Cetak</label>
                        <select class="form-control" name="id_media_cetak" id="id_media_cetak" data-label="Media Cetak">
                            <option value="">-- Pilih Media Cetak --</option>
                            <?php foreach($media_cetak as $mc): ?>
                                <option value="<?php echo $mc->id_media_cetak ?>" 
                                    data-kategori="<?php echo isset($mc->id_kategori) ? (int) $mc->id_kategori : '' ?>"
                                    <?php echo ($mc->id_media_cetak == $o->id_media_cetak) ? 'selected' : '' ?>>
                                    <?php echo $mc->nama_media_cetak ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted select-status-note" id="id_media_cetak_note">Media cetak akan difilter otomatis sesuai kategori produk.</small>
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
                        <small class="text-muted">Total qty akan dihitung otomatis dari seluruh ukuran. Minimal order 12 pcs.</small>
                    </div>

                    <div class="form-group">
                        <label>Total Jumlah (Qty)</label>
                        <input type="number" class="form-control form-control-sm" id="total_jumlah" 
                               value="<?php echo isset($o->jumlah) ? (int) $o->jumlah : 0; ?>" min="0" readonly>
                    </div>

                    <div class="alert alert-warning py-2 px-3 d-none" id="minimum-order-alert">
                        Minimal order adalah 12 pcs.
                    </div>

                    <div class="form-group mb-3">
                        <label>Gambar Desain</label>
                        <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar desain.</small>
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
        var productCategoryNote = document.getElementById('product-category-note');
        var minimumOrder = 12;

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
                    firstOption.text = '-- Pilih ' + selectElement.getAttribute('data-label') + ' --';
                } else if (!hasVisibleOption) {
                    firstOption.text = '-- Tidak ada opsi untuk kategori ini --';
                } else {
                    firstOption.text = '-- Pilih ' + selectElement.getAttribute('data-label') + ' --';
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

            if (productCategoryNote) {
                productCategoryNote.textContent = productCategoryLabel
                    ? 'Kategori produk aktif: ' + productCategoryLabel + '. Opsi di bawah sudah difilter otomatis.'
                    : 'Produk yang dipilih akan memfilter opsi detail secara otomatis.';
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

        productSelect.addEventListener('change', syncCategoryFilters);

        syncCategoryFilters();
        updateTotalJumlah();

        orderForm.addEventListener('submit', function (event) {
            if (updateTotalJumlah() < minimumOrder) {
                event.preventDefault();
                minimumAlert.classList.remove('d-none');
            }
        });
    })();
</script>
