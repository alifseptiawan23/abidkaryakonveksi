<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_varian_baju')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <?php foreach($varian as $v) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_varian_baju')?>" method="post">
                    <input type="hidden" name="id_varian" value="<?php echo $v->id_varian ?>">

                    <div class="form-group mb-3">
                        <label>Nama Varian *</label>
                        <input type="text" class="form-control" name="nama_varian" value="<?php echo $v->nama_varian ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Produk</label>
                        <select class="form-control" name="id_produk">
                            <option value="">Semua Produk</option>
                            <?php foreach ($produk as $p): ?>
                                <option value="<?php echo $p->id_produk; ?>" <?php echo (isset($v->id_produk) && $v->id_produk == $p->id_produk) ? 'selected' : ''; ?>>
                                    <?php echo $p->nama_produk; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih "Semua Produk" jika varian ini bisa dipakai untuk semua produk.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga Varian</label>
                        <input type="number" class="form-control" name="harga_varian" value="<?php echo isset($v->harga_varian) ? $v->harga_varian : ''; ?>" min="0">
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_varian_baju')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
