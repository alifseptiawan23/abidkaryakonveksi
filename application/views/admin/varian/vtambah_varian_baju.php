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
                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_varian_baju')?>" method="post">
                    <div class="form-group mb-3">
                        <label>Nama Varian *</label>
                        <input type="text" class="form-control" name="nama_varian" placeholder="Contoh: Lengan Panjang / Lengan Pendek" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Produk</label>
                        <select class="form-control" name="id_produk">
                            <option value="">Semua Produk</option>
                            <?php foreach ($produk as $p): ?>
                                <option value="<?php echo $p->id_produk; ?>"><?php echo $p->nama_produk; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih "Semua Produk" jika varian ini bisa dipakai untuk semua produk.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga Varian</label>
                        <input type="number" class="form-control" name="harga_varian" placeholder="Opsional" min="0">
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_varian_baju')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
