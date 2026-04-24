<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_abidkonveksi extends CI_Controller {

    private $minimum_order_qty = 12;
    private $size_fields = array('s', 'm', 'l', 'xl', '2xl', '3xl', '4xl', '5xl');

	public function __construct()
	{
		parent::__construct();
		$this->load->model('konveksi_model'); // Model di-load di sini
		$this->load->helper('url');
		$this->load->library('session');
	}

	public function index()
	{
        $summary = $this->konveksi_model->get_admin_dashboard_summary();
        $monthly_sales = $this->konveksi_model->get_admin_monthly_sales(date('Y'))->result();
        $monthly_map = array();
        $month_labels = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');

        foreach ($monthly_sales as $item) {
            $monthly_map[(int) $item->bulan] = array(
                'total_order' => (int) $item->total_order,
                'total_qty' => (int) $item->total_qty
            );
        }

        $chart_order_data = array();
        $chart_qty_data = array();

        for ($month = 1; $month <= 12; $month++) {
            $chart_order_data[] = isset($monthly_map[$month]) ? $monthly_map[$month]['total_order'] : 0;
            $chart_qty_data[] = isset($monthly_map[$month]) ? $monthly_map[$month]['total_qty'] : 0;
        }

        $data = array(
            'summary' => $summary,
            'dashboard_orders' => $this->konveksi_model->get_dashboard_orders(8)->result(),
            'month_labels' => $month_labels,
            'chart_order_data' => $chart_order_data,
            'chart_qty_data' => $chart_qty_data
        );

		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('template/content', $data); // View beranda dashboard
		$this->load->view('template/footer');
	}

    private function get_size_inputs()
    {
        $size_inputs = array();

        foreach ($this->size_fields as $field) {
            $post_key = 'size_' . str_replace('xl', 'xl', $field);
            $value = (int) $this->input->post($post_key);
            $size_inputs[$field] = max(0, $value);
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
            'id_produk' => array('produk', 'id_produk', 'Produk', TRUE),
            'id_varian' => array('varian_baju', 'id_varian', 'Varian', FALSE),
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
            'id_varian' => array('varian_baju', 'id_varian', 'Varian'),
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

    private function normalize_category($text)
    {
        $text = strtolower(trim((string) $text));
        $text = preg_replace('/[^a-z0-9]+/', '_', $text);
        return trim($text, '_');
    }

    private function build_size_breakdown($order)
    {
        $size_map = array(
            'S'   => isset($order->s) ? $order->s : 0,
            'M'   => isset($order->m) ? $order->m : 0,
            'L'   => isset($order->l) ? $order->l : 0,
            'XL'  => isset($order->xl) ? $order->xl : 0,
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

    private function upload_order_design($field_name = 'gambar')
    {
        if (empty($_FILES[$field_name]['name'])) {
            return NULL;
        }

        $config['upload_path']   = './assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size']      = 10240;
        $config['file_name']     = 'order_design_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return array('error' => strip_tags($this->upload->display_errors()));
        }

        $file = $this->upload->data();
        return array('file_name' => $file['file_name']);
    }

	// ============================================
	// ================= PRODUK ===================
	// ============================================

	public function lihat_produk()
	{
		$data['produk'] = $this->konveksi_model->lihat_data()->result();

		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('produk/vproduk', $data);
		$this->load->view('template/footer');
	}

	public function tambah_produk()
	{
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('produk/vtambah_produk', $data);
		$this->load->view('template/footer');
	}

	public function simpan_produk()
	{
		$kode_produk = trim($this->input->post('kode_produk'));
		$nama_produk = trim($this->input->post('nama_produk'));
        $id_kategori = (int) $this->input->post('id_kategori');
        $kategori = $this->konveksi_model->get_kategori_by_id($id_kategori);

		if (empty($kode_produk) || empty($nama_produk) || !$kategori) {
			$this->session->set_flashdata('error', 'Kode, Nama, dan Kategori Produk wajib diisi!');
			redirect('dashboard_abidkonveksi/tambah_produk');
		}

		// cek duplikat
		$this->db->where('kode_produk', $kode_produk);
		if ($this->db->count_all_results('produk') > 0) {
			$this->session->set_flashdata('error', 'Kode sudah dipakai! Silakan gunakan kode lain.');
			redirect('dashboard_abidkonveksi/tambah_produk');
		}

		// upload gambar
		$config['upload_path']   = './assets/uploads/';
		$config['allowed_types'] = 'jpg|png|jpeg';
		$config['max_size']      = 10240; // Max 10MB
		$config['file_name']     = 'produk_' . time();

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('gambar')) {
			$this->session->set_flashdata('error', $this->upload->display_errors());
			redirect('dashboard_abidkonveksi/tambah_produk');
		}

		$file = $this->upload->data();

		$data = array(
			'kode_produk' => strtoupper($kode_produk),
			'nama_produk' => $nama_produk,
            'id_kategori' => $id_kategori,
			'deskripsi'   => $this->input->post('deskripsi'),
			'harga'       => $this->input->post('harga'),
			// Stok dihapus sesuai dengan database
			'gambar'      => $file['file_name'],
			'created_at'  => date('Y-m-d H:i:s'),
			'created_by'  => 'Admin' // Sesuaikan jika ada session login
		);

		$this->konveksi_model->simpan_data($data); // Pastikan ini menyimpan ke tabel produk

		$this->session->set_flashdata('success', 'Produk berhasil ditambahkan!');
		redirect('dashboard_abidkonveksi/lihat_produk');
	}

	public function edit_produk($id)
	{
		// Asumsi konveksi_model memiliki fungsi edit_data yang menerima parameter id dan nama tabel
		$data['produk'] = $this->konveksi_model->edit_data(['id_produk' => $id], 'produk')->result();
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();

		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('produk/veditproduk', $data);
		$this->load->view('template/footer');
	}

	public function update_produk()
	{
		$id = $this->input->post('id_produk');
        $id_kategori = (int) $this->input->post('id_kategori');
        $kategori = $this->konveksi_model->get_kategori_by_id($id_kategori);

        if (!$kategori) {
            $this->session->set_flashdata('error', 'Kategori produk wajib diisi!');
            redirect('dashboard_abidkonveksi/edit_produk/' . $id);
        }

		$data = array(
			'nama_produk' => $this->input->post('nama_produk'),
            'id_kategori' => $id_kategori,
			'deskripsi'   => $this->input->post('deskripsi'),
			'harga'       => $this->input->post('harga')
			// Stok dihapus
		);

		// Jika ada upload gambar baru
		if (!empty($_FILES['gambar']['name'])) {
			$config['upload_path']   = './assets/uploads/';
			$config['allowed_types'] = 'jpg|png|jpeg';
			$config['max_size']      = 10240;
			$config['file_name']     = 'produk_' . time();

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambar')) {
				// Hapus gambar lama
				$old_data = $this->konveksi_model->edit_data(['id_produk' => $id], 'produk')->row();
				if ($old_data && $old_data->gambar && file_exists('./assets/uploads/' . $old_data->gambar)) {
					unlink('./assets/uploads/' . $old_data->gambar);
				}

				// Set gambar baru ke array data
				$file = $this->upload->data();
				$data['gambar'] = $file['file_name'];
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('dashboard_abidkonveksi/edit_produk/' . $id);
			}
		}

		$this->konveksi_model->update_data(['id_produk' => $id], $data, 'produk');

		$this->session->set_flashdata('success', 'Produk berhasil diupdate!');
		redirect('dashboard_abidkonveksi/lihat_produk');
	}

	public function hapus_produk($id)
	{
		// Hapus gambar fisik dari folder uploads
		$produk = $this->konveksi_model->edit_data(['id_produk' => $id], 'produk')->row();
		if ($produk && $produk->gambar && file_exists('./assets/uploads/' . $produk->gambar)) {
			unlink('./assets/uploads/' . $produk->gambar);
		}

		// Hapus dari database (Pastikan model hapus_data menggunakan id_produk)
		$this->konveksi_model->hapus_data($id);

		$this->session->set_flashdata('success', 'Produk berhasil dihapus!');
		redirect('dashboard_abidkonveksi/lihat_produk');
	}

	// ============================================
	// ================ CUSTOMER ==================
	// ============================================

	public function lihat_customer()
	{
		$data['customer'] = $this->konveksi_model->lihat_customer()->result();

		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('customer/vcustomer', $data);
		$this->load->view('template/footer');
	}

	public function tambah_customer()
	{
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('customer/vtambah_customer');
        $this->load->view('template/footer');
	}

	public function simpan_customer()
    {
        $kode_baru = $this->konveksi_model->generate_kode_customer();

        $data = array(
            'kode_customer' => $kode_baru,
            'nama_customer' => $this->input->post('nama_customer'),
            'alamat'        => $this->input->post('alamat'),
            'no_hp'         => $this->input->post('no_hp')
        );

        $simpan = $this->konveksi_model->simpan_customer($data);

        if ($simpan) {
            $this->session->set_flashdata('success', 'Customer berhasil disimpan dengan Kode: ' . $kode_baru);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data customer!');
        }

        redirect('dashboard_abidkonveksi/lihat_customer');
    }

	public function edit_customer($id)
    {
        $data['customer'] = $this->konveksi_model->edit_data(['id'=>$id], 'customer')->row_array(); 

        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('customer/veditcustomer', $data);
        $this->load->view('template/footer');
    }

    public function update_customer()
    {
        $id = $this->input->post('id');

        $data = array(
            'nama_customer' => $this->input->post('nama_customer'),
            'alamat'        => $this->input->post('alamat'),
            'no_hp'         => $this->input->post('no_hp')
        );

        $this->konveksi_model->update_data(['id'=>$id], $data, 'customer');

        $this->session->set_flashdata('success', 'Customer berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_customer');
    }

    public function hapus_customer($id)
    {
        $this->konveksi_model->hapus_customer($id);

        $this->session->set_flashdata('success', 'Customer berhasil dihapus!');
        redirect('dashboard_abidkonveksi/lihat_customer');
    }

	// ============================================
	// ================= ORDERS ===================
	// ============================================

	public function lihat_orders()
	{
		$data['orders'] = $this->konveksi_model->lihat_orders()->result();

		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('orders/vorders', $data);
		$this->load->view('template/footer');
	}

	public function tambah_orders() 
	{
		// 1. LOGIKA GENERATE NO TRANSAKSI OTOMATIS
		$hari_ini = date('Ymd');
		$this->db->like('no_transaksi', 'ORD-'.$hari_ini);
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$cek_order = $this->db->get('orders')->row();

		if ($cek_order) {
			$no_terakhir = explode('-', $cek_order->no_transaksi); 
			$angka_urut = (int) end($no_terakhir) + 1; 
			$no_transaksi_baru = 'ORD-' . $hari_ini . '-' . sprintf('%04d', $angka_urut); 
		} else {
			$no_transaksi_baru = 'ORD-' . $hari_ini . '-0001';
		}

		$data['no_transaksi'] = $no_transaksi_baru;

		// 2. Ambil data master lainnya untuk dropdown
		$data['customer']   = $this->db->get('customer')->result();
		$data['produk']     = $this->konveksi_model->get_products_catalog()->result();
		$data['varian']     = $this->konveksi_model->lihat_varian_baju()->result();
		$data['media_cetak'] = $this->konveksi_model->lihat_media_cetak()->result();
		$data['jenis_kain'] = $this->konveksi_model->lihat_jenis_kain()->result();
		$data['warna']      = $this->konveksi_model->lihat_warna()->result();
        $data['size_fields'] = $this->size_fields;

		// 3. Load View (Telah diperbaiki agar tidak double load)
		$this->load->view('template/head');
		$this->load->view('template/navbar'); 
		$this->load->view('template/sidebar');
		$this->load->view('orders/vtambah_orders', $data); 
		$this->load->view('template/footer');
	}

	public function simpan_orders()
	{
		$no = trim($this->input->post('no_transaksi'));

		$this->db->where('no_transaksi', $no);
		if ($this->db->count_all_results('orders') > 0) {
			$this->session->set_flashdata('error', 'No transaksi sudah ada!');
			redirect('dashboard_abidkonveksi/tambah_orders');
		}

		// 1. Data Header (Tabel orders)
		$data_orders = array(
			'no_transaksi'  => strtoupper($no),
			'tanggal'       => $this->input->post('tanggal'),
			'id_customer'   => $this->input->post('id_customer'),
			'status'        => $this->input->post('status'),
			'created_at'    => date('Y-m-d H:i:s')
		);

		// 2. Data Detail (Tabel order_details)
        $validated_references = $this->validate_order_detail_references('dashboard_abidkonveksi/tambah_orders');
		$id_produk = $validated_references['id_produk'];
        $id_varian = $validated_references['id_varian'];
        $id_media_cetak = $validated_references['id_media_cetak'];
        $id_jenis_kain = $validated_references['id_jenis_kain'];
        $id_warna = $validated_references['id_warna'];
        $size_inputs = $this->get_size_inputs();
		$jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal order adalah ' . $this->minimum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

		$id_order = $this->konveksi_model->simpan_orders($data_orders);
        $upload_result = $this->upload_order_design('gambar');

        if (is_array($upload_result) && isset($upload_result['error'])) {
            $this->konveksi_model->hapus_orders($id_order);
            $this->session->set_flashdata('error', $upload_result['error']);
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

		$data_detail = array(
			'id_order'      => $id_order,
			'id_produk'     => $id_produk,
			'id_varian'     => $id_varian,
			'id_media_cetak'=> $id_media_cetak,
			'id_jenis_kain' => $id_jenis_kain, 
			'id_warna'      => $id_warna,
			'jumlah'        => $jumlah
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
            redirect('dashboard_abidkonveksi/tambah_orders');
        }

		$this->session->set_flashdata('success', 'Order berhasil ditambahkan!');
		redirect('dashboard_abidkonveksi/lihat_orders');
	}

    public function edit_orders($id)
    {
        $data['orders']     = $this->konveksi_model->get_order_by_id($id)->result();
        $data['customer']   = $this->konveksi_model->lihat_customer()->result();
        $data['produk']     = $this->konveksi_model->lihat_data()->result();
        $data['jenis_kain'] = $this->konveksi_model->lihat_jenis_kain()->result(); 
        $data['warna']      = $this->konveksi_model->lihat_warna()->result();
        $data['varian']     = $this->konveksi_model->lihat_varian_baju()->result();
        $data['media_cetak'] = $this->konveksi_model->lihat_media_cetak()->result();
        $data['size_fields'] = $this->size_fields;

        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('orders/veditorders', $data);
        $this->load->view('template/footer');
    }

    public function update_orders()
    {
        $id = $this->input->post('id');
        $id_detail = $this->input->post('id_detail');

        // 1. Update Header
        $data_orders = array(
            'no_transaksi'  => strtoupper($this->input->post('no_transaksi')),
            'tanggal'       => $this->input->post('tanggal'),
            'id_customer'   => $this->input->post('id_customer'),
            'status'        => $this->input->post('status')
        );

        $this->konveksi_model->update_data(['id'=>$id], $data_orders, 'orders');

        // 2. Update Detail
        $validated_references = $this->validate_order_detail_references('dashboard_abidkonveksi/edit_orders/' . $id);
        $id_produk = $validated_references['id_produk'];
        $id_varian = $validated_references['id_varian'];
        $id_media_cetak = $validated_references['id_media_cetak'];
        $id_jenis_kain = $validated_references['id_jenis_kain'];
        $id_warna = $validated_references['id_warna'];
        $size_inputs = $this->get_size_inputs();
		$jumlah = $this->calculate_total_qty($size_inputs);

        if ($jumlah < $this->minimum_order_qty) {
            $this->session->set_flashdata('error', 'Minimal order adalah ' . $this->minimum_order_qty . ' pcs.');
            redirect('dashboard_abidkonveksi/edit_orders/' . $id);
        }

        $data_detail = array(
            'id_produk'     => $id_produk,
            'id_varian'     => $id_varian,
            'id_media_cetak'=> $id_media_cetak,
            'id_jenis_kain' => $id_jenis_kain,
            'id_warna'      => $id_warna,
            'jumlah'        => $jumlah
        );

        $existing_detail = NULL;
        if ($id_detail) {
            $existing_detail = $this->konveksi_model->edit_data(array('id_detail' => $id_detail), 'order_details')->row();
        }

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
            $this->konveksi_model->update_data(['id_detail' => $id_detail], $data_detail, 'order_details');
        } else {
            // Jika detail belum ada (kasus data lama), buat baru
            $data_detail['id_order'] = $id;
            $this->konveksi_model->simpan_order_details($data_detail);
        }

        $this->session->set_flashdata('success', 'Order berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

	public function hapus_orders($id)
	{
        $details = $this->konveksi_model->lihat_order_details($id)->result();

        foreach ($details as $detail) {
            if (!empty($detail->gambar) && file_exists('./assets/uploads/' . $detail->gambar)) {
                unlink('./assets/uploads/' . $detail->gambar);
            }
        }

		$this->konveksi_model->hapus_orders($id);

		$this->session->set_flashdata('success', 'Order berhasil dihapus!');
		redirect('dashboard_abidkonveksi/lihat_orders'); // Perbaikan Typo Redirect
	}

    public function cetak_orders($id)
    {
        $invoice = $this->konveksi_model->get_order_invoice($id)->row();

        if (!$invoice) {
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

    // ============================================
    // ============ MASTER: JENIS KAIN ============
    // ============================================

    public function lihat_jenis_kain()
    {
        $data['jenis_kain'] = $this->konveksi_model->lihat_jenis_kain()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('jenis_kain/vjenis_kain', $data);
        $this->load->view('template/footer');
    }

    public function tambah_jenis_kain()
    {
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('jenis_kain/vtambah_jenis_kain', $data);
        $this->load->view('template/footer');
    }

    public function simpan_jenis_kain()
    {
        $data = array(
            'nama_kain'  => $this->input->post('nama_kain'),
            'harga_kain' => $this->input->post('harga_kain'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->simpan_master($data, 'jenis_kain');
        $this->session->set_flashdata('success', 'Jenis Kain berhasil ditambahkan!');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function edit_jenis_kain($id)
    {
        $data['jenis_kain'] = $this->konveksi_model->edit_data(['id_jenis_kain' => $id], 'jenis_kain')->result();
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('jenis_kain/vedit_jenis_kain', $data);
        $this->load->view('template/footer');
    }

    public function update_jenis_kain()
    {
        $id = $this->input->post('id_jenis_kain');
        $data = array(
            'nama_kain'  => $this->input->post('nama_kain'),
            'harga_kain' => $this->input->post('harga_kain'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->update_data(['id_jenis_kain' => $id], $data, 'jenis_kain');
        $this->session->set_flashdata('success', 'Jenis Kain berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function hapus_jenis_kain($id)
    {
        $this->konveksi_model->hapus_master(['id_jenis_kain' => $id], 'jenis_kain');
        $this->session->set_flashdata('success', 'Jenis Kain berhasil dihapus!');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    // ============================================
    // ============ MASTER: WARNA =================
    // ============================================

    public function lihat_warna()
    {
        $data['warna'] = $this->konveksi_model->lihat_warna()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('warna/vwarna', $data);
        $this->load->view('template/footer');
    }

    public function tambah_warna()
    {
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('warna/vtambah_warna', $data);
        $this->load->view('template/footer');
    }

    public function simpan_warna()
    {
        $data = array(
            'nama_warna' => $this->input->post('nama_warna'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->simpan_master($data, 'warna');
        $this->session->set_flashdata('success', 'Warna berhasil ditambahkan!');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    public function edit_warna($id)
    {
        $data['warna'] = $this->konveksi_model->edit_data(['id_warna' => $id], 'warna')->result();
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('warna/vedit_warna', $data);
        $this->load->view('template/footer');
    }

    public function update_warna()
    {
        $id = $this->input->post('id_warna');
        $data = array(
            'nama_warna' => $this->input->post('nama_warna'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->update_data(['id_warna' => $id], $data, 'warna');
        $this->session->set_flashdata('success', 'Warna berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    public function hapus_warna($id)
    {
        $this->konveksi_model->hapus_master(['id_warna' => $id], 'warna');
        $this->session->set_flashdata('success', 'Warna berhasil dihapus!');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    // ============================================
    // ============ MASTER: MEDIA CETAK ===========
    // ============================================

    public function lihat_media_cetak()
    {
        $data['media_cetak'] = $this->konveksi_model->lihat_media_cetak()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('media_cetak/vmedia_cetak', $data);
        $this->load->view('template/footer');
    }

    public function tambah_media_cetak()
    {
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('media_cetak/vtambah_media_cetak', $data);
        $this->load->view('template/footer');
    }

    public function simpan_media_cetak()
    {
        $data = array(
            'nama_media_cetak' => $this->input->post('nama_media_cetak'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->simpan_master($data, 'media_cetak');
        $this->session->set_flashdata('success', 'Media Cetak berhasil ditambahkan!');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }

    public function edit_media_cetak($id)
    {
        $data['media_cetak'] = $this->konveksi_model->edit_data(['id_media_cetak' => $id], 'media_cetak')->result();
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('media_cetak/vedit_media_cetak', $data);
        $this->load->view('template/footer');
    }

    public function update_media_cetak()
    {
        $id = $this->input->post('id_media_cetak');
        $data = array(
            'nama_media_cetak' => $this->input->post('nama_media_cetak'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->update_data(['id_media_cetak' => $id], $data, 'media_cetak');
        $this->session->set_flashdata('success', 'Media Cetak berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }

    public function hapus_media_cetak($id)
    {
        $this->konveksi_model->hapus_master(['id_media_cetak' => $id], 'media_cetak');
        $this->session->set_flashdata('success', 'Media Cetak berhasil dihapus!');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }

    // ============================================
    // ============ MASTER: UKURAN ================
    // ============================================

    public function lihat_ukuran()
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan. Silakan atur qty ukuran langsung di form order.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    public function tambah_ukuran()
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan. Silakan atur qty ukuran langsung di form order.');
        redirect('dashboard_abidkonveksi/tambah_orders');
    }

    public function simpan_ukuran()
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan.');
        redirect('dashboard_abidkonveksi/tambah_orders');
    }

    public function edit_ukuran($id)
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    public function update_ukuran()
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    public function hapus_ukuran($id)
    {
        $this->session->set_flashdata('error', 'Master ukuran sudah tidak digunakan.');
        redirect('dashboard_abidkonveksi/lihat_orders');
    }

    // ============================================
    // ============ MASTER: VARIAN BAJU ===========
    // ============================================

    public function lihat_varian_baju()
    {
        $data['varian'] = $this->konveksi_model->lihat_varian_baju()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('varian/vvarian_baju', $data);
        $this->load->view('template/footer');
    }

    public function tambah_varian_baju()
    {
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('varian/vtambah_varian_baju', $data);
        $this->load->view('template/footer');
    }

    public function simpan_varian_baju()
    {
        $data = array(
            'nama_varian' => $this->input->post('nama_varian'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->simpan_master($data, 'varian_baju');
        $this->session->set_flashdata('success', 'Varian Baju berhasil ditambahkan!');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }

    public function edit_varian_baju($id)
    {
        $data['varian'] = $this->konveksi_model->edit_data(['id_varian' => $id], 'varian_baju')->result();
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();
        $this->load->view('template/head');
        $this->load->view('template/navbar'); 
        $this->load->view('template/sidebar');
        $this->load->view('varian/vedit_varian_baju', $data);
        $this->load->view('template/footer');
    }

    public function update_varian_baju()
    {
        $id = $this->input->post('id_varian');
        $data = array(
            'nama_varian' => $this->input->post('nama_varian'),
            'id_kategori' => $this->input->post('id_kategori') !== '' ? $this->input->post('id_kategori') : NULL
        );
        $this->konveksi_model->update_data(['id_varian' => $id], $data, 'varian_baju');
        $this->session->set_flashdata('success', 'Varian Baju berhasil diupdate!');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }

    public function hapus_varian_baju($id)
    {
        $this->konveksi_model->hapus_master(['id_varian' => $id], 'varian_baju');
        $this->session->set_flashdata('success', 'Varian Baju berhasil dihapus!');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }

    // ====================== FORM PRODUK BARU DENGAN KATEGORI ======================

    public function tambah_produk_baru()
    {
        $data['kategori'] = $this->konveksi_model->lihat_kategori()->result();

        $this->load->view('template/head');
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('produk/vtambah_produk_baru', $data);
        $this->load->view('template/footer');
    }

}
