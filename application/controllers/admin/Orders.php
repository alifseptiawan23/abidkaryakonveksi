<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends MY_Admin_Controller
{
    /**
     * Menyiapkan model yang dibutuhkan modul order admin.
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Order_model', 'order_model');
        $this->load->model('admin/Product_model', 'product_model');
        $this->load->model('admin/Customer_model', 'customer_model');
        $this->load->model('admin/Reference_model', 'reference_model');
        $this->load->model('Payment_model', 'payment_model');
        $this->load->helper('download');
    }

    /**
     * Menampilkan daftar seluruh order admin.
     */
    public function index()
    {
        $this->render_admin('orders/vorders', array(
            'orders' => $this->order_model->all()->result()
        ));
    }

    /**
     * Menampilkan form tambah order dengan nomor transaksi otomatis.
     */
    public function tambah()
    {
        $this->render_admin('orders/vtambah_orders', $this->form_data(array(
            'no_transaksi' => $this->order_model->generate_number()
        )));
    }

    /**
     * Memvalidasi dan menyimpan order baru yang dibuat dari halaman admin.
     */
    public function simpan()
    {
        $no = trim($this->input->post('no_transaksi'));
        $this->db->where('no_transaksi', $no);

        if ($this->db->count_all_results('orders') > 0) {
            $this->session->set_flashdata('error', 'No transaksi sudah ada!');
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

        $validated = $this->validate_detail_references('dashboard_abidkonveksi/tambah_orders');
        $size_inputs = $this->get_size_inputs();
        $jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal pesanan ' . $this->minimum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

        if ($jumlah > $this->maximum_order_qty) {
            $this->session->set_flashdata('error', 'Maksimal pesanan ' . $this->maximum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

        $harga_lain_lain = $this->get_non_negative_price_input('harga_lain_lain', 'dashboard_abidkonveksi/tambah_orders');
        $keterangan_lain_lain = trim((string) $this->input->post('keterangan_lain_lain', TRUE));
        $catatan_order = trim((string) $this->input->post('catatan_order', TRUE));
        $price_components = $this->order_model->get_order_price_components(
            $validated['id_produk'],
            $validated['id_jenis_kain'],
            $validated['id_media_cetak'],
            $validated['id_varian'],
            $validated['id_kombinasi_warna']
        );
        $price_totals = $this->order_model->calculate_order_price($price_components, $jumlah, $harga_lain_lain);

        $id_order = $this->order_model->insert(array(
            'no_transaksi' => strtoupper($no),
            'tanggal' => $this->input->post('tanggal'),
            'id_customer' => $this->input->post('id_customer'),
            'status' => 'Menunggu Konfirmasi',
            'requires_confirmation' => 1,
            'total_qty' => $jumlah,
            'total_harga' => $price_totals['subtotal'],
            'catatan_order' => $catatan_order,
            'created_at' => date('Y-m-d H:i:s')
        ));

        $upload_result = $this->upload_order_design('gambar');
        if (is_array($upload_result) && isset($upload_result['error'])) {
            $this->order_model->delete($id_order);
            $this->session->set_flashdata('error', $upload_result['error']);
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

        $data_detail = array(
            'id_order' => $id_order,
            'id_produk' => $validated['id_produk'],
            'id_varian' => $validated['id_varian'],
            'id_kombinasi_warna' => $validated['id_kombinasi_warna'],
            'id_media_cetak' => $validated['id_media_cetak'],
            'id_jenis_kain' => $validated['id_jenis_kain'],
            'id_warna' => $validated['id_warna'],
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

        if (!$this->order_model->insert_detail($data_detail)) {
            $this->order_model->delete($id_order);
            $db_error = $this->db->error();
            $message = !empty($db_error['message'])
                ? 'Detail pesanan belum berhasil disimpan: ' . $db_error['message']
                : 'Detail pesanan belum berhasil disimpan.';
            $this->session->set_flashdata('error', $message);
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

        $this->session->set_flashdata('success', 'Pesanan sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    /**
     * Menampilkan form edit order berdasarkan ID order.
     */
    public function edit($id)
    {
        $this->render_admin('orders/veditorders', $this->form_data(array(
            'orders' => $this->order_model->find($id)->result()
        )));
    }

    /**
     * Memvalidasi dan menyimpan perubahan order beserta detail ukurannya.
     */
    public function update()
    {
        $id = (int) $this->input->post('id');
        $id_detail = $this->input->post('id_detail');
        $order = $this->order_model->find_order($id);

        if (!$order) {
            show_404();
        }

        // Price and specifications become immutable after admin confirms the bill.
        if (!empty($order->price_locked_at) || $order->payment_status !== 'unpaid') {
            $this->session->set_flashdata('error', 'Pesanan sudah dikunci untuk pembayaran dan tidak dapat diedit.');
            redirect('dashboard_abidkonveksi/lihat_orders');
        }

        $validated = $this->validate_detail_references('dashboard_abidkonveksi/edit_orders/' . $id);
        $size_inputs = $this->get_size_inputs();
        $jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal pesanan ' . $this->minimum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/edit_orders/' . $id);
        }

        if ($jumlah > $this->maximum_order_qty) {
            $this->session->set_flashdata('error', 'Maksimal pesanan ' . $this->maximum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/edit_orders/' . $id);
        }

        $harga_lain_lain = $this->get_non_negative_price_input('harga_lain_lain', 'dashboard_abidkonveksi/edit_orders/' . $id);
        $keterangan_lain_lain = trim((string) $this->input->post('keterangan_lain_lain', TRUE));
        $catatan_order = trim((string) $this->input->post('catatan_order', TRUE));
        $price_components = $this->order_model->get_order_price_components(
            $validated['id_produk'],
            $validated['id_jenis_kain'],
            $validated['id_media_cetak'],
            $validated['id_varian'],
            $validated['id_kombinasi_warna']
        );
        $price_totals = $this->order_model->calculate_order_price($price_components, $jumlah, $harga_lain_lain);

        $this->order_model->update($id, array(
            'no_transaksi' => strtoupper($this->input->post('no_transaksi')),
            'tanggal' => $this->input->post('tanggal'),
            'id_customer' => $this->input->post('id_customer'),
            'total_qty' => $jumlah,
            'total_harga' => $price_totals['subtotal'],
            'catatan_order' => $catatan_order
        ));

        $data_detail = array(
            'id_produk' => $validated['id_produk'],
            'id_varian' => $validated['id_varian'],
            'id_kombinasi_warna' => $validated['id_kombinasi_warna'],
            'id_media_cetak' => $validated['id_media_cetak'],
            'id_jenis_kain' => $validated['id_jenis_kain'],
            'id_warna' => $validated['id_warna'],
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

        $existing_detail = $id_detail ? $this->order_model->find_detail($id_detail) : NULL;
        $upload_result = $this->upload_order_design('gambar');

        if (is_array($upload_result) && isset($upload_result['error'])) {
            $this->session->set_flashdata('error', $upload_result['error']);
            redirect('dashboard_abidkonveksi/edit_orders/' . $id);
        }

        if (is_array($upload_result) && isset($upload_result['file_name'])) {
            $data_detail['gambar'] = $upload_result['file_name'];
            if ($existing_detail && !empty($existing_detail->gambar) && file_exists('./assets/uploads/' . $existing_detail->gambar)) {
                unlink('./assets/uploads/' . $existing_detail->gambar);
            }
        }

        foreach ($size_inputs as $field => $value) {
            $data_detail[$field] = $value;
        }

        if ($id_detail) {
            $this->order_model->update_detail($id_detail, $data_detail);
        } else {
            $data_detail['id_order'] = $id;
            $this->order_model->insert_detail($data_detail);
        }

        $this->session->set_flashdata('success', 'Pesanan sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    /**
     * Memperbarui status order melalui AJAX dengan alur status yang dibatasi.
     */
    public function update_status()
    {
        $id = (int) $this->input->post('id');
        $new_status = trim((string) $this->input->post('status'));
        $order = $this->order_model->find_order($id);

        $this->output->set_content_type('application/json');

        if (!$order) {
            return $this->output->set_output(json_encode(array(
                'success' => FALSE,
                'message' => 'Order tidak ditemukan.'
            )));
        }

        $transition_error = $this->get_status_transition_error($order, $new_status);
        if ($transition_error !== '') {
            return $this->output->set_output(json_encode(array(
                'success' => FALSE,
                'message' => $transition_error
            )));
        }

        $update_data = array('status' => $new_status);

        // Confirming the quote freezes the amount used by DP and final payment.
        if ($order->status === 'Menunggu Konfirmasi' && $new_status === 'Menunggu DP') {
            $update_data['price_locked_at'] = date('Y-m-d H:i:s');
            $update_data['payment_status'] = 'unpaid';
        }

        if ($new_status === 'Batal') {
            $update_data['payment_status'] = 'cancelled';
        }

        if (!$this->order_model->update($id, $update_data)) {
            return $this->output->set_output(json_encode(array(
                'success' => FALSE,
                'message' => 'Status belum berhasil diperbarui.'
            )));
        }

        return $this->output->set_output(json_encode(array(
            'success' => TRUE,
            'message' => 'Status order sudah diperbarui.',
            'status' => $new_status,
            'payment_status' => isset($update_data['payment_status'])
                ? $update_data['payment_status']
                : $order->payment_status
        )));
    }

    /**
     * Menghapus order dan file desain yang terkait jika tersedia.
     */
    public function hapus($id)
    {
        $this->require_post_request();

        // Payment rows are financial audit data and must never disappear with
        // a normal delete action. Cancel the order through status instead.
        if ($this->payment_model->has_payment_records((int) $id)) {
            $this->session->set_flashdata('error', 'Order memiliki riwayat pembayaran dan tidak boleh dihapus. Gunakan status Batal sesuai prosedur refund.');
            redirect('dashboard_abidkonveksi/lihat_orders');
        }

        foreach ($this->order_model->details($id)->result() as $detail) {
            if (!empty($detail->gambar) && file_exists('./assets/uploads/' . $detail->gambar)) {
                unlink('./assets/uploads/' . $detail->gambar);
            }
        }

        $this->order_model->delete($id);
        $this->session->set_flashdata('success', 'Pesanan sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    /**
     * Menampilkan invoice atau struk order admin untuk cetak langsung.
     */
    public function cetak($id)
    {
        $invoice = $this->order_model->invoice($id)->row();
        if (!$invoice) {
            show_404();
        }

        $this->load->view('customer/partials/receipt_preview', array(
            'receipt_orders' => array($invoice),
            'receipt_direct' => TRUE
        ));
    }

    public function download_desain($id_detail)
    {
        $detail = $this->order_model->find_detail($id_detail);

        if (!$detail || empty($detail->gambar)) {
            show_404();
        }

        $file_name = basename($detail->gambar);
        $file_path = FCPATH . 'assets/uploads/' . $file_name;

        if (!is_file($file_path)) {
            show_404();
        }

        force_download($file_name, file_get_contents($file_path));
    }

    /**
     * Mengumpulkan data master yang dibutuhkan form tambah/edit order.
     */
    private function form_data($extra = array())
    {
        return array_merge(array(
            'customer' => $this->customer_model->all()->result(),
            'produk' => $this->product_model->catalog()->result(),
            'varian' => $this->reference_model->varian_baju()->result(),
            'kombinasi_warna' => $this->reference_model->kombinasi_warna()->result(),
            'media_cetak' => $this->reference_model->media_cetak()->result(),
            'jenis_kain' => $this->reference_model->jenis_kain()->result(),
            'warna' => $this->reference_model->warna()->result(),
            'size_fields' => $this->size_fields,
            'minimum_order_qty' => $this->minimum_order_qty,
            'maximum_order_qty' => $this->maximum_order_qty
        ), $extra);
    }

    private function get_non_negative_price_input($field, $redirect_url)
    {
        $raw_value = trim((string) $this->input->post($field, TRUE));

        if ($raw_value === '') {
            return 0;
        }

        $normalized = str_replace(array('.', ','), array('', '.'), $raw_value);

        if (!is_numeric($normalized) || (float) $normalized < 0) {
            $this->session->set_flashdata('error', 'Harga lain-lain harus berupa angka valid dan tidak boleh negatif.');
            redirect($redirect_url);
        }

        return (float) $normalized;
    }

    /**
     * Memastikan satu nilai referensi master data valid dan tersedia.
     */
    private function validate_order_reference($value, $table, $primary_key, $label, $required = FALSE)
    {
        $value = trim((string) $value);

        if ($value === '') {
            return array('valid' => !$required, 'value' => NULL, 'message' => $required ? 'Silakan pilih ' . strtolower($label) . '.' : NULL);
        }

        if (!ctype_digit($value)) {
            return array('valid' => FALSE, 'value' => NULL, 'message' => $label . ' tidak valid.');
        }

        $normalized_value = (int) $value;
        if (!$this->reference_model->record_exists($table, $primary_key, $normalized_value)) {
            return array('valid' => FALSE, 'value' => NULL, 'message' => $label . ' yang dipilih tidak tersedia lagi. Silakan pilih ulang.');
        }

        return array('valid' => TRUE, 'value' => $normalized_value, 'message' => NULL);
    }

    /**
     * Memvalidasi seluruh pilihan detail order dan relasinya terhadap produk.
     */
    private function validate_detail_references($redirect_url)
    {
        $references = array(
            'id_produk' => array('produk', 'id_produk', 'Produk', TRUE),
            'id_varian' => array('varian_baju', 'id_varian', 'Varian', FALSE),
            'id_kombinasi_warna' => array('kombinasi_warna', 'id_kombinasi_warna', 'Kombinasi warna', FALSE),
            'id_media_cetak' => array('media_cetak', 'id_media_cetak', 'Media cetak', FALSE),
            'id_jenis_kain' => array('jenis_kain', 'id_jenis_kain', 'Jenis kain', TRUE),
            'id_warna' => array('warna', 'id_warna', 'Warna', TRUE)
        );
        $validated = array();

        foreach ($references as $field => $config) {
            list($table, $primary_key, $label, $required) = $config;
            $result = $this->validate_order_reference($this->input->post($field), $table, $primary_key, $label, $required);
            if (!$result['valid']) {
                $this->session->set_flashdata('error', $result['message']);
                redirect($redirect_url);
            }
            $validated[$field] = $result['value'];
        }

        $product_checks = array(
            'id_varian' => array('produk_varian_baju', 'id_varian', 'Varian'),
            'id_kombinasi_warna' => array('produk_kombinasi_warna', 'id_kombinasi_warna', 'Kombinasi warna'),
            'id_media_cetak' => array('produk_media_cetak', 'id_media_cetak', 'Media cetak'),
            'id_jenis_kain' => array('produk_jenis_kain', 'id_jenis_kain', 'Jenis kain')
        );

        foreach ($product_checks as $field => $config) {
            if ($validated[$field] === NULL) {
                continue;
            }

            list($relation_table, $relation_column, $label) = $config;
            if (!$this->reference_model->is_related_to_product($relation_table, $relation_column, $validated[$field], $validated['id_produk'])) {
                $this->session->set_flashdata('error', $label . ' tidak sesuai dengan produk yang dipilih.');
                redirect($redirect_url);
            }
        }

        if (!$this->reference_model->is_warna_related_to_jenis_kain($validated['id_warna'], $validated['id_jenis_kain'])) {
            $this->session->set_flashdata('error', 'Warna tidak sesuai dengan jenis kain yang dipilih.');
            redirect($redirect_url);
        }

        return $validated;
    }

    /**
     * Mengunggah file desain order admin ke folder upload.
     */
    private function upload_order_design($field_name = 'gambar')
    {
        if (empty($_FILES[$field_name]['name'])) {
            return NULL;
        }

        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 10240;
        $config['file_name'] = 'order_design_' . time();
        $config['file_ext_tolower'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => strip_tags($this->upload->display_errors()));
        }

        $file = $this->upload->data();
        return array('file_name' => $file['file_name']);
    }

    /**
     * Memastikan perubahan status order hanya maju sesuai alur yang diizinkan.
     */
    private function get_status_transition_error($order, $new_status)
    {
        $flow = array(
            'Menunggu Konfirmasi',
            'Menunggu DP',
            'Proses',
            'Pelunasan',
            'Selesai'
        );

        $current_status = $order->status;

        if ($current_status === $new_status) {
            return '';
        }

        if ($current_status === 'Selesai' || $current_status === 'Batal') {
            return 'Order yang selesai atau dibatalkan tidak dapat diubah lagi.';
        }

        if ($new_status === 'Batal') {
            if ($this->payment_model->has_payment_records($order->id)) {
                return 'Order yang memiliki transaksi pembayaran tidak dapat langsung dibatalkan. Selesaikan proses refund terlebih dahulu.';
            }
            return '';
        }

        $current_index = array_search($current_status, $flow, TRUE);
        $new_index = array_search($new_status, $flow, TRUE);

        if ($current_index === FALSE || $new_index === FALSE) {
            return 'Status order tidak dikenali.';
        }

        if ($new_index !== $current_index + 1) {
            return 'Status hanya bisa maju satu tahap dan tidak bisa kembali.';
        }

        if ($new_status === 'Proses' && $order->payment_status !== 'dp_paid') {
            return 'Status Proses hanya ditetapkan otomatis setelah DP terverifikasi oleh Midtrans.';
        }

        if ($new_status === 'Pelunasan' && $order->payment_status !== 'dp_paid') {
            return 'Pelunasan hanya dapat dimulai setelah DP lunas.';
        }

        if ($new_status === 'Selesai' && $order->payment_status !== 'paid') {
            return 'Pesanan hanya dapat diselesaikan setelah pelunasan terverifikasi.';
        }

        return '';
    }

}
