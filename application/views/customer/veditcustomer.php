<div id="layoutSidenav_content">
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">

            <div class="card-header">
                <a href="<?php echo site_url('dashboard_tokokue/lihat_customer')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   

            <div class="card-body">

                <?php $c = $customer; ?>

                <form action="<?php echo site_url('dashboard_tokokue/update_customer')?>" method="post">

                    <input type="hidden" name="id" value="<?php echo $c['id'] ?>">

                    <!-- KODE CUSTOMER -->
                     <div class="form-group">
                        <label>Kode Customer</label>
                        <!-- PERBAIKAN: Ubah $c->kode_customer menjadi $c['kode_customer'] -->
                        <input type="text" class="form-control bg-light" name="kode_customer"
                               value="<?php echo isset($c['kode_customer']) ? $c['kode_customer'] : '' ?>"
                               readonly>
                    </div>

                    <div class="form-group">
                        <label>Kode Customer</label>
                        <input type="text" class="form-control" name="kode_customer"
                               value="<?php echo isset($c->kode_customer) ? $c->kode_customer : '' ?>"
                               maxlength="10" required>
                    </div>

                    <!-- NAMA CUSTOMER -->
                    <div class="mb-3">
                        <label>Nama Customer</label>
                        <input type="text" class="form-control" name="nama_customer"
                               value="<?php echo isset($c['nama_customer']) ? $c['nama_customer'] : '' ?>"
                               required>
                    </div>

                    <!-- ALAMAT -->
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="4"><?php echo isset($c->alamat) ? $c->alamat : '' ?></textarea>
                    </div>

                    <!-- NO HP (INI YANG KAMU TANYA) -->
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" class="form-control" name="no_hp"
                               value="<?php echo isset($c->no_hp) ? $c->no_hp : '' ?>">
                    </div>

                    <br>

                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-paper-plane"></i> Simpan Perubahan
                    </button>

                    <a href="<?php echo site_url('dashboard_tokokue/lihat_customer')?>"
                       class="btn btn-secondary btn-sm">Batal</a>

                </form>
            </div>
        </div>
    </div>
</div>