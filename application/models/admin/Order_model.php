<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model
{
    public function all()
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
        $this->order_base_query();
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get();
    }

    public function find($id)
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
        $this->db->where('orders.id', (int) $id);
        return $this->db->get();
    }

    public function invoice($id)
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
        $this->order_base_query();
        $this->db->where('orders.id', (int) $id);
        return $this->db->get();
    }

    public function details($id_order)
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
        $this->db->where('order_details.id_order', (int) $id_order);
        return $this->db->get();
    }

    public function insert($data)
    {
        $this->db->insert('orders', $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data)
    {
        return $this->db->insert('order_details', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('orders', $data);
    }

    public function update_detail($id_detail, $data)
    {
        return $this->db->where('id_detail', (int) $id_detail)->update('order_details', $data);
    }

    public function find_detail($id_detail)
    {
        return $this->db->get_where('order_details', array('id_detail' => (int) $id_detail))->row();
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete('orders');
    }

    public function dashboard_summary()
    {
        $summary = new stdClass();
        $summary->total_produk = (int) $this->db->count_all('produk');
        $summary->total_customer = (int) $this->db->count_all('customer');
        $summary->total_order = (int) $this->db->count_all('orders');

        $qty_row = $this->db->select('COALESCE(SUM(jumlah), 0) AS total_qty', FALSE)->get('order_details')->row();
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

    public function dashboard_orders($limit = 8)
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
        $this->order_base_query();
        $this->db->order_by('orders.tanggal', 'DESC');
        $this->db->order_by('orders.id', 'DESC');
        $this->db->limit((int) $limit);
        return $this->db->get();
    }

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

    private function order_base_query()
    {
        $this->db->from('orders');
        $this->db->join('customer', 'customer.id = orders.id_customer', 'left');
        $this->db->join('order_details', 'order_details.id_order = orders.id', 'left');
        $this->db->join('produk', 'produk.id_produk = order_details.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = order_details.id_varian', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = order_details.id_media_cetak', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = order_details.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = order_details.id_warna', 'left');
    }
}
