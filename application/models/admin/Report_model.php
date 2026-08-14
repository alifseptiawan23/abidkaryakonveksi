<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model
{
    public function sales_summary($filters)
    {
        $this->db->select("
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COALESCE(SUM(order_details.subtotal), 0) AS total_omzet,
            COUNT(DISTINCT CASE WHEN orders.status = 'Selesai' THEN orders.id ELSE NULL END) AS total_selesai,
            COUNT(DISTINCT CASE WHEN orders.status = 'Batal' THEN orders.id ELSE NULL END) AS total_batal,
            COUNT(DISTINCT CASE WHEN orders.status = 'Proses' THEN orders.id ELSE NULL END) AS total_proses
        ", FALSE);
        $this->filtered_order_query($filters);
        $row = $this->db->get()->row();

        $row->total_order = isset($row->total_order) ? (int) $row->total_order : 0;
        $row->total_qty = isset($row->total_qty) ? (int) $row->total_qty : 0;
        $row->total_omzet = isset($row->total_omzet) ? (float) $row->total_omzet : 0;
        $row->total_selesai = isset($row->total_selesai) ? (int) $row->total_selesai : 0;
        $row->total_batal = isset($row->total_batal) ? (int) $row->total_batal : 0;
        $row->total_proses = isset($row->total_proses) ? (int) $row->total_proses : 0;
        $row->rata_nilai_order = $row->total_order > 0 ? $row->total_omzet / $row->total_order : 0;

        return $row;
    }

    public function status_report($filters)
    {
        $this->db->select('orders.status, COUNT(DISTINCT orders.id) AS total_order', FALSE);
        $this->filtered_order_query($filters);
        $this->db->group_by('orders.status');
        $this->db->order_by("FIELD(orders.status, 'Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai', 'Batal')", 'ASC', FALSE);
        $rows = $this->db->get()->result();
        $map = array();

        foreach ($rows as $row) {
            $map[$row->status] = (int) $row->total_order;
        }

        $result = array();
        foreach (array('Menunggu Konfirmasi', 'Menunggu DP', 'Proses', 'Pelunasan', 'Selesai', 'Batal') as $status) {
            $item = new stdClass();
            $item->status = $status;
            $item->total_order = isset($map[$status]) ? $map[$status] : 0;
            $result[] = $item;
        }

        return $result;
    }

    public function top_products($filters)
    {
        $this->db->select("
            produk.nama_produk,
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COALESCE(SUM(order_details.subtotal), 0) AS total_omzet
        ", FALSE);
        $this->filtered_order_query($filters);
        $this->db->group_by('produk.id_produk, produk.nama_produk');
        $this->db->order_by('total_qty', 'DESC', FALSE);
        return $this->db->get()->result();
    }

    public function customers($filters)
    {
        $this->db->select("
            COALESCE(NULLIF(users.nama_lengkap, ''), users.username, 'Customer') AS nama_customer,
            CONCAT('USR-', LPAD(users.id, 3, '0')) AS kode_customer,
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COALESCE(SUM(order_details.subtotal), 0) AS total_omzet,
            MAX(orders.tanggal) AS tanggal_terakhir
        ", FALSE);
        $this->filtered_order_query($filters);
        $this->db->group_by('users.id, users.nama_lengkap, users.username');
        $this->db->order_by('total_omzet', 'DESC', FALSE);
        return $this->db->get()->result();
    }

    public function monthly_revenue($filters)
    {
        $this->db->select("
            DATE_FORMAT(orders.tanggal, '%Y-%m') AS bulan_key,
            DATE_FORMAT(orders.tanggal, '%M %Y') AS bulan,
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COALESCE(SUM(order_details.subtotal), 0) AS total_omzet
        ", FALSE);
        $this->filtered_order_query($filters);
        $this->db->group_by("DATE_FORMAT(orders.tanggal, '%Y-%m'), DATE_FORMAT(orders.tanggal, '%M %Y')", FALSE);
        $this->db->order_by('bulan_key', 'ASC');
        return $this->db->get()->result();
    }

    public function additional_costs($filters)
    {
        $this->db->select("
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            COALESCE(NULLIF(users.nama_lengkap, ''), users.username, 'Customer') AS nama_customer,
            produk.nama_produk,
            order_details.harga_lain_lain,
            order_details.keterangan_lain_lain
        ", FALSE);
        $this->filtered_order_query($filters);
        $this->db->group_start();
        $this->db->where('COALESCE(order_details.harga_lain_lain, 0) >', 0, FALSE);
        $this->db->or_where('order_details.keterangan_lain_lain <>', '');
        $this->db->group_end();
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get()->result();
    }

    public function detail_orders($filters)
    {
        $this->db->select("
            orders.no_transaksi,
            orders.tanggal,
            orders.status,
            orders.total_harga,
            COALESCE(NULLIF(users.nama_lengkap, ''), users.username, 'Customer') AS nama_customer,
            produk.nama_produk,
            jenis_kain.nama_kain,
            media_cetak.nama_media_cetak,
            varian_baju.nama_varian,
            kombinasi_warna.nama_kombinasi_warna,
            warna.nama_warna,
            order_details.jumlah,
            order_details.harga_produk,
            order_details.harga_jenis_kain,
            order_details.harga_media_cetak,
            order_details.harga_varian,
            order_details.harga_kombinasi_warna,
            order_details.harga_lain_lain,
            order_details.harga_satuan,
            order_details.subtotal
        ", FALSE);
        $this->filtered_order_query($filters);
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get()->result();
    }

    public function totals($filters)
    {
        $this->db->select("
            COUNT(DISTINCT orders.id) AS total_order,
            COALESCE(SUM(order_details.jumlah), 0) AS total_qty,
            COALESCE(SUM(order_details.subtotal), 0) AS total_omzet,
            COALESCE(SUM(order_details.harga_lain_lain * order_details.jumlah), 0) AS total_biaya_lain
        ", FALSE);
        $this->filtered_order_query($filters);
        return $this->db->get()->row();
    }

    public function customers_options()
    {
        $this->db->select("id, COALESCE(NULLIF(nama_lengkap, ''), username, 'Customer') AS nama_customer, CONCAT('USR-', LPAD(id, 3, '0')) AS kode_customer", FALSE);
        $this->db->from('users');
        $this->db->where('role', 'user');
        $this->db->order_by('nama_customer', 'ASC');
        return $this->db->get()->result();
    }

    public function products_options()
    {
        return $this->db->order_by('nama_produk', 'ASC')->get('produk')->result();
    }

    public function jenis_kain_options()
    {
        return $this->db->order_by('nama_kain', 'ASC')->get('jenis_kain')->result();
    }

    public function media_cetak_options()
    {
        return $this->db->order_by('nama_media_cetak', 'ASC')->get('media_cetak')->result();
    }

    public function varian_options()
    {
        return $this->db->order_by('nama_varian', 'ASC')->get('varian_baju')->result();
    }

    public function kombinasi_warna_options()
    {
        return $this->db->order_by('nama_kombinasi_warna', 'ASC')->get('kombinasi_warna')->result();
    }

    private function filtered_order_query($filters)
    {
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = order_details.id_kombinasi_warna', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');

        if (!empty($filters['tanggal_awal'])) {
            $this->db->where('orders.tanggal >=', $filters['tanggal_awal']);
        }

        if (!empty($filters['tanggal_akhir'])) {
            $this->db->where('orders.tanggal <=', $filters['tanggal_akhir']);
        }

        foreach (array(
            'status' => 'orders.status',
            'id_customer' => 'orders.id_customer',
            'id_produk' => 'order_details.id_produk',
            'id_jenis_kain' => 'order_details.id_jenis_kain',
            'id_media_cetak' => 'order_details.id_media_cetak',
            'id_varian' => 'order_details.id_varian',
            'id_kombinasi_warna' => 'order_details.id_kombinasi_warna'
        ) as $filter => $column) {
            if (isset($filters[$filter]) && $filters[$filter] !== '') {
                $this->db->where($column, $filters[$filter]);
            }
        }
    }
}
