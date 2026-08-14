<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_kombinasi_warna')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <?php foreach($kombinasi_warna as $kw) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_kombinasi_warna')?>" method="post">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <input type="hidden" name="id_kombinasi_warna" value="<?php echo $kw->id_kombinasi_warna ?>">

                    <div class="form-group mb-3">
                        <label>Nama Kombinasi Warna *</label>
                        <input type="text" class="form-control" name="nama_kombinasi_warna" value="<?php echo htmlspecialchars($kw->nama_kombinasi_warna, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga</label>
                        <input type="number" class="form-control" name="harga_kombinasi_warna" value="<?php echo isset($kw->harga_kombinasi_warna) ? $kw->harga_kombinasi_warna : ''; ?>" min="0">
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_kombinasi_warna')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
