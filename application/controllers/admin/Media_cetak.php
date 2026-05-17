<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_cetak extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Reference_model', 'reference_model');
        $this->load->model('admin/Product_model', 'product_model');
        $this->load->model('admin/Master_model', 'master_model');
    }

    public function index()
    {
        $this->render_admin('media_cetak/vmedia_cetak', array('media_cetak' => $this->reference_model->media_cetak()->result()));
    }

    public function tambah()
    {
        $this->render_admin('media_cetak/vtambah_media_cetak', array('produk' => $this->product_model->catalog()->result()));
    }

    public function simpan()
    {
        $this->master_model->insert('media_cetak', array(
            'nama_media_cetak' => $this->input->post('nama_media_cetak'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL
        ));
        $this->session->set_flashdata('success', 'Media cetak sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }

    public function edit($id)
    {
        $this->render_admin('media_cetak/vedit_media_cetak', array(
            'media_cetak' => $this->master_model->find('media_cetak', array('id_media_cetak' => (int) $id))->result(),
            'produk' => $this->product_model->catalog()->result()
        ));
    }

    public function update()
    {
        $this->master_model->update('media_cetak', array('id_media_cetak' => $this->input->post('id_media_cetak')), array(
            'nama_media_cetak' => $this->input->post('nama_media_cetak'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL
        ));
        $this->session->set_flashdata('success', 'Media cetak sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }

    public function hapus($id)
    {
        $this->master_model->delete('media_cetak', array('id_media_cetak' => (int) $id));
        $this->session->set_flashdata('success', 'Media cetak sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_media_cetak');
    }
}
