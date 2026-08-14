<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_customer')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   
            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_customer')?>" method="post">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>

                    <!-- KODE CUSTOMER OTOMATIS (READONLY) -->
                    <div class="form-group mb-3">
                        <label>Kode Customer</label>
                        <input type="text" class="form-control" 
                               value="(Dibuat Otomatis Oleh Sistem)" 
                               readonly style="background-color: #e9ecef;">
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama_customer">Nama Customer <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_customer"
                               pattern="[A-Za-z\s]+" 
                               title="Hanya huruf dan spasi"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="alamat">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alamat" rows="3" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="no_hp">No HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="no_hp"
                               pattern="[0-9]+" 
                               title="Hanya angka"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Password Awal <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" id="password"
                               minlength="8" autocomplete="new-password" required>
                        <small class="text-muted">Minimal 8 karakter dan sampaikan kepada customer melalui saluran yang aman.</small>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Customer
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_customer')?>" 
                           class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</main>
