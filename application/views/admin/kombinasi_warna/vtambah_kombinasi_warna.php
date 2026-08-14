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
                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_kombinasi_warna')?>" method="post">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <div class="form-group mb-3">
                        <label>Nama Kombinasi Warna *</label>
                        <input type="text" class="form-control" name="nama_kombinasi_warna" placeholder="Contoh: Kombinasi 2 Warna" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Harga</label>
                        <input type="number" class="form-control" name="harga_kombinasi_warna" placeholder="Opsional" min="0">
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_kombinasi_warna')?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
