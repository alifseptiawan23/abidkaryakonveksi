<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_jenis_kain')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <?php foreach($jenis_kain as $jk) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_jenis_kain')?>" method="post">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <input type="hidden" name="id_jenis_kain" value="<?php echo $jk->id_jenis_kain ?>">

                    <div class="form-group mb-3">
                        <label>Nama Kain *</label>
                        <input type="text" class="form-control" name="nama_kain" value="<?php echo $jk->nama_kain ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga (per pcs) *</label>
                        <input type="number" class="form-control" name="harga_kain" value="<?php echo ($jk->harga_kain === NULL || $jk->harga_kain === '') ? 0 : $jk->harga_kain ?>" min="0" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Warna</label>
                        <div class="color-picker" data-color-picker>
                            <?php foreach ($warna as $w): ?>
                                <?php $is_selected = in_array((int) $w->id_warna, $selected_warna, TRUE); ?>
                                <button
                                    type="button"
                                    class="color-swatch-btn <?php echo $is_selected ? 'is-selected' : ''; ?>"
                                    data-color-id="<?php echo (int) $w->id_warna; ?>"
                                    data-color-name="<?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?>"
                                    style="--swatch-color: <?php echo htmlspecialchars(!empty($w->hex_color) ? $w->hex_color : '#D1D5DB', ENT_QUOTES, 'UTF-8'); ?>;"
                                    title="<?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?>"
                                    aria-label="<?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?>"
                                ></button>
                            <?php endforeach; ?>
                        </div>
                        <div data-selected-colors></div>
                        <small class="text-muted color-picker-note">Klik warna untuk memilih atau melepas warna dari jenis kain ini.</small>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_jenis_kain')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</main>

<style>
    .color-picker {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 8px;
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

    .color-picker-note {
        display: block;
        margin-top: 8px;
    }
</style>

<script>
    (function () {
        var picker = document.querySelector('[data-color-picker]');
        var selectedContainer = document.querySelector('[data-selected-colors]');

        if (!picker || !selectedContainer) {
            return;
        }

        function syncHiddenInputs() {
            selectedContainer.innerHTML = '';

            Array.prototype.forEach.call(picker.querySelectorAll('.color-swatch-btn.is-selected'), function (button) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'id_warna[]';
                input.value = button.getAttribute('data-color-id');
                selectedContainer.appendChild(input);
            });
        }

        picker.addEventListener('click', function (event) {
            var button = event.target.closest('.color-swatch-btn');

            if (!button) {
                return;
            }

            button.classList.toggle('is-selected');
            syncHiddenInputs();
        });

        syncHiddenInputs();
    })();
</script>
