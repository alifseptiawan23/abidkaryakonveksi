<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
       <div class="card mx-3 mt-3">
          <div class="card-header">
          <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_warna')?>" class="btn btn-outline-primary btn-sm"> 
              <i class="fas fa-plus"></i> Tambah Warna
          </a>
          </div> 
          <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Warna</th>
                  <th>Preview</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no = 1;
                foreach($warna as $w){ 
                ?>
                <tr>
                  <td><?php echo $no++ ?></td>
                  <td><?php echo htmlspecialchars($w->nama_warna, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <div style="display:flex; align-items:center; gap:10px;">
                      <span style="display:inline-block; width:28px; height:28px; border-radius:50%; border:1px solid #cbd5e1; background-color:<?php echo !empty($w->hex_color) ? htmlspecialchars($w->hex_color, ENT_QUOTES, 'UTF-8') : '#d1d5db'; ?>;"></span>
                      <span><?php echo !empty($w->hex_color) ? htmlspecialchars($w->hex_color, ENT_QUOTES, 'UTF-8') : '-'; ?></span>
                    </div>
                  </td>
                  <td>
                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_warna/'.$w->id_warna) ?>" 
                       class="btn btn-warning btn-sm">
                       <i class="fas fa-pencil-alt"></i>
                    </a> 
                    <form action="<?php echo site_url('dashboard_abidkonveksi/hapus_warna/'.$w->id_warna) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
