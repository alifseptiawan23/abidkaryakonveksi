<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Order_model', 'order_model');
        $this->load->model('admin/Product_model', 'product_model');
        $this->load->model('admin/Customer_model', 'customer_model');
        $this->load->model('admin/Reference_model', 'reference_model');
    }

    public function index()
    {
        $this->render_admin('orders/vorders', array(
            'orders' => $this->order_model->all()->result()
        ));
    }

    public function tambah()
    {
        $this->render_admin('orders/vtambah_orders', $this->form_data(array(
            'no_transaksi' => $this->order_model->generate_number()
        )));
    }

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

        $id_order = $this->order_model->insert(array(
            'no_transaksi' => strtoupper($no),
            'tanggal' => $this->input->post('tanggal'),
            'id_customer' => $this->input->post('id_customer'),
            'status' => $this->input->post('status'),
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
            'id_media_cetak' => $validated['id_media_cetak'],
            'id_jenis_kain' => $validated['id_jenis_kain'],
            'id_warna' => $validated['id_warna'],
            'jumlah' => $jumlah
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

    public function edit($id)
    {
        $this->render_admin('orders/veditorders', $this->form_data(array(
            'orders' => $this->order_model->find($id)->result()
        )));
    }

    public function update()
    {
        $id = (int) $this->input->post('id');
        $id_detail = $this->input->post('id_detail');

        $this->order_model->update($id, array(
            'no_transaksi' => strtoupper($this->input->post('no_transaksi')),
            'tanggal' => $this->input->post('tanggal'),
            'id_customer' => $this->input->post('id_customer'),
            'status' => $this->input->post('status')
        ));

        $validated = $this->validate_detail_references('dashboard_abidkonveksi/edit_orders/' . $id);
        $size_inputs = $this->get_size_inputs();
        $jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal pesanan ' . $this->minimum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/edit_orders/' . $id);
        }

        $data_detail = array(
            'id_produk' => $validated['id_produk'],
            'id_varian' => $validated['id_varian'],
            'id_media_cetak' => $validated['id_media_cetak'],
            'id_jenis_kain' => $validated['id_jenis_kain'],
            'id_warna' => $validated['id_warna'],
            'jumlah' => $jumlah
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

    public function hapus($id)
    {
        foreach ($this->order_model->details($id)->result() as $detail) {
            if (!empty($detail->gambar) && file_exists('./assets/uploads/' . $detail->gambar)) {
                unlink('./assets/uploads/' . $detail->gambar);
            }
        }

        $this->order_model->delete($id);
        $this->session->set_flashdata('success', 'Pesanan sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    public function cetak($id)
    {
        $invoice = $this->order_model->invoice($id)->row();
        if (!$invoice) {
            show_404();
        }

        $this->load->view('admin/orders/vcetak_orders', array(
            'invoice' => $invoice,
            'size_breakdown' => $this->build_size_breakdown($invoice),
            'keterangan' => $this->invoice_keterangan($invoice),
            'company' => $this->company_profile()
        ));
    }

    private function form_data($extra = array())
    {
        return array_merge(array(
            'customer' => $this->customer_model->all()->result(),
            'produk' => $this->product_model->catalog()->result(),
            'varian' => $this->reference_model->varian_baju()->result(),
            'media_cetak' => $this->reference_model->media_cetak()->result(),
            'jenis_kain' => $this->reference_model->jenis_kain()->result(),
            'warna' => $this->reference_model->warna()->result(),
            'size_fields' => $this->size_fields
        ), $extra);
    }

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

    private function validate_detail_references($redirect_url)
    {
        $references = array(
            'id_produk' => array('produk', 'id_produk', 'Produk', TRUE),
            'id_varian' => array('varian_baju', 'id_varian', 'Varian', FALSE),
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

        foreach (array('id_varian' => 'Varian', 'id_media_cetak' => 'Media cetak', 'id_jenis_kain' => 'Jenis kain') as $field => $label) {
            if ($validated[$field] === NULL) {
                continue;
            }

            $table = $field === 'id_jenis_kain' ? 'jenis_kain' : ($field === 'id_varian' ? 'varian_baju' : 'media_cetak');
            $primary_key = $field === 'id_jenis_kain' ? 'id_jenis_kain' : ($field === 'id_varian' ? 'id_varian' : 'id_media_cetak');
            $reference_product_id = $this->reference_model->parent_id($table, $primary_key, $validated[$field], 'id_produk');

            if ($reference_product_id !== NULL && $reference_product_id !== $validated['id_produk']) {
                $this->session->set_flashdata('error', $label . ' tidak sesuai dengan produk yang dipilih.');
                redirect($redirect_url);
            }
        }

        $warna_kain_id = $this->reference_model->parent_id('warna', 'id_warna', $validated['id_warna'], 'id_jenis_kain');
        if ($warna_kain_id !== NULL && $warna_kain_id !== $validated['id_jenis_kain']) {
            $this->session->set_flashdata('error', 'Warna tidak sesuai dengan jenis kain yang dipilih.');
            redirect($redirect_url);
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
        $config['file_name'] = 'order_design_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => strip_tags($this->upload->display_errors()));
        }

        $file = $this->upload->data();
        return array('file_name' => $file['file_name']);
    }

    private function invoice_keterangan($invoice)
    {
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
        return $keterangan;
    }

    private function company_profile()
    {
        return array(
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
    }
}
