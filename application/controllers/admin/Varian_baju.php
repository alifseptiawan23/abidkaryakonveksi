<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Varian_baju extends MY_Admin_Controller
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
        $this->render_admin('varian/vvarian_baju', array('varian' => $this->reference_model->varian_baju()->result()));
    }

    public function tambah()
    {
        $this->render_admin('varian/vtambah_varian_baju', array('produk' => $this->product_model->catalog()->result()));
    }

    public function simpan()
    {
        $this->master_model->insert('varian_baju', array(
            'nama_varian' => $this->input->post('nama_varian'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL,
            'harga_varian' => $this->input->post('harga_varian') !== '' ? $this->input->post('harga_varian') : NULL
        ));
        $this->session->set_flashdata('success', 'Varian baju sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }

    public function edit($id)
    {
        $this->render_admin('varian/vedit_varian_baju', array(
            'varian' => $this->master_model->find('varian_baju', array('id_varian' => (int) $id))->result(),
            'produk' => $this->product_model->catalog()->result()
        ));
    }

    public function update()
    {
        $this->master_model->update('varian_baju', array('id_varian' => $this->input->post('id_varian')), array(
            'nama_varian' => $this->input->post('nama_varian'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL,
            'harga_varian' => $this->input->post('harga_varian') !== '' ? $this->input->post('harga_varian') : NULL
        ));
        $this->session->set_flashdata('success', 'Varian baju sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }

    public function hapus($id)
    {
        $this->master_model->delete('varian_baju', array('id_varian' => (int) $id));
        $this->session->set_flashdata('success', 'Varian baju sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_varian_baju');
    }
}
