<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller
{
    private $minimum_order_qty = 12;
    private $size_fields = array('s', 'm', 'l', 'xl', '2xl', '3xl', '4xl', '5xl');
    private $admin_whatsapp_number = '62895428301018';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('konveksi_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index()
    {
        redirect('user/dashboard');
    }

    public function dashboard()
    {
        $customer_id = $this->get_logged_customer_id();
        $featured_products = $this->konveksi_model->get_products_catalog(6)->result();
        $recent_orders = $this->konveksi_model->get_recent_orders(5)->result();

        $summary = NULL;
        $customer_orders = array();

        if ($customer_id) {
            $summary = $this->konveksi_model->get_customer_order_summary($customer_id);
            $customer_orders = $this->konveksi_model->get_customer_orders($customer_id, 3)->result();
        }

        $data = array(
            'title' => 'Customer Dashboard',
            'current_page' => 'dashboard',
            'hero_products' => $featured_products,
            'recent_orders' => $recent_orders,
            'customer_orders' => $customer_orders,
            'summary' => $summary,
            'product_count' => count($featured_products),
            'is_logged_in_customer' => $this->is_customer_logged_in(),
            'customer_name' => $this->session->userdata('username')
        );

        $this->render('customer_portal/pages/dashboard', $data);
    }

    public function katalog()
    {
        $products = $this->konveksi_model->get_products_catalog()->result();

        $categories = array();
        foreach ($products as $product) {
            $category = !empty($product->nama_kategori) ? $product->nama_kategori : 'Lainnya';
            if (!in_array($category, $categories, TRUE)) {
                $categories[] = $category;
            }
        }

        $data = array(
            'title' => 'Katalog Produk',
            'current_page' => 'katalog',
            'products' => $products,
            'categories' => $categories,
            'is_logged_in_customer' => $this->is_customer_logged_in()
        );

        $this->render('customer_portal/pages/katalog', $data);
    }

    public function order()
    {
        $customer_id = $this->get_logged_customer_id();
        $active_orders = array();
        $summary = NULL;
        $selected_product = NULL;

        $selected_product_id = (int) $this->input->get('produk');
        if ($selected_product_id > 0) {
            $selected_product = $this->konveksi_model->get_product_by_id($selected_product_id);
        }

        $old_input = $this->session->flashdata('order_old');

        if ($customer_id) {
            $active_orders = $this->konveksi_model->get_customer_orders($customer_id, 5)->result();
            $summary = $this->konveksi_model->get_customer_order_summary($customer_id);
        }

        $data = array(
            'title' => 'Pusat Order',
            'current_page' => 'order',
            'active_orders' => $active_orders,
            'summary' => $summary,
            'is_logged_in_customer' => $this->is_customer_logged_in(),
            'selected_product' => $selected_product,
            'start_order_url' => $selected_product ? site_url('user/mulai_order/' . $selected_product->id_produk) : site_url('user/mulai_order'),
            'produk' => $this->konveksi_model->get_products_catalog()->result(),
            'varian' => $this->konveksi_model->lihat_varian_baju()->result(),
            'media_cetak' => $this->konveksi_model->lihat_media_cetak()->result(),
            'jenis_kain' => $this->konveksi_model->lihat_jenis_kain()->result(),
            'warna' => $this->konveksi_model->lihat_warna()->result(),
            'size_fields' => $this->size_fields,
            'minimum_order_qty' => $this->minimum_order_qty,
            'order_old' => is_array($old_input) ? $old_input : array(),
            'order_error' => $this->session->flashdata('error'),
            'order_success' => $this->session->flashdata('success')
        );

        $this->render('customer_portal/pages/order', $data);
    }

    public function submit_order()
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('user/order'));
        }

        $customer_id = $this->get_logged_customer_id();
        $selected_product_id = (int) $this->input->post('id_produk');
        $redirect_url = $selected_product_id > 0 ? 'user/order?produk=' . $selected_product_id : 'user/order';

        $old_input = $this->input->post(NULL, TRUE);
        $this->session->set_flashdata('order_old', is_array($old_input) ? $old_input : array());

        $validated_references = $this->validate_order_detail_references($redirect_url);
        $size_inputs = $this->get_size_inputs();
        $jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal order adalah ' . $this->minimum_order_qty . ' pcs.');
            redirect($redirect_url);
        }

        $data_orders = array(
            'no_transaksi' => $this->generate_order_number(),
            'tanggal' => date('Y-m-d'),
            'id_customer' => $customer_id,
            'status' => 'Menunggu Konfirmasi',
            'created_at' => date('Y-m-d H:i:s')
        );

        $id_order = $this->konveksi_model->simpan_orders($data_orders);
        $upload_result = $this->upload_order_design('gambar');

        if (is_array($upload_result) && isset($upload_result['error'])) {
            $this->konveksi_model->hapus_orders($id_order);
            $this->session->set_flashdata('error', $upload_result['error']);
            redirect($redirect_url);
        }

        $data_detail = array(
            'id_order' => $id_order,
            'id_produk' => $validated_references['id_produk'],
            'id_varian' => $validated_references['id_varian'],
            'id_media_cetak' => $validated_references['id_media_cetak'],
            'id_jenis_kain' => $validated_references['id_jenis_kain'],
            'id_warna' => $validated_references['id_warna'],
            'jumlah' => $jumlah
        );

        if (is_array($upload_result) && isset($upload_result['file_name'])) {
            $data_detail['gambar'] = $upload_result['file_name'];
        }

        foreach ($size_inputs as $field => $value) {
            $data_detail[$field] = $value;
        }

        if (!$this->konveksi_model->simpan_order_details($data_detail)) {
            $this->konveksi_model->hapus_orders($id_order);
            $db_error = $this->db->error();
            $message = !empty($db_error['message'])
                ? 'Gagal menyimpan detail order: ' . $db_error['message']
                : 'Gagal menyimpan detail order.';
            $this->session->set_flashdata('error', $message);
            redirect($redirect_url);
        }

        $invoice = $this->konveksi_model->get_order_invoice($id_order)->row();
        $whatsapp_url = $this->build_whatsapp_consultation_url($invoice);

        $this->session->set_flashdata('success', 'Pesanan berhasil dikirim dan akan dilanjutkan ke WhatsApp admin untuk konsultasi desain.');
        redirect($whatsapp_url);
    }

    public function mulai_order($id_produk = NULL)
    {
        $id_produk = (int) $id_produk;
        $target = $id_produk > 0 ? 'user/order?produk=' . $id_produk : 'user/order';

        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode($target));
        }

        redirect($target);
    }

    public function history()
    {
        $customer_id = $this->get_logged_customer_id();
        $orders = array();
        $summary = NULL;

        if ($customer_id) {
            $orders = $this->konveksi_model->get_customer_orders($customer_id)->result();
            $summary = $this->konveksi_model->get_customer_order_summary($customer_id);
        }

        $data = array(
            'title' => 'History Pesanan',
            'current_page' => 'history',
            'orders' => $orders,
            'summary' => $summary,
            'is_logged_in_customer' => $this->is_customer_logged_in()
        );

        $this->render('customer_portal/pages/history', $data);
    }

    public function cetak_order($id)
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('user/history'));
        }

        $customer_id = $this->get_logged_customer_id();
        $invoice = $this->konveksi_model->get_order_invoice((int) $id)->row();

        if (!$invoice || (int) $invoice->id_customer !== (int) $customer_id) {
            show_404();
        }

        $size_breakdown = $this->build_size_breakdown($invoice);
        $keterangan = array();

        if (!empty($invoice->nama_varian)) {
            $keterangan[] = 'Varian: ' . $invoice->nama_varian;
        }

        if (!empty($invoice->nama_warna)) {
            $keterangan[] = 'Warna: ' . $invoice->nama_warna;
        }

        if (!empty($invoice->nama_media_cetak)) {
            $keterangan[] = 'Media Cetak: ' . $invoice->nama_media_cetak;
        }

        $data['invoice'] = $invoice;
        $data['size_breakdown'] = $size_breakdown;
        $data['keterangan'] = $keterangan;
        $data['company'] = array(
            'name' => 'KONVEKSI SERAGAM SABLON & BORDIR',
            'brand' => 'ABIDKARYA',
            'address_1' => 'Perum Mutiara Gading Timur Jl. Kenari Raya Blok Q2 No.5',
            'address_2' => 'Kel/Kec. Mustikajaya Kota Bekasi',
            'phone' => 'Tlp/Wa. 0812 5600 3737',
            'payment_title' => 'Cara Pembayaran',
            'payment_method' => 'Cash / Transfer',
            'bank_name' => 'BANK BCA Cabang Grand Wisata',
            'bank_account' => '728 513 8060',
            'bank_holder' => 'MOCHAMAD TAUFIK SANTIADI',
            'city' => 'Bekasi'
        );

        $this->load->view('orders/vcetak_orders', $data);
    }

    private function render($view, $data = array())
    {
        if (!array_key_exists('is_logged_in_customer', $data)) {
            $data['is_logged_in_customer'] = $this->is_customer_logged_in();
        }

        if (!array_key_exists('customer_name', $data)) {
            $data['customer_name'] = $this->session->userdata('username');
        }

        $this->load->view('customer_portal/layout/head', $data);
        $this->load->view('customer_portal/layout/header', $data);
        $this->load->view('customer_portal/layout/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('customer_portal/layout/footer', $data);
    }

    private function get_size_inputs()
    {
        $size_inputs = array();

        foreach ($this->size_fields as $field) {
            $size_inputs[$field] = max(0, (int) $this->input->post('size_' . $field));
        }

        return $size_inputs;
    }

    private function calculate_total_qty($size_inputs)
    {
        return array_sum($size_inputs);
    }

    private function validate_order_reference($value, $table, $primary_key, $label, $required = FALSE)
    {
        $value = trim((string) $value);

        if ($value === '') {
            return array(
                'valid' => !$required,
                'value' => NULL,
                'message' => $required ? $label . ' wajib dipilih.' : NULL
            );
        }

        if (!ctype_digit($value)) {
            return array(
                'valid' => FALSE,
                'value' => NULL,
                'message' => $label . ' tidak valid.'
            );
        }

        $normalized_value = (int) $value;

        if (!$this->konveksi_model->record_exists($table, $primary_key, $normalized_value)) {
            return array(
                'valid' => FALSE,
                'value' => NULL,
                'message' => $label . ' yang dipilih tidak tersedia lagi. Silakan pilih ulang.'
            );
        }

        return array(
            'valid' => TRUE,
            'value' => $normalized_value,
            'message' => NULL
        );
    }

    private function validate_order_detail_references($redirect_url)
    {
        $references = array(
            'id_produk' => array('produk', 'id_produk', 'Jenis produk', TRUE),
            'id_varian' => array('varian_baju', 'id_varian', 'Varian baju', TRUE),
            'id_media_cetak' => array('media_cetak', 'id_media_cetak', 'Media cetak', FALSE),
            'id_jenis_kain' => array('jenis_kain', 'id_jenis_kain', 'Jenis kain', TRUE),
            'id_warna' => array('warna', 'id_warna', 'Warna', TRUE)
        );

        $validated = array();

        foreach ($references as $field => $config) {
            list($table, $primary_key, $label, $required) = $config;
            $result = $this->validate_order_reference(
                $this->input->post($field),
                $table,
                $primary_key,
                $label,
                $required
            );

            if (!$result['valid']) {
                $this->session->set_flashdata('error', $result['message']);
                redirect($redirect_url);
            }

            $validated[$field] = $result['value'];
        }

        $product_category_id = $this->konveksi_model->get_reference_category_id('produk', 'id_produk', $validated['id_produk']);
        $category_checks = array(
            'id_varian' => array('varian_baju', 'id_varian', 'Varian baju'),
            'id_media_cetak' => array('media_cetak', 'id_media_cetak', 'Media cetak'),
            'id_jenis_kain' => array('jenis_kain', 'id_jenis_kain', 'Jenis kain'),
            'id_warna' => array('warna', 'id_warna', 'Warna')
        );

        foreach ($category_checks as $field => $config) {
            if ($validated[$field] === NULL || $product_category_id === NULL) {
                continue;
            }

            list($table, $primary_key, $label) = $config;
            $reference_category_id = $this->konveksi_model->get_reference_category_id($table, $primary_key, $validated[$field]);

            if ($reference_category_id !== NULL && $reference_category_id !== $product_category_id) {
                $this->session->set_flashdata('error', $label . ' tidak sesuai dengan kategori produk yang dipilih.');
                redirect($redirect_url);
            }
        }

        return $validated;
    }

    private function upload_order_design($field_name = 'gambar')
    {
        if (empty($_FILES[$field_name]['name'])) {
            return NULL;
        }

        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 10240;
        $config['file_name'] = 'customer_order_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => strip_tags($this->upload->display_errors()));
        }

        $file = $this->upload->data();
        return array('file_name' => $file['file_name']);
    }

    private function generate_order_number()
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

    private function build_size_breakdown($order)
    {
        $size_map = array(
            'S' => isset($order->s) ? $order->s : 0,
            'M' => isset($order->m) ? $order->m : 0,
            'L' => isset($order->l) ? $order->l : 0,
            'XL' => isset($order->xl) ? $order->xl : 0,
            '2XL' => isset($order->size_2xl) ? $order->size_2xl : 0,
            '3XL' => isset($order->size_3xl) ? $order->size_3xl : 0,
            '4XL' => isset($order->size_4xl) ? $order->size_4xl : 0,
            '5XL' => isset($order->size_5xl) ? $order->size_5xl : 0
        );

        $result = array();

        foreach ($size_map as $label => $qty) {
            if ((int) $qty > 0) {
                $result[] = $label . ': ' . $qty;
            }
        }

        return $result;
    }

    private function build_whatsapp_consultation_url($invoice)
    {
        $message_lines = array(
            'Halo admin PT. Abid Karya Konveksi, saya sudah kirim pesanan dari website.',
            '',
            'No Transaksi: ' . (!empty($invoice->no_transaksi) ? $invoice->no_transaksi : '-'),
            'Nama Customer: ' . (!empty($invoice->nama_customer) ? $invoice->nama_customer : '-'),
            'Produk: ' . (!empty($invoice->nama_produk) ? $invoice->nama_produk : '-'),
            'Varian: ' . (!empty($invoice->nama_varian) ? $invoice->nama_varian : '-'),
            'Jenis Kain: ' . (!empty($invoice->nama_kain) ? $invoice->nama_kain : '-'),
            'Warna: ' . (!empty($invoice->nama_warna) ? $invoice->nama_warna : '-'),
            'Media Cetak: ' . (!empty($invoice->nama_media_cetak) ? $invoice->nama_media_cetak : '-'),
            'Jumlah: ' . (isset($invoice->jumlah) ? (int) $invoice->jumlah : 0) . ' pcs'
        );

        $size_breakdown = $this->build_size_breakdown($invoice);
        if (!empty($size_breakdown)) {
            $message_lines[] = 'Rincian Ukuran: ' . implode(', ', $size_breakdown);
        }

        $message_lines[] = '';
        $message_lines[] = 'Saya ingin lanjut konsultasi desain.';
        $message_lines[] = 'Kalau desain saya sudah ada, silakan tetap divalidasi dan disesuaikan ulang dengan mockup admin.';
        $message_lines[] = 'Kalau belum ada desain final, saya juga siap konsultasi untuk redesign.';

        return 'https://wa.me/' . $this->admin_whatsapp_number . '?text=' . rawurlencode(implode("\n", $message_lines));
    }

    private function is_customer_logged_in()
    {
        return $this->session->userdata('logged_in') && $this->session->userdata('role') === 'user';
    }

    private function get_logged_customer_id()
    {
        if (!$this->is_customer_logged_in()) {
            return NULL;
        }

        return (int) $this->session->userdata('id_customer');
    }
}
