<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warna extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Reference_model', 'reference_model');
        $this->load->model('admin/Master_model', 'master_model');
    }

    public function index()
    {
        $this->render_admin('warna/vwarna', array('warna' => $this->reference_model->warna()->result()));
    }

    public function tambah()
    {
        $this->render_admin('warna/vtambah_warna', array('jenis_kain' => $this->reference_model->jenis_kain()->result()));
    }

    public function simpan()
    {
        $hex_color = $this->validated_hex('dashboard_abidkonveksi/tambah_warna');
        $this->master_model->insert('warna', array(
            'nama_warna' => $this->input->post('nama_warna'),
            'hex_color' => $hex_color,
            'id_jenis_kain' => $this->input->post('id_jenis_kain') !== '' ? $this->input->post('id_jenis_kain') : NULL
        ));
        $this->session->set_flashdata('success', 'Warna sudah ditambahkan.');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    public function edit($id)
    {
        $this->render_admin('warna/vedit_warna', array(
            'warna' => $this->master_model->find('warna', array('id_warna' => (int) $id))->result(),
            'jenis_kain' => $this->reference_model->jenis_kain()->result()
        ));
    }

    public function update()
    {
        $id = $this->input->post('id_warna');
        $hex_color = $this->validated_hex('dashboard_abidkonveksi/edit_warna/' . $id);
        $this->master_model->update('warna', array('id_warna' => $id), array(
            'nama_warna' => $this->input->post('nama_warna'),
            'hex_color' => $hex_color,
            'id_jenis_kain' => $this->input->post('id_jenis_kain') !== '' ? $this->input->post('id_jenis_kain') : NULL
        ));
        $this->session->set_flashdata('success', 'Warna sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    public function hapus($id)
    {
        $this->master_model->delete('warna', array('id_warna' => (int) $id));
        $this->session->set_flashdata('success', 'Warna sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_warna');
    }

    private function validated_hex($redirect_url)
    {
        $hex_color = strtoupper(trim((string) $this->input->post('hex_color')));
        if (!preg_match('/^#([A-F0-9]{6})$/', $hex_color)) {
            $this->session->set_flashdata('error', 'Kode warna harus berupa hex seperti #FF5733.');
            redirect($redirect_url);
        }
        return $hex_color;
    }
}
