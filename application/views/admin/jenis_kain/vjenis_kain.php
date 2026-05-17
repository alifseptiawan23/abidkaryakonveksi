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
                  <th>Harga (per meter/satuan)</th>
                  <th>Produk</th>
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
                  <td><?php echo $jk->nama_kain ?></td>
                  <td><?php echo "Rp. " . number_format($jk->harga_kain, 0, ',', '.'); ?></td>
                  <td><?php echo !empty($jk->nama_produk) ? $jk->nama_produk : 'Semua Produk'; ?></td>
                  <td>
                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_jenis_kain/'.$jk->id_jenis_kain) ?>" 
                       class="btn btn-warning btn-sm">
                       <i class="fas fa-pencil-alt"></i>
                    </a> 
                    <a href="<?php echo site_url('dashboard_abidkonveksi/hapus_jenis_kain/'.$jk->id_jenis_kain) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                       <i class="fas fa-trash"></i>
                    </a>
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
