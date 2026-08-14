<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifications extends MY_Admin_Controller
{
    /**
     * Menyiapkan model order untuk mengambil data notifikasi admin.
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Order_model', 'order_model');
    }

    /**
     * Mengirim daftar order baru dalam format JSON untuk polling realtime admin.
     */
    public function orders()
    {
        $last_seen_id = (int) $this->input->get('after_id');
        $orders = $this->order_model->notification_orders_after($last_seen_id, 5)->result();
        $items = array();

        foreach ($orders as $order) {
            $items[] = array(
                'id' => (int) $order->id,
                'no_transaksi' => !empty($order->no_transaksi) ? $order->no_transaksi : '-',
                'nama_customer' => !empty($order->nama_customer) ? $order->nama_customer : 'Customer',
                'nama_produk' => !empty($order->nama_produk) ? $order->nama_produk : '-',
                'jumlah' => isset($order->jumlah) ? (int) $order->jumlah : 0,
                'status' => !empty($order->status) ? $order->status : '-',
                'created_at' => !empty($order->created_at) ? $order->created_at : '',
                'url' => site_url('dashboard_abidkonveksi/lihat_orders')
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'success' => TRUE,
                'latest_id' => $this->order_model->latest_order_id(),
                'items' => $items
            )));
    }
}
