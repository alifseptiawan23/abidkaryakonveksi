<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kombinasi_warna extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Reference_model', 'reference_model');
        $this->load->model('admin/Master_model', 'master_model');
    }

    public function index()
    {
        $this->render_admin('kombinasi_warna/vkombinasi_warna', array(
            'kombinasi_warna' => $this->reference_model->kombinasi_warna()->result()
        ));
    }

    public function tambah()
    {
        $this->render_admin('kombinasi_warna/vtambah_kombinasi_warna');
    }

    public function simpan()
    {
        $this->master_model->insert('kombinasi_warna', array(
            'nama_kombinasi_warna' => $this->input->post('nama_kombinasi_warna'),
            'harga_kombinasi_warna' => $this->input->post('harga_kombinasi_warna') !== '' ? $this->input->post('harga_kombinasi_warna') : NULL
        ));
        $this->session->set_flashdata('success', 'Kombinasi warna sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_kombinasi_warna');
    }

    public function edit($id)
    {
        $this->render_admin('kombinasi_warna/vedit_kombinasi_warna', array(
            'kombinasi_warna' => $this->master_model->find('kombinasi_warna', array('id_kombinasi_warna' => (int) $id))->result()
        ));
    }

    public function update()
    {
        $this->master_model->update('kombinasi_warna', array('id_kombinasi_warna' => $this->input->post('id_kombinasi_warna')), array(
            'nama_kombinasi_warna' => $this->input->post('nama_kombinasi_warna'),
            'harga_kombinasi_warna' => $this->input->post('harga_kombinasi_warna') !== '' ? $this->input->post('harga_kombinasi_warna') : NULL
        ));
        $this->session->set_flashdata('success', 'Kombinasi warna sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_kombinasi_warna');
    }

    public function hapus($id)
    {
        $this->require_post_request();

        $this->master_model->delete('kombinasi_warna', array('id_kombinasi_warna' => (int) $id));
        $this->session->set_flashdata('success', 'Kombinasi warna sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_kombinasi_warna');
    }
}
