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
                    <input type="hidden" name="id_media_cetak" value="<?php echo $mc->id_media_cetak ?>">

                    <div class="form-group mb-3">
                        <label>Nama Media Cetak *</label>
                        <input type="text" class="form-control" name="nama_media_cetak" value="<?php echo $mc->nama_media_cetak ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Kategori Produk</label>
                        <select class="form-control" name="id_kategori">
                            <option value="">Semua</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?php echo $k->id_kategori; ?>" <?php echo (isset($mc->id_kategori) && $mc->id_kategori == $k->id_kategori) ? 'selected' : ''; ?>>
                                    <?php echo $k->nama_kategori; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih "Semua" jika media cetak ini bisa dipakai untuk berbagai produk.</small>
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
