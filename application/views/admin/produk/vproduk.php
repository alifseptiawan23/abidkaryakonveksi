<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
       <div class="card mx-3 mt-3">
          <div class="card-header">
          <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_produk')?>" class="btn btn-outline-primary btn-sm"> 
              <i class="fas fa-plus"></i> Tambah Produk
          </a>
          </div> 
          <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode Produk</th>
                  <th>Nama Produk</th>
                  <th>Deskripsi</th>
                  <th>Harga</th>
                  <th>Jenis Kain</th>
                  <th>Media Cetak</th>
                  <th>Varian Baju</th>
                  <th>Kombinasi Warna</th>
                  <th>Gambar</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no = 1;
                foreach($produk as $p){ 
                ?>
                <tr>
                  <td><?php echo $no++ ?></td>
                  <td><?php echo htmlspecialchars($p->kode_produk, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($p->deskripsi, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo "Rp. " . number_format($p->harga, 0, ',', '.'); ?></td>
                  <td><?php echo !empty($p->jenis_kain) ? htmlspecialchars($p->jenis_kain, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td><?php echo !empty($p->media_cetak) ? htmlspecialchars($p->media_cetak, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td><?php echo !empty($p->varian_baju) ? htmlspecialchars($p->varian_baju, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td><?php echo !empty($p->kombinasi_warna) ? htmlspecialchars($p->kombinasi_warna, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td>
                    <img src="<?php echo base_url('assets/uploads/' . rawurlencode(basename($p->gambar))) ?>"
                         width="100" height="70" class="img-thumbnail">
                  </td>
                  <td>
                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_produk/'.$p->id_produk) ?>" 
                       class="btn btn-warning btn-sm" title="Edit Produk">
                       <i class="fas fa-pencil-alt"></i>
                    </a> 
                    <form action="<?php echo site_url('dashboard_abidkonveksi/hapus_produk/'.$p->id_produk) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                      <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                      <button type="submit" class="btn btn-danger btn-sm" title="Hapus Produk"><i class="fas fa-trash"></i></button>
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
