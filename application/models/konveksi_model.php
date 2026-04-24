<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class Konveksi_model extends CI_Model
{
    // ====================== PRODUK (GENERIC) ======================
    function lihat_data()
    {
        $this->db->select('
            produk.*,
            kategori.nama_kategori
        ');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        return $this->db->get();
    }
    
    function simpan_data($data)
    {
        return $this->db->insert('produk', $data);
    }

    function hapus_data($idproduk)
    {
        $this->db->where('id_produk', $idproduk);
        return $this->db->delete('produk');
    }

    function edit_data($where, $table)
    {
        return $this->db->get_where($table, $where);
    }
    
    function update_data($where, $data, $table)
    {
        $this->db->where($where);
        return $this->db->update($table, $data);	
    }
	
    // ====================== CUSTOMER ======================
    
    // Generate Kode Customer Otomatis
    public function generate_kode_customer() 
    {
        $this->db->select_max('kode_customer');
        $this->db->like('kode_customer', 'CUST-');
        $query = $this->db->get('customer');
        $hasil = $query->row();

        if ($hasil->kode_customer != null) {
            // CUST-005 -> ambil '005', ubah ke integer, tambah 1
            $angka_terakhir = (int) substr($hasil->kode_customer, 5);
            $angka_baru = $angka_terakhir + 1;
        } else {
            $angka_baru = 1; // Jika kosong mulai dari 1
        }

        return 'CUST-' . str_pad($angka_baru, 3, "0", STR_PAD_LEFT);
    }

    function lihat_customer()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('customer'); 
    }

    function simpan_customer($data)
    {
        return $this->db->insert('customer', $data);
    }

    function hapus_customer($idcustomer)
    {
        $this->db->where('id', $idcustomer);
        return $this->db->delete('customer');
    }

    // ====================== ORDERS (TRANSAKSI) ======================
    
    // Melihat daftar transaksi (Header)
    public function lihat_orders()
    {
        $this->db->select('
            orders.*, 
            customer.nama_customer, 
            customer.kode_customer,
            produk.nama_produk,
            varian_baju.nama_varian,
            media_cetak.nama_media_cetak,
            jenis_kain.nama_kain,
            warna.nama_warna,
            order_details.gambar,
            order_details.s,
            order_details.m,
            order_details.l,
            order_details.xl,
            order_details.`2xl` AS size_2xl,
            order_details.`3xl` AS size_3xl,
            order_details.`4xl` AS size_4xl,
            order_details.`5xl` AS size_5xl,
            order_details.jumlah,
            order_details.id_detail
        ');
        $this->db->from('orders');
        $this->db->join('customer', 'customer.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get();
    }

    public function get_order_by_id($id)
    {
        $this->db->select('
            orders.*, 
            order_details.id_detail,
            order_details.id_produk,
            order_details.id_varian,
            order_details.id_media_cetak,
            order_details.id_jenis_kain,
            order_details.id_warna,
            order_details.gambar,
            order_details.s,
            order_details.m,
            order_details.l,
            order_details.xl,
            order_details.`2xl` AS size_2xl,
            order_details.`3xl` AS size_3xl,
            order_details.`4xl` AS size_4xl,
            order_details.`5xl` AS size_5xl,
            order_details.jumlah
        ');
        $this->db->from('orders');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->where('orders.id', $id);
        return $this->db->get();
    }

    public function get_order_invoice($id)
    {
        $this->db->select('
            orders.*,
            customer.kode_customer,
            customer.nama_customer,
            customer.alamat,
            customer.no_hp,
            order_details.id_detail,
            order_details.gambar,
            order_details.jumlah,
            order_details.s,
            order_details.m,
            order_details.l,
            order_details.xl,
            order_details.`2xl` AS size_2xl,
            order_details.`3xl` AS size_3xl,
            order_details.`4xl` AS size_4xl,
            order_details.`5xl` AS size_5xl,
            produk.nama_produk,
            jenis_kain.nama_kain,
            warna.nama_warna,
            varian_baju.nama_varian,
            media_cetak.nama_media_cetak
        ');
        $this->db->from('orders');
        $this->db->join('customer', 'customer.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->where('orders.id', $id);
        return $this->db->get();
    }

    // Melihat isi detail dari transaksi (Item Baju)
    public function lihat_order_details($id_order)
    {
        $this->db->select('
            order_details.*, 
            produk.nama_produk, 
            jenis_kain.nama_kain, 
            warna.nama_warna, 
            varian_baju.nama_varian,
            media_cetak.nama_media_cetak
        ');
        $this->db->from('order_details');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->where('order_details.id_order', $id_order);
        
        return $this->db->get();
    }

    // Menyimpan data Header Order
    public function simpan_orders($data)
    {
        $this->db->insert('orders', $data);
        return $this->db->insert_id();
    }

    // Menyimpan data Detail Item Order
    public function simpan_order_details($data)
    {
        return $this->db->insert('order_details', $data);
    }

    // Menghapus Order (Order Details akan otomatis terhapus karena di DB ada ON DELETE CASCADE)
    public function hapus_orders($id_order)
    {
        $this->db->where('id', $id_order);
        return $this->db->delete('orders');
    }

    // ================== MASTER DATA ==================

    public function lihat_kategori()
    {
        $this->db->order_by('nama_kategori', 'ASC');
        return $this->db->get('kategori');
    }

    public function get_kategori_by_id($id_kategori)
    {
        return $this->db
            ->where('id_kategori', (int) $id_kategori)
            ->get('kategori')
            ->row();
    }

    // Mengganti tabel bahan menjadi jenis_kain sesuai database
    public function lihat_jenis_kain()
    {
        $this->db->select('jenis_kain.*, kategori.nama_kategori');
        $this->db->from('jenis_kain');
        $this->db->join('kategori', 'kategori.id_kategori = jenis_kain.id_kategori', 'left');
        $this->db->order_by('jenis_kain.nama_kain', 'ASC');
        return $this->db->get();
    }

    public function lihat_warna()
    {
        $this->db->select('warna.*, kategori.nama_kategori');
        $this->db->from('warna');
        $this->db->join('kategori', 'kategori.id_kategori = warna.id_kategori', 'left');
        $this->db->order_by('warna.nama_warna', 'ASC');
        return $this->db->get();
    }

    public function lihat_ukuran()
    {
        return $this->db->get('ukuran');
    }

    // Menambahkan tabel varian_baju sesuai database
    public function lihat_varian_baju()
    {
        $this->db->select('varian_baju.*, kategori.nama_kategori');
        $this->db->from('varian_baju');
        $this->db->join('kategori', 'kategori.id_kategori = varian_baju.id_kategori', 'left');
        $this->db->order_by('varian_baju.nama_varian', 'ASC');
        return $this->db->get();
    }

    public function lihat_media_cetak()
    {
        $this->db->select('media_cetak.*, kategori.nama_kategori');
        $this->db->from('media_cetak');
        $this->db->join('kategori', 'kategori.id_kategori = media_cetak.id_kategori', 'left');
        $this->db->order_by('media_cetak.nama_media_cetak', 'ASC');
        return $this->db->get();
    }

    public function record_exists($table, $primary_key, $id)
    {
        if ($id === NULL || $id === '') {
            return FALSE;
        }

        return $this->db
            ->where($primary_key, (int) $id)
            ->count_all_results($table) > 0;
    }

    public function get_reference_category_id($table, $primary_key, $id, $category_column = 'id_kategori')
    {
        if ($id === NULL || $id === '') {
            return NULL;
        }

        $row = $this->db
            ->select($category_column)
            ->where($primary_key, (int) $id)
            ->get($table)
            ->row();

        if (!$row || !isset($row->$category_column)) {
            return NULL;
        }

        return $row->$category_column !== NULL ? (int) $row->$category_column : NULL;
    }

    public function get_products_catalog($limit = NULL)
    {
        $this->db->select('
            produk.id_produk,
            produk.kode_produk,
            produk.nama_produk,
            produk.id_kategori,
            produk.deskripsi,
            produk.harga,
            produk.gambar,
            kategori.nama_kategori
        ');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('produk.created_at', 'DESC');
        $this->db->order_by('produk.id_produk', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get();
    }

    public function get_product_by_id($id_produk)
    {
        return $this->db
            ->select('
                produk.*,
                kategori.nama_kategori
            ')
            ->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left')
            ->where('id_produk', (int) $id_produk)
            ->get('produk')
            ->row();
    }

    public function get_customer_orders($id_customer, $limit = NULL)
    {
        $this->db->select('
            orders.id,
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            order_details.gambar,
            order_details.jumlah,
            order_details.s,
            order_details.m,
            order_details.l,
            order_details.xl,
            order_details.`2xl` AS size_2xl,
            order_details.`3xl` AS size_3xl,
            order_details.`4xl` AS size_4xl,
            order_details.`5xl` AS size_5xl,
            produk.nama_produk,
            varian_baju.nama_varian,
            media_cetak.nama_media_cetak,
            jenis_kain.nama_kain,
            warna.nama_warna
        ');
        $this->db->from('orders');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->where('orders.id_customer', (int) $id_customer);
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get();
    }

    public function get_customer_order_summary($id_customer)
    {
        $this->db->select("
            COUNT(*) AS total_orders,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
            SUM(CASE WHEN status IN ('Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Proses') THEN 1 ELSE 0 END) AS aktif,
            SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) AS batal
        ", FALSE);
        $this->db->from('orders');
        $this->db->where('id_customer', (int) $id_customer);

        return $this->db->get()->row();
    }

    public function get_recent_orders($limit = 6)
    {
        $this->db->select('orders.no_transaksi, orders.tanggal, orders.status, customer.nama_customer, produk.nama_produk');
        $this->db->from('orders');
        $this->db->join('customer', 'customer.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        $this->db->limit((int) $limit);

        return $this->db->get();
    }

    public function get_admin_dashboard_summary()
    {
        $summary = new stdClass();

        $summary->total_produk = (int) $this->db->count_all('produk');
        $summary->total_customer = (int) $this->db->count_all('customer');
        $summary->total_order = (int) $this->db->count_all('orders');

        $qty_row = $this->db
            ->select('COALESCE(SUM(jumlah), 0) AS total_qty', FALSE)
            ->get('order_details')
            ->row();
        $summary->total_qty = isset($qty_row->total_qty) ? (int) $qty_row->total_qty : 0;

        $status_row = $this->db->select("
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
            SUM(CASE WHEN status IN ('Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Proses') THEN 1 ELSE 0 END) AS aktif,
            SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) AS batal
        ", FALSE)->get('orders')->row();

        $summary->order_selesai = isset($status_row->selesai) ? (int) $status_row->selesai : 0;
        $summary->order_aktif = isset($status_row->aktif) ? (int) $status_row->aktif : 0;
        $summary->order_batal = isset($status_row->batal) ? (int) $status_row->batal : 0;

        $summary->order_bulan_ini = (int) $this->db
            ->where('MONTH(tanggal)', date('n'), FALSE)
            ->where('YEAR(tanggal)', date('Y'), FALSE)
            ->count_all_results('orders');

        $qty_month_row = $this->db
            ->select('COALESCE(SUM(order_details.jumlah), 0) AS qty_bulan_ini', FALSE)
            ->from('orders')
            ->join('order_details', 'order_details.id_order = orders.id', 'left')
            ->where('MONTH(orders.tanggal)', date('n'), FALSE)
            ->where('YEAR(orders.tanggal)', date('Y'), FALSE)
            ->get()
            ->row();
        $summary->qty_bulan_ini = isset($qty_month_row->qty_bulan_ini) ? (int) $qty_month_row->qty_bulan_ini : 0;

        return $summary;
    }

    public function get_admin_monthly_sales($year = NULL)
    {
        $selected_year = $year !== NULL ? (int) $year : (int) date('Y');

        $this->db->select("
            MONTH(orders.tanggal) AS bulan,
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty
        ", FALSE);
        $this->db->from('orders');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->where('YEAR(orders.tanggal)', $selected_year, FALSE);
        $this->db->group_by('MONTH(orders.tanggal)');
        $this->db->order_by('MONTH(orders.tanggal)', 'ASC', FALSE);

        return $this->db->get();
    }

    public function get_dashboard_orders($limit = 8)
    {
        $this->db->select('
            orders.id,
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            customer.nama_customer,
            customer.kode_customer,
            produk.nama_produk,
            varian_baju.nama_varian,
            jenis_kain.nama_kain,
            warna.nama_warna,
            order_details.jumlah
        ');
        $this->db->from('orders');
        $this->db->join('customer', 'customer.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        $this->db->limit((int) $limit);

        return $this->db->get();
    }

    // Generic Master CRUD
    public function simpan_master($data, $table)
    {
        return $this->db->insert($table, $data);
    }

    public function hapus_master($where, $table)
    {
        $this->db->where($where);
        return $this->db->delete($table);
    }

}
?>
