<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_warna')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php foreach($warna as $w) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_warna')?>" method="post">
                    <input type="hidden" name="id_warna" value="<?php echo $w->id_warna ?>">

                    <div class="form-group mb-3">
                        <label>Nama Warna *</label>
                        <input type="text" class="form-control" name="nama_warna" value="<?php echo $w->nama_warna ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="hex_color_<?php echo $w->id_warna; ?>">Kode Warna *</label>
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <input type="color" class="form-control form-control-color js-kode-warna-picker" id="hex_color_picker_<?php echo $w->id_warna; ?>" value="<?php echo !empty($w->hex_color) ? htmlspecialchars($w->hex_color, ENT_QUOTES, 'UTF-8') : '#000000'; ?>" title="Pilih warna">
                            <input type="text" class="form-control js-kode-warna-input" id="hex_color_<?php echo $w->id_warna; ?>" name="hex_color" value="<?php echo !empty($w->hex_color) ? htmlspecialchars($w->hex_color, ENT_QUOTES, 'UTF-8') : '#000000'; ?>" placeholder="Contoh: #FF5733" pattern="^#([A-Fa-f0-9]{6})$" maxlength="50" required>
                        </div>
                        <small class="text-muted">Gunakan format hex, misalnya <code>#FF5733</code>.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label>Jenis Kain</label>
                        <select class="form-control" name="id_jenis_kain">
                            <option value="">Semua Jenis Kain</option>
                            <?php foreach ($jenis_kain as $jk): ?>
                                <option value="<?php echo $jk->id_jenis_kain; ?>" <?php echo (isset($w->id_jenis_kain) && $w->id_jenis_kain == $jk->id_jenis_kain) ? 'selected' : ''; ?>>
                                    <?php echo $jk->nama_kain; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Warna akan mengikuti jenis kain yang dipilih.</small>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_warna')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</main>

<script>
    (function () {
        var wrappers = document.querySelectorAll('form');

        Array.prototype.forEach.call(wrappers, function (form) {
            var colorInput = form.querySelector('.js-kode-warna-input');
            var colorPicker = form.querySelector('.js-kode-warna-picker');

            if (!colorInput || !colorPicker) {
                return;
            }

            colorPicker.addEventListener('input', function () {
                colorInput.value = colorPicker.value.toUpperCase();
            });

            colorInput.addEventListener('input', function () {
                var value = String(colorInput.value || '').trim();

                if (/^#([A-Fa-f0-9]{6})$/.test(value)) {
                    colorPicker.value = value;
                }
            });
        });
    })();
</script>
