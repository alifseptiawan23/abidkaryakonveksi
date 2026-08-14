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
        $this->db->select('produk.*, produk.harga_produk AS harga');
        $this->db->from('produk');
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
        $next_id = ((int) $this->db->select_max('id')->get('users')->row()->id) + 1;
        return 'USR-' . str_pad($next_id, 3, "0", STR_PAD_LEFT);
    }

    public function generate_kode_produk()
    {
        $this->db->select_max('kode_produk');
        $this->db->like('kode_produk', 'PR');
        $query = $this->db->get('produk');
        $hasil = $query->row();

        if (!empty($hasil->kode_produk)) {
            $angka_terakhir = (int) preg_replace('/[^0-9]/', '', $hasil->kode_produk);
            $angka_baru = $angka_terakhir + 1;
        } else {
            $angka_baru = 1;
        }

        return 'PR' . str_pad($angka_baru, 3, '0', STR_PAD_LEFT);
    }

    function lihat_customer()
    {
        $this->db->select("
            id,
            CONCAT('USR-', LPAD(id, 3, '0')) AS kode_customer,
            COALESCE(NULLIF(nama_lengkap, ''), username) AS nama_customer,
            alamat,
            no_wa AS no_hp
        ", FALSE);
        $this->db->where('role', 'user');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('users');
    }

    function simpan_customer($data)
    {
        return $this->db->insert('users', array(
            'username' => strtolower(preg_replace('/[^a-z0-9_]/i', '', isset($data['nama_customer']) ? $data['nama_customer'] : 'user')),
            'password' => password_hash(
                isset($data['password']) && strlen((string) $data['password']) >= 8
                    ? (string) $data['password']
                    : bin2hex(random_bytes(16)),
                PASSWORD_DEFAULT
            ),
            'role' => 'user',
            'nama_lengkap' => isset($data['nama_customer']) ? $data['nama_customer'] : '',
            'alamat' => isset($data['alamat']) ? $data['alamat'] : '',
            'no_wa' => isset($data['no_hp']) ? $data['no_hp'] : NULL
        ));
    }

    function hapus_customer($idcustomer)
    {
        $this->db->where('id', $idcustomer);
        $this->db->where('role', 'user');
        return $this->db->delete('users');
    }

    // ====================== ORDERS (TRANSAKSI) ======================
    
    // Melihat daftar transaksi (Header)
    public function lihat_orders()
    {
        $this->db->select('
            orders.*, 
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            CONCAT("USR-", LPAD(users.id, 3, "0")) AS kode_customer,
            produk.nama_produk,
            varian_baju.nama_varian,
            kombinasi_warna.nama_kombinasi_warna,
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
            order_details.harga_produk,
            order_details.harga_jenis_kain,
            order_details.harga_media_cetak,
            order_details.harga_varian,
            order_details.harga_kombinasi_warna,
            order_details.harga_lain_lain,
            order_details.keterangan_lain_lain,
            order_details.harga_satuan,
            order_details.subtotal,
            order_details.id_detail
        ');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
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
            order_details.id_kombinasi_warna,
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
            order_details.jumlah,
            order_details.harga_produk,
            order_details.harga_jenis_kain,
            order_details.harga_media_cetak,
            order_details.harga_varian,
            order_details.harga_kombinasi_warna,
            order_details.harga_lain_lain,
            order_details.keterangan_lain_lain,
            order_details.harga_satuan,
            order_details.subtotal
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
            CONCAT("USR-", LPAD(users.id, 3, "0")) AS kode_customer,
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            users.alamat,
            users.no_wa AS no_hp,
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
            order_details.harga_produk,
            order_details.harga_jenis_kain,
            order_details.harga_media_cetak,
            order_details.harga_varian,
            order_details.harga_kombinasi_warna,
            order_details.harga_lain_lain,
            order_details.keterangan_lain_lain,
            order_details.harga_satuan,
            order_details.subtotal,
            produk.nama_produk,
            jenis_kain.nama_kain,
            warna.nama_warna,
            varian_baju.nama_varian,
            kombinasi_warna.nama_kombinasi_warna,
            media_cetak.nama_media_cetak
        ');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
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
            kombinasi_warna.nama_kombinasi_warna,
            media_cetak.nama_media_cetak
        ');
        $this->db->from('order_details');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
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

    public function update_order_totals($id_order, $total_qty, $total_harga)
    {
        return $this->db
            ->where('id', (int) $id_order)
            ->update('orders', array(
                'total_qty' => (int) $total_qty,
                'total_harga' => (float) $total_harga
            ));
    }

    public function get_order_price_components($id_produk, $id_jenis_kain, $id_media_cetak, $id_varian, $id_kombinasi_warna)
    {
        return array(
            'harga_produk' => $this->get_master_price('produk', 'id_produk', $id_produk, 'harga_produk'),
            'harga_jenis_kain' => $this->get_master_price('jenis_kain', 'id_jenis_kain', $id_jenis_kain, 'harga_kain'),
            'harga_media_cetak' => $this->get_master_price('media_cetak', 'id_media_cetak', $id_media_cetak, 'harga_media_cetak'),
            'harga_varian' => $this->get_master_price('varian_baju', 'id_varian', $id_varian, 'harga_varian'),
            'harga_kombinasi_warna' => $this->get_master_price('kombinasi_warna', 'id_kombinasi_warna', $id_kombinasi_warna, 'harga_kombinasi_warna')
        );
    }

    public function calculate_order_price($components, $jumlah, $harga_lain_lain = 0)
    {
        $harga_satuan = 0;

        foreach (array('harga_produk', 'harga_jenis_kain', 'harga_media_cetak', 'harga_varian', 'harga_kombinasi_warna') as $field) {
            $harga_satuan += isset($components[$field]) ? (float) $components[$field] : 0;
        }

        $harga_satuan += max(0, (float) $harga_lain_lain);
        $jumlah = max(0, (int) $jumlah);

        return array(
            'harga_satuan' => $harga_satuan,
            'subtotal' => $harga_satuan * $jumlah
        );
    }

    private function get_master_price($table, $primary_key, $id, $price_column)
    {
        if ($id === NULL || $id === '') {
            return 0;
        }

        $row = $this->db
            ->select('COALESCE(' . $price_column . ', 0) AS harga', FALSE)
            ->where($primary_key, (int) $id)
            ->get($table)
            ->row();

        return $row && isset($row->harga) ? (float) $row->harga : 0;
    }

    // Menghapus Order (Order Details akan otomatis terhapus karena di DB ada ON DELETE CASCADE)
    public function hapus_orders($id_order)
    {
        $this->db->where('id', $id_order);
        return $this->db->delete('orders');
    }

    // ================== MASTER DATA ==================

    public function lihat_jenis_kain()
    {
        $this->db->select('jenis_kain.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_jenis_kain.id_produk ORDER BY produk_jenis_kain.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('jenis_kain');
        $this->db->join('produk_jenis_kain', 'produk_jenis_kain.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_jenis_kain.id_produk', 'left');
        $this->db->group_by('jenis_kain.id_jenis_kain');
        $this->db->order_by('jenis_kain.nama_kain', 'ASC');
        return $this->db->get();
    }

    public function lihat_warna()
    {
        $this->db->select('warna.*');
        $this->db->select('GROUP_CONCAT(DISTINCT jenis_kain.id_jenis_kain ORDER BY jenis_kain.nama_kain SEPARATOR ",") AS kain_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT jenis_kain.nama_kain ORDER BY jenis_kain.nama_kain SEPARATOR ", ") AS nama_kain', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk_jenis_kain.id_produk ORDER BY produk_jenis_kain.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('warna');
        $this->db->join('jenis_kain_warna', 'jenis_kain_warna.id_warna = warna.id_warna', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = jenis_kain_warna.id_jenis_kain', 'left');
        $this->db->join('produk_jenis_kain', 'produk_jenis_kain.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_jenis_kain.id_produk', 'left');
        $this->db->group_by('warna.id_warna');
        $this->db->order_by('warna.nama_warna', 'ASC');
        return $this->db->get();
    }

    public function lihat_ukuran()
    {
        return $this->db->get('ukuran');
    }

    public function lihat_varian_baju()
    {
        $this->db->select('varian_baju.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_varian_baju.id_produk ORDER BY produk_varian_baju.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('varian_baju');
        $this->db->join('produk_varian_baju', 'produk_varian_baju.id_varian = varian_baju.id_varian', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_varian_baju.id_produk', 'left');
        $this->db->group_by('varian_baju.id_varian');
        $this->db->order_by('varian_baju.nama_varian', 'ASC');
        return $this->db->get();
    }

    public function lihat_kombinasi_warna()
    {
        $this->db->select('kombinasi_warna.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_kombinasi_warna.id_produk ORDER BY produk_kombinasi_warna.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('kombinasi_warna');
        $this->db->join('produk_kombinasi_warna', 'produk_kombinasi_warna.id_kombinasi_warna = kombinasi_warna.id_kombinasi_warna', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_kombinasi_warna.id_produk', 'left');
        $this->db->group_by('kombinasi_warna.id_kombinasi_warna');
        $this->db->order_by('kombinasi_warna.nama_kombinasi_warna', 'ASC');
        return $this->db->get();
    }

    public function lihat_media_cetak()
    {
        $this->db->select('media_cetak.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_media_cetak.id_produk ORDER BY produk_media_cetak.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('media_cetak');
        $this->db->join('produk_media_cetak', 'produk_media_cetak.id_media_cetak = media_cetak.id_media_cetak', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_media_cetak.id_produk', 'left');
        $this->db->group_by('media_cetak.id_media_cetak');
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

    public function is_warna_related_to_jenis_kain($id_warna, $id_jenis_kain)
    {
        return $this->db
            ->where('id_warna', (int) $id_warna)
            ->where('id_jenis_kain', (int) $id_jenis_kain)
            ->count_all_results('jenis_kain_warna') > 0;
    }

    public function is_related_to_product($relation_table, $relation_column, $relation_id, $id_produk)
    {
        if ($relation_id === NULL || $relation_id === '') {
            return TRUE;
        }

        return $this->db
            ->where('id_produk', (int) $id_produk)
            ->where($relation_column, (int) $relation_id)
            ->count_all_results($relation_table) > 0;
    }

    public function get_products_catalog($limit = NULL)
    {
        $this->db->select('
            produk.id_produk,
            produk.kode_produk,
            produk.nama_produk,
            produk.deskripsi,
            produk.harga_produk AS harga,
            produk.gambar
        ');
        $this->db->from('produk');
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
                produk.harga_produk AS harga
            ')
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
            orders.payment_status,
            orders.price_locked_at,
            orders.payment_completed_at,
            (SELECT COALESCE(SUM(op.gross_amount), 0)
                FROM order_payments op
                WHERE op.id_order = orders.id
                  AND op.transaction_status IN (\'capture\', \'settlement\')
                  AND (op.fraud_status IS NULL OR op.fraud_status NOT IN (\'challenge\', \'deny\'))
            ) AS paid_amount,
            orders.total_qty,
            orders.total_harga,
            orders.catatan_order,
            users.username,
            users.nama_lengkap,
            users.email,
            users.alamat,
            users.no_wa,
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            CONCAT("USR-", LPAD(users.id, 3, "0")) AS kode_customer,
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
            order_details.harga_produk,
            order_details.harga_jenis_kain,
            order_details.harga_media_cetak,
            order_details.harga_varian,
            order_details.harga_kombinasi_warna,
            order_details.harga_lain_lain,
            order_details.keterangan_lain_lain,
            order_details.harga_satuan,
            order_details.subtotal,
            produk.nama_produk,
            varian_baju.nama_varian,
            kombinasi_warna.nama_kombinasi_warna,
            media_cetak.nama_media_cetak,
            jenis_kain.nama_kain,
            warna.nama_warna
        ');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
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
            SUM(CASE WHEN status IN ('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan') THEN 1 ELSE 0 END) AS aktif,
            SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) AS batal
        ", FALSE);
        $this->db->from('orders');
        $this->db->where('id_customer', (int) $id_customer);

        return $this->db->get()->row();
    }

    public function get_recent_orders($limit = 6)
    {
        $this->db->select('orders.no_transaksi, orders.tanggal, orders.status, COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer, produk.nama_produk', FALSE);
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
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
        $summary->total_customer = (int) $this->db->where('role', 'user')->count_all_results('users');
        $summary->total_order = (int) $this->db->count_all('orders');

        $qty_row = $this->db
            ->select('COALESCE(SUM(jumlah), 0) AS total_qty', FALSE)
            ->get('order_details')
            ->row();
        $summary->total_qty = isset($qty_row->total_qty) ? (int) $qty_row->total_qty : 0;

        $status_row = $this->db->select("
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
            SUM(CASE WHEN status IN ('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan') THEN 1 ELSE 0 END) AS aktif,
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
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            CONCAT("USR-", LPAD(users.id, 3, "0")) AS kode_customer,
            produk.nama_produk,
            varian_baju.nama_varian,
            kombinasi_warna.nama_kombinasi_warna,
            jenis_kain.nama_kain,
            warna.nama_warna,
            order_details.jumlah
        ');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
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
