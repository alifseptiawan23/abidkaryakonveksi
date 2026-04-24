<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_produk')?>" method="post" enctype="multipart/form-data">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kode_produk">Kode Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control"
                                       id="kode_produk" name="kode_produk"
                                       placeholder="Contoh: PR001"
                                       pattern="[A-Za-z0-9]+"
                                       title="Hanya boleh huruf (A-Z a-z) dan angka (0-9), tanpa spasi atau simbol"
                                       maxlength="20"
                                       value="<?php echo set_value('kode_produk'); ?>"
                                       required>
                                <small class="text-muted">Hanya huruf dan angka (contoh: PR001)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_produk">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control"
                                       id="nama_produk" name="nama_produk"
                                       pattern="[A-Za-z\s]+"
                                       title="Hanya boleh huruf (A-Z a-z) dan spasi"
                                       value="<?php echo set_value('nama_produk'); ?>"
                                       required>
                                <small class="text-muted">Hanya huruf (A-Z a-z) dan spasi</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_kategori">Kategori <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_kategori" name="id_kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach($kategori as $kat): ?>
                                        <option value="<?php echo $kat->id_kategori; ?>" <?php echo set_select('id_kategori', $kat->id_kategori); ?>>
                                            <?php echo $kat->nama_kategori; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_produk_master">Produk <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_produk_master" name="id_produk_master" required>
                                    <option value="">-- Pilih Produk --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_warna">Warna <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_warna" name="id_warna" required>
                                    <option value="">-- Pilih Warna --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_jenis_kain">Jenis Kain <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_jenis_kain" name="id_jenis_kain" required>
                                    <option value="">-- Pilih Jenis Kain --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_varian">Varian <span class="text-danger">*</span></label>
                                <select class="form-control" id="id_varian" name="id_varian" required>
                                    <option value="">-- Pilih Varian --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                                  rows="4"><?php echo set_value('deskripsi'); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="harga">Harga Produk <span class="text-danger">*</span></label>
                                <input type="number" class="form-control"
                                       id="harga" name="harga"
                                       placeholder="Contoh: 15000"
                                       value="<?php echo set_value('harga'); ?>"
                                       min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gambar">Gambar Produk <span class="text-danger">*</span></label>
                                <input type="file" name="gambar" id="gambar" class="form-control"
                                       accept="image/*" required>
                                <small class="text-muted">Format: JPG, JPEG, PNG (Max 10MB)</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk')?>"
                           class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</main>
</div>

<script>
$(document).ready(function() {
    // Ketika kategori dipilih
    $('#id_kategori').change(function() {
        let id_kategori = $(this).val();

        if (id_kategori) {
            // Load produk berdasarkan kategori
            $.ajax({
                url: '<?php echo site_url("dashboard_abidkonveksi/get_produk_by_kategori"); ?>',
                type: 'POST',
                data: { id_kategori: id_kategori },
                dataType: 'json',
                success: function(data) {
                    $('#id_produk_master').html('<option value="">-- Pilih Produk --</option>');
                    $.each(data, function(i, obj) {
                        $('#id_produk_master').append('<option value="' + obj.id_produk + '">' + obj.nama_produk + '</option>');
                    });
                }
            });

            // Load warna berdasarkan kategori
            $.ajax({
                url: '<?php echo site_url("dashboard_abidkonveksi/get_warna_by_kategori"); ?>',
                type: 'POST',
                data: { id_kategori: id_kategori },
                dataType: 'json',
                success: function(data) {
                    $('#id_warna').html('<option value="">-- Pilih Warna --</option>');
                    $.each(data, function(i, obj) {
                        $('#id_warna').append('<option value="' + obj.id_warna + '">' + obj.nama_warna + '</option>');
                    });
                }
            });

            // Load jenis kain berdasarkan kategori
            $.ajax({
                url: '<?php echo site_url("dashboard_abidkonveksi/get_jenis_kain_by_kategori"); ?>',
                type: 'POST',
                data: { id_kategori: id_kategori },
                dataType: 'json',
                success: function(data) {
                    $('#id_jenis_kain').html('<option value="">-- Pilih Jenis Kain --</option>');
                    $.each(data, function(i, obj) {
                        $('#id_jenis_kain').append('<option value="' + obj.id_jenis_kain + '">' + obj.nama_kain + '</option>');
                    });
                }
            });

            // Load varian berdasarkan kategori
            $.ajax({
                url: '<?php echo site_url("dashboard_abidkonveksi/get_varian_by_kategori"); ?>',
                type: 'POST',
                data: { id_kategori: id_kategori },
                dataType: 'json',
                success: function(data) {
                    $('#id_varian').html('<option value="">-- Pilih Varian --</option>');
                    $.each(data, function(i, obj) {
                        $('#id_varian').append('<option value="' + obj.id_varian + '">' + obj.nama_varian + '</option>');
                    });
                }
            });
        } else {
            // Reset semua dropdown jika kategori tidak dipilih
            $('#id_produk_master, #id_warna, #id_jenis_kain, #id_varian').html('<option value="">-- Pilih --</option>');
        }
    });
});
</script>