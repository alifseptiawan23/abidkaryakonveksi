<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_kain extends MY_Admin_Controller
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
        $this->render_admin('jenis_kain/vjenis_kain', array('jenis_kain' => $this->reference_model->jenis_kain()->result()));
    }

    public function tambah()
    {
        $this->render_admin('jenis_kain/vtambah_jenis_kain', array('produk' => $this->product_model->catalog()->result()));
    }

    public function simpan()
    {
        $this->master_model->insert('jenis_kain', array(
            'nama_kain' => $this->input->post('nama_kain'),
            'harga_kain' => $this->input->post('harga_kain'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL
        ));
        $this->session->set_flashdata('success', 'Jenis kain sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function edit($id)
    {
        $this->render_admin('jenis_kain/vedit_jenis_kain', array(
            'jenis_kain' => $this->master_model->find('jenis_kain', array('id_jenis_kain' => (int) $id))->result(),
            'produk' => $this->product_model->catalog()->result()
        ));
    }

    public function update()
    {
        $this->master_model->update('jenis_kain', array('id_jenis_kain' => $this->input->post('id_jenis_kain')), array(
            'nama_kain' => $this->input->post('nama_kain'),
            'harga_kain' => $this->input->post('harga_kain'),
            'id_produk' => $this->input->post('id_produk') !== '' ? $this->input->post('id_produk') : NULL
        ));
        $this->session->set_flashdata('success', 'Jenis kain sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function hapus($id)
    {
        $this->master_model->delete('jenis_kain', array('id_jenis_kain' => (int) $id));
        $this->session->set_flashdata('success', 'Jenis kain sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }
}
