<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model
{
    /**
     * Mengambil semua order lengkap untuk tabel daftar order admin.
     */
    public function all()
    {
        $this->db->select('
            orders.*,
            (SELECT COUNT(*) FROM order_payments op_count
                WHERE op_count.id_order = orders.id) AS payment_attempts,
            (SELECT COALESCE(SUM(op_paid.gross_amount), 0)
                FROM order_payments op_paid
                WHERE op_paid.id_order = orders.id
                  AND op_paid.transaction_status IN (\'capture\', \'settlement\')
                  AND COALESCE(op_paid.fraud_status, \'\') NOT IN (\'challenge\', \'deny\')) AS paid_amount,
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            CONCAT("USR-", LPAD(users.id, 3, "0")) AS kode_customer,
            users.email,
            users.alamat,
            users.no_wa,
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
        $this->order_base_query();
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get();
    }

    /**
     * Mengambil satu order dan detailnya untuk kebutuhan form edit.
     */
    public function find($id)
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
        $this->db->where('orders.id', (int) $id);
        return $this->db->get();
    }

    /**
     * Mengambil header order berdasarkan ID.
     */
    public function find_order($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get('orders')
            ->row();
    }

    /**
     * Mengambil data lengkap order untuk invoice atau struk.
     */
    public function invoice($id)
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
        $this->order_base_query();
        $this->db->where('orders.id', (int) $id);
        return $this->db->get();
    }

    /**
     * Mengambil seluruh detail item untuk satu order.
     */
    public function details($id_order)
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
        $this->db->where('order_details.id_order', (int) $id_order);
        return $this->db->get();
    }

    /**
     * Menyimpan header order baru dan mengembalikan ID order.
     */
    public function insert($data)
    {
        $this->db->insert('orders', $data);
        return $this->db->insert_id();
    }

    /**
     * Menyimpan detail item order baru.
     */
    public function insert_detail($data)
    {
        return $this->db->insert('order_details', $data);
    }

    /**
     * Memperbarui header order berdasarkan ID.
     */
    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('orders', $data);
    }

    /**
     * Memperbarui detail item order berdasarkan ID detail.
     */
    public function update_detail($id_detail, $data)
    {
        return $this->db->where('id_detail', (int) $id_detail)->update('order_details', $data);
    }

    public function update_totals($id_order, $total_qty, $total_harga)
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

    /**
     * Mengambil satu detail order berdasarkan ID detail.
     */
    public function find_detail($id_detail)
    {
        return $this->db->get_where('order_details', array('id_detail' => (int) $id_detail))->row();
    }

    /**
     * Menghapus order berdasarkan ID.
     */
    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete('orders');
    }

    /**
     * Menghitung total seluruh order.
     */
    public function count_all_orders()
    {
        return $this->db->count_all('orders');
    }

    /**
     * Mengambil angka ringkasan untuk dashboard admin.
     */
    public function dashboard_summary()
    {
        $summary = new stdClass();
        $summary->total_produk = (int) $this->db->count_all('produk');
        $summary->total_customer = (int) $this->db->where('role', 'user')->count_all_results('users');
        $summary->total_order = (int) $this->db->count_all('orders');

        $qty_row = $this->db->select('COALESCE(SUM(jumlah), 0) AS total_qty', FALSE)->get('order_details')->row();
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

    /**
     * Mengambil data penjualan bulanan berdasarkan tahun.
     */
    public function monthly_sales($year = NULL)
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

    /**
     * Mengambil order terbaru untuk ringkasan dashboard.
     */
    public function dashboard_orders($limit = 8)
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
        $this->order_base_query();
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        $this->db->limit((int) $limit);
        return $this->db->get();
    }

    /**
     * Mengambil ID order terbaru sebagai penanda notifikasi realtime.
     */
    public function latest_order_id()
    {
        $row = $this->db
            ->select_max('id', 'latest_id')
            ->get('orders')
            ->row();

        return $row && isset($row->latest_id) ? (int) $row->latest_id : 0;
    }

    /**
     * Mengambil order yang dibuat setelah ID terakhir yang sudah dilihat admin.
     */
    public function notification_orders_after($last_seen_id, $limit = 5)
    {
        $this->db->select('
            orders.id,
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            orders.created_at,
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            produk.nama_produk,
            order_details.jumlah
        ');
        $this->order_base_query();
        $this->db->where('orders.id >', (int) $last_seen_id);
        $this->db->order_by('orders.id', 'DESC');
        $this->db->limit((int) $limit);

        return $this->db->get();
    }

    /**
     * Mengelompokkan jumlah order berdasarkan status.
     */
    public function status_breakdown()
    {
        $this->db->select('status, COUNT(*) AS total', FALSE);
        $this->db->from('orders');
        $this->db->group_by('status');
        $this->db->order_by("FIELD(status, 'Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai', 'Batal')", 'ASC', FALSE);
        return $this->db->get();
    }

    /**
     * Menghitung rekomendasi pembelian kain dari order aktif dan histori terbaru.
     */
    public function fabric_purchase_recommendations($limit = 6)
    {
        $this->db->select("
            jenis_kain.id_jenis_kain,
            jenis_kain.nama_kain,
            COALESCE(SUM(CASE WHEN orders.status IN ('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan') THEN order_details.jumlah ELSE 0 END), 0) AS qty_aktif,
            COALESCE(SUM(CASE WHEN orders.tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND orders.status <> 'Batal' THEN order_details.jumlah ELSE 0 END), 0) AS qty_7_hari,
            COALESCE(SUM(CASE WHEN orders.tanggal >= DATE_SUB(CURDATE(), INTERVAL 28 DAY) AND orders.status <> 'Batal' THEN order_details.jumlah ELSE 0 END), 0) AS qty_28_hari,
            COUNT(DISTINCT CASE WHEN orders.status IN ('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan') THEN orders.id ELSE NULL END) AS order_aktif
        ", FALSE);
        $this->db->from('jenis_kain');
        $this->db->join('order_details', 'order_details.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('orders', 'orders.id = order_details.id_order', 'left');
        $this->db->group_by('jenis_kain.id_jenis_kain, jenis_kain.nama_kain');
        $this->db->order_by('qty_aktif', 'DESC', FALSE);
        $this->db->order_by('qty_7_hari', 'DESC', FALSE);
        $this->db->limit((int) $limit);

        $rows = $this->db->get()->result();

        foreach ($rows as $row) {
            $row->qty_aktif = (int) $row->qty_aktif;
            $row->qty_7_hari = (int) $row->qty_7_hari;
            $row->qty_28_hari = (int) $row->qty_28_hari;
            $row->order_aktif = (int) $row->order_aktif;
            $row->rata_mingguan = (int) ceil($row->qty_28_hari / 4);
            $row->estimasi_minggu_depan = max($row->qty_aktif, $row->qty_7_hari, $row->rata_mingguan);

            if ($row->estimasi_minggu_depan >= 100 || $row->qty_aktif >= 60) {
                $row->rekomendasi = 'Prioritas Beli';
                $row->tone = 'danger';
            } elseif ($row->estimasi_minggu_depan >= 40 || $row->qty_aktif > 0) {
                $row->rekomendasi = 'Perlu Dicek';
                $row->tone = 'warning';
            } else {
                $row->rekomendasi = 'Aman';
                $row->tone = 'success';
            }
        }

        return $rows;
    }

    /**
     * Mengambil kombinasi jenis kain dan warna terlaris.
     */
    public function top_fabric_colors($limit = 8)
    {
        $this->db->select("
            jenis_kain.nama_kain,
            warna.nama_warna,
            warna.hex_color,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COUNT(DISTINCT orders.id) AS total_order
        ", FALSE);
        $this->db->from('order_details');
        $this->db->join('orders', 'orders.id = order_details.id_order', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
        $this->db->where('orders.status <>', 'Batal');
        $this->db->where('orders.tanggal >= DATE_SUB(CURDATE(), INTERVAL 28 DAY)', NULL, FALSE);
        $this->db->where('jenis_kain.id_jenis_kain IS NOT NULL', NULL, FALSE);
        $this->db->where('warna.id_warna IS NOT NULL', NULL, FALSE);
        $this->db->group_by('jenis_kain.id_jenis_kain, warna.id_warna');
        $this->db->order_by('total_qty', 'DESC', FALSE);
        $this->db->limit((int) $limit);
        return $this->db->get();
    }

    /**
     * Mengambil produk terlaris pada periode terbaru.
     */
    public function top_products($limit = 5)
    {
        $this->db->select("
            produk.nama_produk,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COUNT(DISTINCT orders.id) AS total_order
        ", FALSE);
        $this->db->from('order_details');
        $this->db->join('orders', 'orders.id = order_details.id_order', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->where('orders.status <>', 'Batal');
        $this->db->where('orders.tanggal >= DATE_SUB(CURDATE(), INTERVAL 28 DAY)', NULL, FALSE);
        $this->db->where('produk.id_produk IS NOT NULL', NULL, FALSE);
        $this->db->group_by('produk.id_produk, produk.nama_produk');
        $this->db->order_by('total_qty', 'DESC', FALSE);
        $this->db->limit((int) $limit);
        return $this->db->get();
    }

    /**
     * Mengambil order aktif yang perlu dipantau admin.
     */
    public function attention_orders($limit = 6)
    {
        $this->db->select('
            orders.id,
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            COALESCE(NULLIF(users.nama_lengkap, ""), users.username, "Customer") AS nama_customer,
            produk.nama_produk,
            jenis_kain.nama_kain,
            warna.nama_warna,
            order_details.jumlah
        ');
        $this->order_base_query();
        $this->db->where_in('orders.status', array('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan'));
        $this->db->order_by("FIELD(orders.status, 'Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan')", 'ASC', FALSE);
        $this->db->order_by('orders.tanggal', 'ASC');
        $this->db->limit((int) $limit);
        return $this->db->get();
    }

    /**
     * Membuat nomor transaksi order admin berdasarkan tanggal dan nomor urut harian.
     */
    public function generate_number()
    {
        $hari_ini = date('Ymd');
        $this->db->like('no_transaksi', 'ORD-' . $hari_ini);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $cek_order = $this->db->get('orders')->row();

        if ($cek_order) {
            $no_terakhir = explode('-', $cek_order->no_transaksi);
            $angka_urut = (int) end($no_terakhir) + 1;
            return 'ORD-' . $hari_ini . '-' . sprintf('%04d', $angka_urut);
        }

        return 'ORD-' . $hari_ini . '-0001';
    }

    /**
     * Menyusun join dasar order agar query order konsisten di semua method.
     */
    private function order_base_query()
    {
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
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
}
