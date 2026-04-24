<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="card mx-3 mt-3">
            <div class="card-header">
                <a href="<?php echo site_url('dashboard_abidkonveksi/tambah_orders')?>" class="btn btn-outline-primary btn-sm"> 
                    <i class="fas fa-plus"></i> Tambah Order
                </a>
            </div> 

            <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Transaksi</th>
                                <th>Tanggal</th>
                                <th>Customer</th>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Media Cetak</th>
                                <th>Jenis Kain</th> <!-- Diubah dari Bahan -->
                                <th>Warna</th>
                                <th>Desain</th>
                                <th>Detail Ukuran</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $no = 1;
                            foreach($orders as $o){ 
                                $ukuran_detail = array();

                                if (!empty($o->s)) { $ukuran_detail[] = 'S: ' . $o->s; }
                                if (!empty($o->m)) { $ukuran_detail[] = 'M: ' . $o->m; }
                                if (!empty($o->l)) { $ukuran_detail[] = 'L: ' . $o->l; }
                                if (!empty($o->xl)) { $ukuran_detail[] = 'XL: ' . $o->xl; }
                                if (!empty($o->size_2xl)) { $ukuran_detail[] = '2XL: ' . $o->size_2xl; }
                                if (!empty($o->size_3xl)) { $ukuran_detail[] = '3XL: ' . $o->size_3xl; }
                                if (!empty($o->size_4xl)) { $ukuran_detail[] = '4XL: ' . $o->size_4xl; }
                                if (!empty($o->size_5xl)) { $ukuran_detail[] = '5XL: ' . $o->size_5xl; }
                            ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $o->no_transaksi ?></td>
                                <td><?php echo date('d-m-Y', strtotime($o->tanggal)) ?></td>
                                <td><?php echo $o->nama_customer ?></td>
                                <td><?php echo $o->nama_produk ?></td>
                                <td><?php echo $o->nama_varian ?></td>
                                <td><?php echo !empty($o->nama_media_cetak) ? $o->nama_media_cetak : '-'; ?></td>
                                <td><?php echo $o->nama_kain ?></td> <!-- Diubah dari nama_bahan -->
                                <td><?php echo $o->nama_warna ?></td>
                                <td>
                                    <?php if (!empty($o->gambar)): ?>
                                        <a href="<?php echo base_url('assets/uploads/' . $o->gambar); ?>" target="_blank">
                                            <img src="<?php echo base_url('assets/uploads/' . $o->gambar); ?>" alt="Desain Order" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo !empty($ukuran_detail) ? implode(', ', $ukuran_detail) : '-'; ?></td>
                                <td><?php echo isset($o->jumlah) ? $o->jumlah : '1'; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $o->status ?></span></td>
                                <td>
                                    <a href="<?php echo site_url('dashboard_abidkonveksi/cetak_orders/'.$o->id) ?>" 
                                       class="btn btn-info btn-sm"
                                       target="_blank">
                                       <i class="fas fa-print"></i>
                                    </a>

                                    <a href="<?php echo site_url('dashboard_abidkonveksi/edit_orders/'.$o->id) ?>" 
                                       class="btn btn-warning btn-sm">
                                       <i class="fas fa-pencil"></i>
                                    </a> 

                                    <a href="<?php echo site_url('dashboard_abidkonveksi/hapus_orders/'.$o->id) ?>" 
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
        "order": [[1, "desc"]], // kolom ke-1 = No Transaksi
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/Indonesian.json"
        }
    });
});
</script>
