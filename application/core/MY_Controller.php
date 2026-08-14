<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    /**
     * Menyiapkan controller dasar untuk controller turunan.
     */
    public function __construct()
    {
        parent::__construct();
    }
}

class MY_Admin_Controller extends MY_Controller
{
    protected $minimum_order_qty = 12;
    protected $maximum_order_qty = 1000;
    protected $size_fields = array('s', 'm', 'l', 'xl', '2xl', '3xl', '4xl', '5xl');

    /**
     * Menyiapkan controller admin dan memastikan hanya admin yang bisa mengakses.
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');

        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth?redirect=' . rawurlencode(uri_string()));
        }
    }

    /**
     * Memuat layout admin lengkap beserta view konten modul.
     */
    protected function render_admin($view, $data = array())
    {
        $this->load->view('admin/template/head');
        $this->load->view('admin/template/navbar');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/' . $view, $data);
        $this->load->view('admin/template/footer');
    }

    /**
     * Mengambil input ukuran dari form admin dan menormalisasi nilainya.
     */
    protected function get_size_inputs()
    {
        $size_inputs = array();

        foreach ($this->size_fields as $field) {
            $size_inputs[$field] = max(0, (int) $this->input->post('size_' . $field));
        }

        return $size_inputs;
    }

    /**
     * Menghitung total jumlah pesanan dari semua input ukuran.
     */
    protected function calculate_total_qty($size_inputs)
    {
        return array_sum($size_inputs);
    }

    /** Destructive admin actions must never be triggered by a GET request. */
    protected function require_post_request()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Method tidak diizinkan.', 405);
        }
    }

}
