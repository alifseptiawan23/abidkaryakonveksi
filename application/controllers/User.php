<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller
{
    private $minimum_order_qty = 12;
    private $maximum_order_qty = 1000;
    private $size_fields = array('s', 'm', 'l', 'xl', '2xl', '3xl', '4xl', '5xl');
    private $admin_whatsapp_number = '62895428301018';

    /**
     * Menyiapkan model, helper, dan session untuk seluruh halaman customer.
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konveksi_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    /**
     * Mengarahkan akses default customer ke dashboard.
     */
    public function index()
    {
        redirect('user/dashboard');
    }

    /**
     * Menampilkan dashboard customer berisi produk unggulan dan ringkasan order.
     */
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

        $this->render('customer/pages/dashboard', $data);
    }

    /**
     * Menampilkan katalog produk yang bisa dipilih customer.
     */
    public function katalog()
    {
        $products = $this->konveksi_model->get_products_catalog()->result();

        $data = array(
            'title' => 'Katalog Produk',
            'current_page' => 'katalog',
            'products' => $products,
            'is_logged_in_customer' => $this->is_customer_logged_in()
        );

        $this->render('customer/pages/katalog', $data);
    }

    /**
     * Menampilkan pusat order customer beserta form, referensi, dan order aktif.
     */
    public function order()
    {
        $customer_id = $this->get_logged_customer_id();
        $active_orders = array();
        $summary = NULL;
        $selected_product = NULL;
        $profile = NULL;
        $profile_complete = FALSE;
        $created_order = NULL;

        $selected_product_id = (int) $this->input->get('produk');
        if ($selected_product_id > 0) {
            $selected_product = $this->konveksi_model->get_product_by_id($selected_product_id);
        }

        $old_input = $this->session->flashdata('order_old');

        if ($customer_id) {
            $active_orders = $this->konveksi_model->get_customer_orders($customer_id, 5)->result();
            $summary = $this->konveksi_model->get_customer_order_summary($customer_id);
            $profile = $this->get_current_user_profile();
            $profile_complete = $this->is_profile_complete($profile);

            // Only expose the post-submit payment choice for the owner.
            $created_order_id = (int) $this->input->get('created');
            if ($created_order_id > 0) {
                $candidate = $this->konveksi_model->get_order_invoice($created_order_id)->row();
                if ($candidate && (int) $candidate->id_customer === (int) $customer_id) {
                    $candidate->paid_amount = $this->get_paid_amount($candidate->id);
                    $created_order = $candidate;
                }
            }
        }

        $payment_ui = $this->get_payment_ui_config();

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
            'kombinasi_warna' => $this->konveksi_model->lihat_kombinasi_warna()->result(),
            'media_cetak' => $this->konveksi_model->lihat_media_cetak()->result(),
            'jenis_kain' => $this->konveksi_model->lihat_jenis_kain()->result(),
            'warna' => $this->konveksi_model->lihat_warna()->result(),
            'size_fields' => $this->size_fields,
            'minimum_order_qty' => $this->minimum_order_qty,
            'maximum_order_qty' => $this->maximum_order_qty,
            'order_old' => is_array($old_input) ? $old_input : array(),
            'order_error' => $this->session->flashdata('error'),
            'order_success' => $this->session->flashdata('success'),
            'profile' => $profile,
            'profile_complete' => $profile_complete,
            'created_order' => $created_order,
            'midtrans_configured' => $payment_ui['configured'],
            'midtrans_client_key' => $payment_ui['client_key'],
            'midtrans_snap_js_url' => $payment_ui['snap_js_url'],
            'payment_csrf_name' => $payment_ui['csrf_name'],
            'payment_csrf_hash' => $payment_ui['csrf_hash']
        );

        $this->render('customer/pages/order', $data);
    }

    /**
     * Menampilkan checkout Midtrans khusus setelah order berhasil dibuat.
     */
    public function checkout($id_order)
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('customer/checkout/' . (int) $id_order));
        }

        $order = $this->konveksi_model->get_order_invoice((int) $id_order)->row();

        if (!$order || (int) $order->id_customer !== $this->get_logged_customer_id()) {
            show_404();
        }

        $order->paid_amount = $this->get_paid_amount($order->id);
        $payment_ui = $this->get_payment_ui_config();

        $this->render('customer/pages/checkout', array(
            'title' => 'Pembayaran Midtrans',
            'current_page' => 'checkout',
            'order' => $order,
            'midtrans_configured' => $payment_ui['configured'],
            'midtrans_client_key' => $payment_ui['client_key'],
            'midtrans_snap_js_url' => $payment_ui['snap_js_url'],
            'payment_csrf_name' => $payment_ui['csrf_name'],
            'payment_csrf_hash' => $payment_ui['csrf_hash']
        ));
    }

    /**
     * Menampilkan halaman profil customer yang sedang login.
     */
    public function profile()
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('user/profile'));
        }

        $profile = $this->get_current_user_profile();

        $this->render('customer/pages/profile', array(
            'title' => 'Profil Saya',
            'current_page' => 'profile',
            'profile' => $profile,
            'profile_complete' => $this->is_profile_complete($profile),
            'profile_error' => $this->session->flashdata('error'),
            'profile_success' => $this->session->flashdata('success'),
            'redirect_to' => $this->sanitize_profile_redirect($this->input->get('redirect', TRUE))
        ));
    }

    /**
     * Memvalidasi dan menyimpan perubahan profil customer.
     */
    public function update_profile()
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('user/profile'));
        }

        $nama_lengkap = trim((string) $this->input->post('nama_lengkap', TRUE));
        $email = strtolower(trim((string) $this->input->post('email', TRUE)));
        $alamat = trim((string) $this->input->post('alamat', TRUE));
        $no_wa = trim((string) $this->input->post('no_wa', TRUE));
        $profile = $this->get_current_user_profile();
        $is_google_account = $profile && !empty($profile->google_id);

        if ($nama_lengkap === '' || $alamat === '' || $no_wa === '' || (!$is_google_account && $email === '')) {
            $this->session->set_flashdata('error', 'Nama lengkap, email, alamat, dan No WhatsApp wajib diisi sebelum membuat pesanan.');
            redirect('user/profile');
        }

        if (!$is_google_account && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Email tidak valid.');
            redirect('user/profile');
        }

        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_wa)) {
            $this->session->set_flashdata('error', 'No WhatsApp tidak valid. Gunakan angka, boleh diawali +62.');
            redirect('user/profile');
        }

        $data_update = array(
            'nama_lengkap' => $nama_lengkap,
            'alamat' => $alamat,
            'no_wa' => $no_wa
        );

        if (!$is_google_account) {
            $data_update['email'] = $email;
        }

        $this->db->where('id', $this->get_logged_customer_id());
        $this->db->where('role', 'user');
        $updated = $this->db->update('users', $data_update);

        if (!$updated) {
            $this->session->set_flashdata('error', 'Profil belum berhasil diperbarui. Silakan coba lagi.');
            redirect('user/profile');
        }

        $this->session->set_userdata(array(
            'nama' => $nama_lengkap
        ));

        $redirect_to = $this->sanitize_profile_redirect($this->input->post('redirect_to', TRUE));
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
        redirect($redirect_to ? $redirect_to : 'user/profile');
    }

    /**
     * Memvalidasi order customer, menyimpan header/detail order, dan menyiapkan link WhatsApp.
     */
    public function submit_order()
    {
        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode('user/order'));
        }

        if (!$this->is_profile_complete($this->get_current_user_profile())) {
            $this->session->set_flashdata('error', 'Lengkapi profil terlebih dahulu sebelum membuat pesanan.');
            redirect('user/profile?redirect=' . rawurlencode('user/order'));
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

        if ($jumlah > $this->maximum_order_qty) {
            $this->session->set_flashdata('error', 'Maksimal order adalah ' . $this->maximum_order_qty . ' pcs.');
            redirect($redirect_url);
        }

        $harga_lain_lain = 0;
        $keterangan_lain_lain = '';
        $catatan_order = trim((string) $this->input->post('catatan_order', TRUE));
        $requires_confirmation = $this->input->post('requires_confirmation') === '1';
        $price_components = $this->konveksi_model->get_order_price_components(
            $validated_references['id_produk'],
            $validated_references['id_jenis_kain'],
            $validated_references['id_media_cetak'],
            $validated_references['id_varian'],
            $validated_references['id_kombinasi_warna']
        );
        $price_totals = $this->konveksi_model->calculate_order_price($price_components, $jumlah, $harga_lain_lain);

        $data_orders = array(
            'no_transaksi' => $this->generate_order_number(),
            'tanggal' => date('Y-m-d'),
            'id_customer' => $customer_id,
            // Catalog orders can pay DP immediately. Custom requests remain
            // editable until the admin confirms their additional pricing.
            'status' => $requires_confirmation ? 'Menunggu Konfirmasi' : 'Menunggu DP',
            'requires_confirmation' => $requires_confirmation ? 1 : 0,
            'payment_status' => 'unpaid',
            'price_locked_at' => $requires_confirmation ? NULL : date('Y-m-d H:i:s'),
            'total_qty' => $jumlah,
            'total_harga' => $price_totals['subtotal'],
            'catatan_order' => $catatan_order,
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
            'id_kombinasi_warna' => $validated_references['id_kombinasi_warna'],
            'id_media_cetak' => $validated_references['id_media_cetak'],
            'id_jenis_kain' => $validated_references['id_jenis_kain'],
            'id_warna' => $validated_references['id_warna'],
            'jumlah' => $jumlah,
            'harga_produk' => $price_components['harga_produk'],
            'harga_jenis_kain' => $price_components['harga_jenis_kain'],
            'harga_media_cetak' => $price_components['harga_media_cetak'],
            'harga_varian' => $price_components['harga_varian'],
            'harga_kombinasi_warna' => $price_components['harga_kombinasi_warna'],
            'harga_lain_lain' => $harga_lain_lain,
            'keterangan_lain_lain' => $keterangan_lain_lain,
            'harga_satuan' => $price_totals['harga_satuan'],
            'subtotal' => $price_totals['subtotal']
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

        $success_message = $requires_confirmation
            ? 'Pesanan custom berhasil disimpan dan menunggu konfirmasi admin.'
            : 'Pesanan berhasil disimpan. Pembayaran DP Midtrans akan dibuka otomatis.';
        $this->session->set_flashdata('success', $success_message);
        $this->session->unset_userdata('order_old');

        if ($requires_confirmation) {
            redirect('user/history');
        }

        redirect('customer/checkout/' . $id_order);
    }

    /**
     * Mengarahkan customer ke form order setelah login dan profil dinyatakan lengkap.
     */
    public function mulai_order($id_produk = NULL)
    {
        $id_produk = (int) $id_produk;
        $target = $id_produk > 0 ? 'user/order?produk=' . $id_produk : 'user/order';

        if (!$this->is_customer_logged_in()) {
            redirect('auth?redirect=' . rawurlencode($target));
        }

        if (!$this->is_profile_complete($this->get_current_user_profile())) {
            redirect('user/profile?redirect=' . rawurlencode($target));
        }

        redirect($target);
    }

    /**
     * Menampilkan riwayat order milik customer.
     */
    public function history()
    {
        $customer_id = $this->get_logged_customer_id();
        $orders = array();
        $summary = NULL;

        if ($customer_id) {
            $orders = $this->konveksi_model->get_customer_orders($customer_id)->result();
            $summary = $this->konveksi_model->get_customer_order_summary($customer_id);

            foreach ($orders as $order) {
                $order->whatsapp_url = $this->build_whatsapp_consultation_url($order);
            }
        }

        $payment_ui = $this->get_payment_ui_config();

        $data = array(
            'title' => 'History Pesanan',
            'current_page' => 'history',
            'orders' => $orders,
            'summary' => $summary,
            'is_logged_in_customer' => $this->is_customer_logged_in(),
            'history_success' => $this->session->flashdata('success'),
            'history_error' => $this->session->flashdata('error'),
            'midtrans_configured' => $payment_ui['configured'],
            'midtrans_client_key' => $payment_ui['client_key'],
            'midtrans_snap_js_url' => $payment_ui['snap_js_url'],
            'payment_csrf_name' => $payment_ui['csrf_name'],
            'payment_csrf_hash' => $payment_ui['csrf_hash']
        );

        $this->render('customer/pages/history', $data);
    }

    /**
     * Menampilkan invoice order customer untuk kebutuhan cetak langsung.
     */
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

        $this->load->view('customer/partials/receipt_preview', array(
            'receipt_orders' => array($invoice),
            'receipt_direct' => TRUE
        ));
    }

    /**
     * Memuat layout customer dan view konten yang diminta.
     */
    private function render($view, $data = array())
    {
        if (!array_key_exists('is_logged_in_customer', $data)) {
            $data['is_logged_in_customer'] = $this->is_customer_logged_in();
        }

        if (!array_key_exists('customer_name', $data)) {
            $data['customer_name'] = $this->session->userdata('username');
        }

        $this->load->view('customer/layout/head', $data);
        $this->load->view('customer/layout/header', $data);
        $this->load->view('customer/layout/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('customer/layout/footer', $data);
    }

    /**
     * Mengambil input ukuran dari form order dan menormalisasi nilainya.
     */
    private function get_size_inputs()
    {
        $size_inputs = array();

        foreach ($this->size_fields as $field) {
            $size_inputs[$field] = max(0, (int) $this->input->post('size_' . $field));
        }

        return $size_inputs;
    }

    /**
     * Menghitung total kuantitas dari semua ukuran.
     */
    private function calculate_total_qty($size_inputs)
    {
        return array_sum($size_inputs);
    }

    /**
     * Memastikan pilihan master data valid, tersedia, dan memenuhi aturan wajib isi.
     */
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

    /**
     * Memvalidasi seluruh referensi detail order customer dan relasinya dengan produk.
     */
    private function validate_order_detail_references($redirect_url)
    {
        $references = array(
            'id_produk' => array('produk', 'id_produk', 'Jenis produk', TRUE),
            'id_varian' => array('varian_baju', 'id_varian', 'Varian baju', TRUE),
            'id_kombinasi_warna' => array('kombinasi_warna', 'id_kombinasi_warna', 'Kombinasi warna', FALSE),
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

        $product_checks = array(
            'id_varian' => array('produk_varian_baju', 'id_varian', 'Varian baju'),
            'id_kombinasi_warna' => array('produk_kombinasi_warna', 'id_kombinasi_warna', 'Kombinasi warna'),
            'id_media_cetak' => array('produk_media_cetak', 'id_media_cetak', 'Media cetak'),
            'id_jenis_kain' => array('produk_jenis_kain', 'id_jenis_kain', 'Jenis kain')
        );

        foreach ($product_checks as $field => $config) {
            if ($validated[$field] === NULL) {
                continue;
            }

            list($relation_table, $relation_column, $label) = $config;
            if (!$this->konveksi_model->is_related_to_product($relation_table, $relation_column, $validated[$field], $validated['id_produk'])) {
                $this->session->set_flashdata('error', $label . ' tidak sesuai dengan produk yang dipilih.');
                redirect($redirect_url);
            }
        }

        if (!$this->konveksi_model->is_warna_related_to_jenis_kain($validated['id_warna'], $validated['id_jenis_kain'])) {
            $this->session->set_flashdata('error', 'Warna tidak sesuai dengan jenis kain yang dipilih.');
            redirect($redirect_url);
        }

        return $validated;
    }

    /**
     * Mengunggah file desain order customer ke folder upload.
     */
    private function upload_order_design($field_name = 'gambar')
    {
        if (empty($_FILES[$field_name]['name'])) {
            return NULL;
        }

        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 10240;
        $config['file_name'] = 'customer_order_' . time();
        $config['file_ext_tolower'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => strip_tags($this->upload->display_errors()));
        }

        $file = $this->upload->data();
        return array('file_name' => $file['file_name']);
    }

    /**
     * Membuat nomor transaksi customer berdasarkan tanggal dan nomor urut harian.
     */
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

    /**
     * Menyusun rincian ukuran order untuk tampilan struk dan pesan WhatsApp.
     */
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

    /**
     * Membuat URL WhatsApp berisi ringkasan order untuk konsultasi dengan admin.
     */
    private function build_whatsapp_consultation_url($invoice)
    {
        $message_lines = array(
            'Halo admin PT. Abid Karya Konveksi, saya sudah kirim pesanan dari website.',
            '',
            'No Transaksi: ' . (!empty($invoice->no_transaksi) ? $invoice->no_transaksi : '-'),
            'Nama Customer: ' . (!empty($invoice->nama_customer) ? $invoice->nama_customer : '-'),
            'Produk: ' . (!empty($invoice->nama_produk) ? $invoice->nama_produk : '-'),
            'Varian: ' . (!empty($invoice->nama_varian) ? $invoice->nama_varian : '-'),
            'Kombinasi Warna: ' . (!empty($invoice->nama_kombinasi_warna) ? $invoice->nama_kombinasi_warna : '-'),
            'Jenis Kain: ' . (!empty($invoice->nama_kain) ? $invoice->nama_kain : '-'),
            'Warna: ' . (!empty($invoice->nama_warna) ? $invoice->nama_warna : '-'),
            'Media Cetak: ' . (!empty($invoice->nama_media_cetak) ? $invoice->nama_media_cetak : '-'),
            'Jumlah: ' . (isset($invoice->jumlah) ? (int) $invoice->jumlah : 0) . ' pcs',
            'Total Harga: Rp ' . number_format(isset($invoice->total_harga) ? (float) $invoice->total_harga : 0, 0, ',', '.'),
            'Status Order: ' . (!empty($invoice->status) ? $invoice->status : '-'),
            'Status Pembayaran: ' . $this->payment_status_label(isset($invoice->payment_status) ? $invoice->payment_status : 'unpaid')
        );

        $size_breakdown = $this->build_size_breakdown($invoice);
        if (!empty($size_breakdown)) {
            $message_lines[] = 'Rincian Ukuran: ' . implode(', ', $size_breakdown);
        }

        $message_lines[] = '';
        $message_lines[] = 'Saya ingin berkonsultasi mengenai desain dan detail order tersebut.';
        $message_lines[] = 'Kalau desain saya sudah ada, silakan tetap divalidasi dan disesuaikan ulang dengan mockup admin.';
        $message_lines[] = 'Kalau belum ada desain final, saya juga siap konsultasi untuk redesign.';

        return 'https://wa.me/' . $this->admin_whatsapp_number . '?text=' . rawurlencode(implode("\n", $message_lines));
    }

    /** Public browser configuration; Server Key is deliberately excluded. */
    private function get_payment_ui_config()
    {
        $this->config->load('midtrans', TRUE);
        $midtrans = (array) $this->config->item('midtrans');
        $csrf_enabled = (bool) $this->config->item('csrf_protection');

        return array(
            'configured' => !empty($midtrans['is_configured']),
            'client_key' => isset($midtrans['client_key']) ? $midtrans['client_key'] : '',
            'snap_js_url' => isset($midtrans['snap_js_url']) ? $midtrans['snap_js_url'] : '',
            'csrf_name' => $csrf_enabled ? $this->security->get_csrf_token_name() : '',
            'csrf_hash' => $csrf_enabled ? $this->security->get_csrf_hash() : ''
        );
    }

    private function get_paid_amount($id_order)
    {
        $this->load->model('Payment_model', 'payment_model');
        return $this->payment_model->get_paid_amount((int) $id_order);
    }

    private function payment_status_label($status)
    {
        $labels = array(
            'unpaid' => 'Belum Bayar',
            'dp_pending' => 'Menunggu Pembayaran DP',
            'dp_paid' => 'DP Lunas',
            'final_pending' => 'Menunggu Pelunasan',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan'
        );

        return isset($labels[$status]) ? $labels[$status] : (string) $status;
    }

    /**
     * Memeriksa apakah session saat ini adalah customer yang login.
     */
    private function is_customer_logged_in()
    {
        return $this->session->userdata('logged_in') && $this->session->userdata('role') === 'user';
    }

    /**
     * Mengambil ID customer dari session login.
     */
    private function get_logged_customer_id()
    {
        if (!$this->is_customer_logged_in()) {
            return NULL;
        }

        return (int) $this->session->userdata('id_customer');
    }

    /**
     * Mengambil profil customer yang sedang login dari tabel users.
     */
    private function get_current_user_profile()
    {
        if (!$this->is_customer_logged_in()) {
            return NULL;
        }

        return $this->db
            ->select('id, username, email, nama_lengkap, alamat, no_wa, google_id')
            ->where('id', $this->get_logged_customer_id())
            ->where('role', 'user')
            ->get('users')
            ->row();
    }

    /**
     * Memastikan profil customer sudah lengkap sebelum boleh membuat order.
     */
    private function is_profile_complete($profile)
    {
        return $profile
            && trim((string) $profile->nama_lengkap) !== ''
            && trim((string) $profile->email) !== ''
            && trim((string) $profile->alamat) !== ''
            && trim((string) $profile->no_wa) !== '';
    }

    /**
     * Membersihkan redirect profil agar tetap berupa path internal aplikasi.
     */
    private function sanitize_profile_redirect($redirect)
    {
        $redirect = trim((string) $redirect);

        if ($redirect === '' || preg_match('/^https?:\/\//i', $redirect)) {
            return '';
        }

        return ltrim($redirect, '/');
    }
}
