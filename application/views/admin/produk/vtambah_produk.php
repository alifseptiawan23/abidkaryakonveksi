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
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                
                    <div class="form-group">
                        <label for="kode_produk">Kode Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" 
                               id="kode_produk" name="kode_produk" 
                               maxlength="20" 
                               value="<?php echo !empty($kode_produk) ? $kode_produk : set_value('kode_produk'); ?>" 
                               readonly
                               required>
                        <small class="text-muted">Kode produk dibuat otomatis.</small>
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
                        <label for="deskripsi">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="4"><?php echo set_value('deskripsi'); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="harga_produk">Harga Produk <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" 
                               id="harga_produk" name="harga_produk" 
                               placeholder="Contoh: 15000" 
                               value="<?php echo set_value('harga_produk'); ?>" 
                               min="0">
                    </div>

                    <div class="form-group">
                        <label for="gambar">Gambar Produk <span class="text-danger">*</span></label>
                        <input type="file" name="gambar" id="gambar" class="form-control" 
                               accept="image/*" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max 10MB)</small>
                    </div>

                    <div class="form-group mt-3">
                        <label>Jenis Kain <span class="text-danger">*</span></label>
                        <div class="relation-check-grid">
                            <?php foreach ($jenis_kain as $jk): ?>
                                <label class="relation-check-item">
                                    <input type="checkbox" name="id_jenis_kain[]" value="<?php echo (int) $jk->id_jenis_kain; ?>">
                                    <span><?php echo htmlspecialchars($jk->nama_kain, ENT_QUOTES, 'UTF-8'); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Pilih minimal satu jenis kain. Warna tetap mengikuti jenis kain yang dipilih.</small>
                    </div>

                    <div class="form-group mt-3">
                        <label>Media Cetak</label>
                        <div class="relation-check-grid">
                            <?php foreach ($media_cetak as $mc): ?>
                                <label class="relation-check-item">
                                    <input type="checkbox" name="id_media_cetak[]" value="<?php echo (int) $mc->id_media_cetak; ?>">
                                    <span><?php echo htmlspecialchars($mc->nama_media_cetak, ENT_QUOTES, 'UTF-8'); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Bisa pilih lebih dari satu media cetak.</small>
                    </div>

                    <div class="form-group mt-3">
                        <label>Varian Baju</label>
                        <div class="relation-check-grid">
                            <?php foreach ($varian_baju as $v): ?>
                                <label class="relation-check-item">
                                    <input type="checkbox" name="id_varian[]" value="<?php echo (int) $v->id_varian; ?>">
                                    <span><?php echo htmlspecialchars($v->nama_varian, ENT_QUOTES, 'UTF-8'); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Bisa pilih lebih dari satu varian yang tersedia untuk produk ini.</small>
                    </div>

                    <div class="form-group mt-3">
                        <label>Kombinasi Warna</label>
                        <div class="relation-check-grid">
                            <?php foreach ($kombinasi_warna as $kw): ?>
                                <label class="relation-check-item">
                                    <input type="checkbox" name="id_kombinasi_warna[]" value="<?php echo (int) $kw->id_kombinasi_warna; ?>">
                                    <span><?php echo htmlspecialchars($kw->nama_kombinasi_warna, ENT_QUOTES, 'UTF-8'); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Bisa pilih lebih dari satu opsi kombinasi warna untuk produk ini.</small>
                    </div>

                    <style>
                        .relation-check-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                            gap: 10px;
                            margin-top: 8px;
                        }

                        .relation-check-item {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            min-height: 44px;
                            padding: 10px 12px;
                            border: 1px solid #dee2e6;
                            border-radius: 6px;
                            background: #fff;
                            cursor: pointer;
                        }

                        .relation-check-item input {
                            width: 16px;
                            height: 16px;
                        }
                    </style>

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
