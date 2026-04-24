<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_ukuran')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">
                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_ukuran')?>" method="post">
                    <div class="form-group mb-3">
                        <label>Nama Ukuran *</label>
                        <input type="text" class="form-control" name="nama_ukuran" placeholder="Contoh: XL / XXL / 40" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
