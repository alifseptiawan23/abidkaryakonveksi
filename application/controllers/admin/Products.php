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
        $this->render_admin('produk/vtambah_produk', array(
            'kode_produk' => $this->product_model->generate_code()
        ));
    }

    public function simpan()
    {
        $nama_produk = trim($this->input->post('nama_produk'));

        if ($nama_produk === '') {
            $this->session->set_flashdata('error', 'Nama produk harus diisi.');
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 10240;
        $config['file_name'] = 'produk_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('gambar')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('dashboard_abidkonveksi/tambah_produk');
        }

        $file = $this->upload->data();
        $this->product_model->insert(array(
            'kode_produk' => strtoupper($this->product_model->generate_code()),
            'nama_produk' => $nama_produk,
            'deskripsi' => $this->input->post('deskripsi'),
            'harga_produk' => $this->input->post('harga_produk'),
            'gambar' => $file['file_name'],
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 'Admin'
        ));

        $this->session->set_flashdata('success', 'Produk sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_produk');
    }

    public function edit($id)
    {
        $this->render_admin('produk/veditproduk', array(
            'produk' => $this->db->get_where('produk', array('id_produk' => (int) $id))->result()
        ));
    }

    public function update()
    {
        $id = (int) $this->input->post('id_produk');
        $data = array(
            'nama_produk' => $this->input->post('nama_produk'),
            'deskripsi' => $this->input->post('deskripsi'),
            'harga_produk' => $this->input->post('harga_produk')
        );

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/uploads/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size'] = 10240;
            $config['file_name'] = 'produk_' . time();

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

        $this->product_model->update($id, $data);
        $this->session->set_flashdata('success', 'Produk sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_produk');
    }

    public function hapus($id)
    {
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
}
