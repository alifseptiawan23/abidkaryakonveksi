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
                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_jenis_kain')?>" method="post">
                    <div class="form-group mb-3">
                        <label>Nama Kain *</label>
                        <input type="text" class="form-control" name="nama_kain" placeholder="Contoh: Cotton Combed 30s" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga (per meter/satuan) *</label>
                        <input type="number" class="form-control" name="harga_kain" placeholder="Masukkan harga" >
                    </div>

                    <div class="form-group mb-3">
                        <label>Kategori Produk</label>
                        <select class="form-control" name="id_kategori">
                            <option value="">Semua</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?php echo $k->id_kategori; ?>"><?php echo $k->nama_kategori; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih "Semua" jika kain ini bisa dipakai untuk berbagai produk.</small>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_jenis_kain')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
