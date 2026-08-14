<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
       <div class="card mx-3 mt-3">
          <div class="card-header">
          <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_jenis_kain')?>" class="btn btn-outline-primary btn-sm"> 
              <i class="fas fa-plus"></i> Tambah Jenis Kain
          </a>
          </div> 
          <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Kain</th>
                  <th>Harga (per pcs)</th>
                  <th>Warna</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no = 1;
                foreach($jenis_kain as $jk){ 
                ?>
                <tr>
                  <td><?php echo $no++ ?></td>
                  <td><?php echo htmlspecialchars($jk->nama_kain, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo "Rp. " . number_format($jk->harga_kain, 0, ',', '.'); ?></td>
                  <td>
                    <?php if (!empty($jk->warna_data)): ?>
                      <div class="color-swatch-list">
                        <?php foreach (explode('||', $jk->warna_data) as $warna_item): ?>
                          <?php
                            $warna_parts = explode('::', $warna_item);
                            $warna_name = isset($warna_parts[0]) ? $warna_parts[0] : '-';
                            $warna_hex = isset($warna_parts[1]) && $warna_parts[1] !== '' ? $warna_parts[1] : '#D1D5DB';
                          ?>
                          <span class="color-swatch" style="--swatch-color: <?php echo htmlspecialchars($warna_hex, ENT_QUOTES, 'UTF-8'); ?>;" title="<?php echo htmlspecialchars($warna_name, ENT_QUOTES, 'UTF-8'); ?>"></span>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_jenis_kain/'.$jk->id_jenis_kain) ?>" 
                       class="btn btn-warning btn-sm">
                       <i class="fas fa-pencil-alt"></i>
                    </a> 
                    <form action="<?php echo site_url('dashboard_abidkonveksi/hapus_jenis_kain/'.$jk->id_jenis_kain) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                      <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>             
        </div>
      </div>
    </div>
</main>

<style>
  .color-swatch-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    min-width: 96px;
  }

  .color-swatch {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: var(--swatch-color, #d1d5db);
    display: inline-block;
  }
</style>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/Indonesian.json"
            }
        });
    });
</script>
