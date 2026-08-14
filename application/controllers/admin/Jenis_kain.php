<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_kain extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Reference_model', 'reference_model');
        $this->load->model('admin/Master_model', 'master_model');
    }

    public function index()
    {
        $this->render_admin('jenis_kain/vjenis_kain', array('jenis_kain' => $this->reference_model->jenis_kain()->result()));
    }

    public function tambah()
    {
        $this->render_admin('jenis_kain/vtambah_jenis_kain', array(
            'warna' => $this->reference_model->warna_options(),
            'selected_warna' => array()
        ));
    }

    public function simpan()
    {
        $this->db->trans_start();
        $this->master_model->insert('jenis_kain', array(
            'nama_kain' => $this->input->post('nama_kain'),
            'harga_kain' => $this->posted_harga_kain()
        ));
        $id_jenis_kain = (int) $this->db->insert_id();
        $this->reference_model->sync_jenis_kain_warna($id_jenis_kain, $this->posted_warna_ids());
        $this->db->trans_complete();

        if (!$this->db->trans_status()) {
            $this->session->set_flashdata('error', 'Jenis kain belum berhasil ditambahkan.');
            redirect('dashboard_abidkonveksi/tambah_jenis_kain');
        }

        $this->session->set_flashdata('success', 'Jenis kain sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function edit($id)
    {
        $id = (int) $id;
        $this->render_admin('jenis_kain/vedit_jenis_kain', array(
            'jenis_kain' => $this->master_model->find('jenis_kain', array('id_jenis_kain' => $id))->result(),
            'warna' => $this->reference_model->warna_options(),
            'selected_warna' => $this->reference_model->warna_ids_for_jenis_kain($id)
        ));
    }

    public function update()
    {
        $id_jenis_kain = (int) $this->input->post('id_jenis_kain');

        $this->db->trans_start();
        $this->master_model->update('jenis_kain', array('id_jenis_kain' => $id_jenis_kain), array(
            'nama_kain' => $this->input->post('nama_kain'),
            'harga_kain' => $this->posted_harga_kain()
        ));
        $this->reference_model->sync_jenis_kain_warna($id_jenis_kain, $this->posted_warna_ids());
        $this->db->trans_complete();

        if (!$this->db->trans_status()) {
            $this->session->set_flashdata('error', 'Jenis kain belum berhasil diperbarui.');
            redirect('dashboard_abidkonveksi/edit_jenis_kain/' . $id_jenis_kain);
        }

        $this->session->set_flashdata('success', 'Jenis kain sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    public function hapus($id)
    {
        $this->require_post_request();

        $this->master_model->delete('jenis_kain', array('id_jenis_kain' => (int) $id));
        $this->session->set_flashdata('success', 'Jenis kain sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_jenis_kain');
    }

    private function posted_warna_ids()
    {
        return $this->input->post('id_warna') ? $this->input->post('id_warna') : array();
    }

    private function posted_harga_kain()
    {
        $harga_kain = $this->input->post('harga_kain');

        return ($harga_kain === NULL || trim((string) $harga_kain) === '') ? 0 : $harga_kain;
    }
}
