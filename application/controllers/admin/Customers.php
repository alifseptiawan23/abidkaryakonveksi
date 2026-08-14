<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Customer_model', 'customer_model');
    }

    public function index()
    {
        $this->render_admin('customer/vcustomer', array(
            'customer' => $this->customer_model->all()->result()
        ));
    }

    public function tambah()
    {
        $this->render_admin('customer/vtambah_customer');
    }

    public function simpan()
    {
        $password = (string) $this->input->post('password');
        if (strlen($password) < 8) {
            $this->session->set_flashdata('error', 'Password customer minimal 8 karakter.');
            redirect('dashboard_abidkonveksi/tambah_customer');
        }

        $kode_baru = $this->customer_model->generate_code();
        $simpan = $this->customer_model->insert(array(
            'kode_customer' => $kode_baru,
            'nama_customer' => $this->input->post('nama_customer'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp'),
            'password' => $password
        ));

        $this->session->set_flashdata(
            $simpan ? 'success' : 'error',
            $simpan ? 'Customer sudah disimpan dengan kode: ' . $kode_baru : 'Data customer belum berhasil disimpan.'
        );
        redirect('dashboard_abidkonveksi/lihat_customer');
    }

    public function edit($id)
    {
        $this->render_admin('customer/veditcustomer', array(
            'customer' => $this->customer_model->find_array($id)
        ));
    }

    public function update()
    {
        $this->customer_model->update($this->input->post('id'), array(
            'nama_customer' => $this->input->post('nama_customer'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp')
        ));

        $this->session->set_flashdata('success', 'Data customer sudah diperbarui.');
        redirect('dashboard_abidkonveksi/lihat_customer');
    }

    public function hapus($id)
    {
        $this->require_post_request();

        $this->customer_model->delete($id);
        $this->session->set_flashdata('success', 'Data customer sudah dihapus.');
        redirect('dashboard_abidkonveksi/lihat_customer');
    }
}
