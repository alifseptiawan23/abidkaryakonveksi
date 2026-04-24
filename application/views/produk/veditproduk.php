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

                <?php foreach ($produk as $p) { ?>
                <form action="<?php echo site_url('dashboard_abidkonveksi/update_produk')?>" method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <input type="hidden" name="id_produk" value="<?php echo $p->id_produk?>">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="kode_produk">Kode Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_produk" name="kode_produk" 
                               value="<?php echo $p->kode_produk?>" readonly style="background-color: #e9ecef;">
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama_produk">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                               value="<?php echo $p->nama_produk?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="id_kategori">Kategori Produk <span class="text-danger">*</span></label>
                        <select class="form-control" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?php echo $k->id_kategori; ?>" <?php echo (isset($p->id_kategori) && (int) $p->id_kategori === (int) $k->id_kategori) ? 'selected' : ''; ?>>
                                    <?php echo $k->nama_kategori; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Kategori diambil dari master tabel kategori.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="harga">Harga Produk <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="harga" name="harga" 
                               value="<?php echo $p->harga?>" min="0" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="deskripsi">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5"><?php echo $p->deskripsi; ?></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="gambar">Gambar Saat Ini</label> <br>
                        <img src="<?php echo base_url()?>assets/uploads/<?=$p->gambar; ?>" 
                             height="150" width="150" class="img-thumbnail">
                    </div>

                    <div class="form-group mb-3">
                        <label for="gambar_baru">Upload Gambar Baru (Opsional)</label>
                        <input type="file" class="form-control" id="gambar_baru" name="gambar" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max 10MB)</small>
                    </div> 

                    <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Simpan Perubahan
                    </button>
                    <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_produk')?>" 
                       class="btn btn-secondary">Batal</a>
                    </div>
                </form>
                <?php } ?>
            </div>
     </div>
    </div>
</main>
</div>
