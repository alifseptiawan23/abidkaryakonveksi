<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_media_cetak')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <?php foreach($media_cetak as $mc) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_media_cetak')?>" method="post">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <input type="hidden" name="id_media_cetak" value="<?php echo $mc->id_media_cetak ?>">

                    <div class="form-group mb-3">
                        <label>Nama Media Cetak *</label>
                        <input type="text" class="form-control" name="nama_media_cetak" value="<?php echo $mc->nama_media_cetak ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga Media Cetak</label>
                        <input type="number" class="form-control" name="harga_media_cetak" value="<?php echo isset($mc->harga_media_cetak) ? $mc->harga_media_cetak : ''; ?>" min="0">
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_media_cetak')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
