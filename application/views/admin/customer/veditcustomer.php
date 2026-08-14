<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <div class="card mx-4 mt-3">
                <div class="card-header">
                    <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_customer') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <?php $c = is_array($customer) ? $customer : array(); ?>

                    <?php if (empty($c)): ?>
                        <div class="alert alert-warning">Data customer tidak ditemukan.</div>
                    <?php else: ?>
                        <form action="<?php echo site_url('dashboard_abidkonveksi/update_customer') ?>" method="post">
                            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $c['id']; ?>">

                            <div class="form-group mb-3">
                                <label>Kode Customer</label>
                                <input type="text" class="form-control bg-light"
                                       value="<?php echo htmlspecialchars(!empty($c['kode_customer']) ? $c['kode_customer'] : '-', ENT_QUOTES, 'UTF-8'); ?>"
                                       readonly>
                                <small class="text-muted">Kode ini dibuat dari ID user.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label>Nama Customer <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_customer"
                                       value="<?php echo htmlspecialchars(!empty($c['nama_customer']) ? $c['nama_customer'] : '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat" rows="4"><?php echo htmlspecialchars(!empty($c['alamat']) ? $c['alamat'] : '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label>No HP / WhatsApp</label>
                                <input type="text" class="form-control" name="no_hp"
                                       value="<?php echo htmlspecialchars(!empty($c['no_hp']) ? $c['no_hp'] : '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>

                            <a href="<?php echo site_url('dashboard_abidkonveksi/lihat_customer') ?>" class="btn btn-secondary btn-sm">Batal</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
