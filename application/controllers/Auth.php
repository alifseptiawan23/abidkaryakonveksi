<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('konveksi_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    // =========================
    // LOGIN PAGE
    // =========================
    public function index()
    {
        $data['redirect_to'] = $this->sanitize_redirect($this->input->get('redirect', TRUE));
        $this->load->view('vlogin', $data);
    }

    public function login_action()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $redirect_to = $this->sanitize_redirect($this->input->post('redirect_to', TRUE));

        $user = $this->Auth_model->login($username, $password);

        if ($user) {
            $session = [
                'id' => $user->id,
                'username' => $user->username,
                'id_customer' => isset($user->id_customer) ? $user->id_customer : NULL,
                'role' => $user->role,
                'logged_in' => true
            ];

            $this->session->set_userdata($session);

            if ($user->role == 'admin') {
                redirect('dashboard_abidkonveksi/index');
            } else {
                redirect($redirect_to ? $redirect_to : 'user/dashboard');
            }

        } else {
            $this->session->set_flashdata('error', 'Login gagal! Username atau Password salah.');
            if ($redirect_to) {
                redirect('auth?redirect=' . rawurlencode($redirect_to));
            }
            redirect('auth');
        }
    }

    // =========================
    // REGISTER PAGE
    // =========================
    public function register()
    {
        $data['redirect_to'] = $this->sanitize_redirect($this->input->get('redirect', TRUE));
        $this->load->view('vregister', $data);
    }

    public function register_action()
    {
        $username = $this->input->post('username');

        // 1. CEK DUPLIKAT USERNAME
        // Memanggil fungsi check_username dari model
        $cek_duplikat = $this->Auth_model->check_username($username);

        if ($cek_duplikat > 0) {
            // Jika username sudah ada (> 0), set flashdata error dan kembalikan ke form
            $this->session->set_flashdata('error', 'Username sudah terdaftar, silakan gunakan username lain!');
            redirect('auth/register');
        }

        // 2. JIKA TIDAK DUPLIKAT, LANJUTKAN PROSES REGISTER
        // data customer
        $kode_baru = $this->konveksi_model->generate_kode_customer();

        $data_customer = [
            'kode_customer' => $kode_baru,
            'nama_customer' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp')
        ];

        // data user
        $data_user = [
            'username' => $username,
            'password' => md5($this->input->post('password')),
            'role' => 'user'
        ];

        $this->Auth_model->register_user($data_customer, $data_user);

        // Arahkan ke halaman login (auth)
        $this->session->set_flashdata('success', 'Register berhasil, silakan login!');
        $redirect_to = $this->sanitize_redirect($this->input->post('redirect_to', TRUE));
        if ($redirect_to) {
            redirect('auth?redirect=' . rawurlencode($redirect_to));
        }
        redirect('auth');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('customer');
    }

    private function sanitize_redirect($redirect)
    {
        $redirect = trim((string) $redirect);

        if ($redirect === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $redirect)) {
            return '';
        }

        return ltrim($redirect, '/');
    }
}
