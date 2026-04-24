<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-4 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk')?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a> 
            </div>   
            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo site_url('dashboard_abidkonveksi/simpan_produk')?>" method="post" enctype="multipart/form-data">
                
                    <div class="form-group">
                        <label for="kode_produk">Kode Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" 
                               id="kode_produk" name="kode_produk" 
                               placeholder="Contoh: PR001" 
                               pattern="[A-Za-z0-9]+" 
                               title="Hanya boleh huruf (A-Z a-z) dan angka (0-9), tanpa spasi atau simbol"
                               maxlength="20" 
                               value="<?php echo set_value('kode_produk'); ?>" 
                               required>
                        <small class="text-muted">Hanya huruf dan angka (contoh: PR001)</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_produk">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" 
                               id="nama_produk" name="nama_produk" 
                               pattern="[A-Za-z\s]+" 
                               title="Hanya boleh huruf (A-Z a-z) dan spasi"
                               value="<?php echo set_value('nama_produk'); ?>" 
                               required>
                        <small class="text-muted">Hanya huruf (A-Z a-z) dan spasi</small>
                    </div>

                    <div class="form-group">
                        <label for="id_kategori">Kategori Produk <span class="text-danger">*</span></label>
                        <select class="form-control" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?php echo $k->id_kategori; ?>" <?php echo set_value('id_kategori') == $k->id_kategori ? 'selected' : ''; ?>>
                                    <?php echo $k->nama_kategori; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Kategori diambil dari master tabel kategori.</small>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="4"><?php echo set_value('deskripsi'); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga Produk <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" 
                               id="harga" name="harga" 
                               placeholder="Contoh: 15000" 
                               value="<?php echo set_value('harga'); ?>" 
                               min="0">
                    </div>

                    <div class="form-group">
                        <label for="gambar">Gambar Produk <span class="text-danger">*</span></label>
                        <input type="file" name="gambar" id="gambar" class="form-control" 
                               accept="image/*" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max 10MB)</small>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </button>
                        <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk')?>" 
                           class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</main>
</div>
