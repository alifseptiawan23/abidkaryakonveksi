<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Product_model', 'product_model');
    }

    public function index()
    {
        $this->render_admin('produk/vproduk', array(
            'produk' => $this->product_model->all()->result()
        ));
    }

    public function tambah()
    {
        $this->render_admin('produk/vtambah_produk', array_merge(array(
            'kode_produk' => $this->product_model->generate_code(),
            'selected_relations' => array()
        ), $this->product_model->reference_options()));
    }

    public function simpan()
    {
        $nama_produk = trim($this->input->post('nama_produk'));

        if ($nama_produk === '') {
            $this->session->set_flashdata('error', 'Nama produk harus diisi.');
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $relations = $this->posted_relations();
        if (empty($relations['jenis_kain'])) {
            $this->session->set_flashdata('error', 'Pilih minimal satu jenis kain sebelum menambahkan produk.');
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 10240;
        $config['file_name'] = 'produk_' . time();
        $config['file_ext_tolower'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('gambar')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $file = $this->upload->data();
        $saved = $this->product_model->insert_with_relations(array(
            'kode_produk' => strtoupper($this->product_model->generate_code()),
            'nama_produk' => $nama_produk,
            'deskripsi' => $this->input->post('deskripsi'),
            'harga_produk' => $this->input->post('harga_produk'),
            'gambar' => $file['file_name'],
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 'Admin'
        ), $relations);

        if (!$saved) {
            $this->session->set_flashdata('error', 'Produk belum berhasil ditambahkan. Periksa data produk dan pilihan relasinya.');
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $this->session->set_flashdata('success', 'Produk sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_produk');
    }

    public function edit($id)
    {
        $id = (int) $id;
        $this->render_admin('produk/veditproduk', array_merge(array(
            'produk' => $this->db->get_where('produk', array('id_produk' => $id))->result(),
            'selected_relations' => $this->product_model->relation_ids($id)
        ), $this->product_model->reference_options()));
    }

    public function update()
    {
        $id = (int) $this->input->post('id_produk');
        $relations = $this->posted_relations();

        if (empty($relations['jenis_kain'])) {
            $this->session->set_flashdata('error', 'Pilih minimal satu jenis kain sebelum menyimpan perubahan produk.');
            redirect('dashboard_abidkonveksi/edit_produk/' . $id);
        }

        $data = array(
            'nama_produk' => $this->input->post('nama_produk'),
            'deskripsi' => $this->input->post('deskripsi'),
            'harga_produk' => $this->input->post('harga_produk')
        );

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 10240;
            $config['file_name'] = 'produk_' . time();
            $config['file_ext_tolower'] = TRUE;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('dashboard_abidkonveksi/edit_produk/' . $id);
            }

            $old_data = $this->product_model->find($id);
            if ($old_data && $old_data->gambar && file_exists('./assets/uploads/' . $old_data->gambar)) {
                unlink('./assets/uploads/' . $old_data->gambar);
            }

            $file = $this->upload->data();
            $data['gambar'] = $file['file_name'];
        }

        if (!$this->product_model->update_with_relations($id, $data, $relations)) {
            $this->session->set_flashdata('error', 'Produk belum berhasil diperbarui. Periksa data produk dan pilihan relasinya.');
            redirect('dashboard_abidkonveksi/edit_produk/' . $id);
        }

        $this->session->set_flashdata('success', 'Produk sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_produk');
    }

    public function hapus($id)
    {
        $this->require_post_request();

        $produk = $this->product_model->find($id);
        if ($produk && $produk->gambar && file_exists('./assets/uploads/' . $produk->gambar)) {
            unlink('./assets/uploads/' . $produk->gambar);
        }

        $this->product_model->delete($id);
        $this->session->set_flashdata('success', 'Produk sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_produk');
    }

    public function tambah_baru()
    {
        redirect('dashboard_abidkonveksi/tambah_produk');
    }

    private function posted_relations()
    {
        return array(
            'jenis_kain' => $this->input->post('id_jenis_kain') ? $this->input->post('id_jenis_kain') : array(),
            'media_cetak' => $this->input->post('id_media_cetak') ? $this->input->post('id_media_cetak') : array(),
            'varian_baju' => $this->input->post('id_varian') ? $this->input->post('id_varian') : array(),
            'kombinasi_warna' => $this->input->post('id_kombinasi_warna') ? $this->input->post('id_kombinasi_warna') : array()
        );
    }
}
