<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
       <div class="card mx-3 mt-3 admin-list-card">

          <div class="card-header">
            <div class="admin-list-toolbar">
              <div>
                <strong class="d-block">Data Customer</strong>
                <small class="text-muted">Daftar nama, alamat, dan nomor customer.</small>
              </div>
              <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_customer')?>" class="btn btn-outline-primary btn-sm"> 
                <i class="fas fa-plus"></i> Tambah Customer
              </a>
            </div>
          </div> 

          <div class="card-body">
          <div class="table-responsive">

            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode Customer</th>
                  <th>Nama Customer</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Login</th>
                  <th>Alamat</th>
                  <th>No HP</th>
                  <th width="100px" class="text-center">Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php 
                $no = 1;
                foreach($customer as $c){ 
                ?>
                <tr>
                  <td><?php echo $no++ ?></td>

                  <!-- KODE CUSTOMER -->
                  <td><?php echo htmlspecialchars(!empty($c->kode_customer) ? $c->kode_customer : '-', ENT_QUOTES, 'UTF-8'); ?></td>

                  <td><?php echo htmlspecialchars(!empty($c->nama_customer) ? $c->nama_customer : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars(!empty($c->username) ? $c->username : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars(!empty($c->email) ? $c->email : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <?php if (!empty($c->google_id)): ?>
                      <span class="badge bg-success">Google</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">Manual</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars(!empty($c->alamat) ? $c->alamat : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars(!empty($c->no_hp) ? $c->no_hp : '-', ENT_QUOTES, 'UTF-8'); ?></td>

                  <td class="text-center">
                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_customer/'.$c->id) ?>" 
                      class="btn btn-warning btn-sm">
                      <i class="fas fa-pencil"></i>                                 
                    </a> 

                    <form action="<?php echo site_url('dashboard_abidkonveksi/hapus_customer/'.$c->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus customer ini?')">
                      <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                      <button type="submit" class="btn btn-danger btn-sm mx-1"><i class="fas fa-trash"></i></button>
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
