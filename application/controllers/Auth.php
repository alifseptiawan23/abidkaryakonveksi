<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('Konveksi_model');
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
        $username = trim((string) $this->input->post('username'));
        $password = (string) $this->input->post('password');
        $redirect_to = $this->sanitize_redirect($this->input->post('redirect_to', TRUE));

        $user = $this->Auth_model->login($username, $password);

        if ($user) {
            $this->set_login_session($user, $redirect_to);

        } else {
            $this->session->set_flashdata('error', 'Login gagal! Username atau Password salah.');
            $this->redirect_to_auth($redirect_to);
        }
    }

    public function google()
    {
        $redirect_to = $this->sanitize_redirect($this->input->get('redirect', TRUE));
        $client = $this->build_google_client();
        $state = bin2hex(random_bytes(32));

        $this->session->set_userdata('google_oauth_state', $state);
        $this->session->set_userdata('google_redirect_to', $redirect_to);

        $client->setState($state);
        redirect($client->createAuthUrl());
    }

    public function google_callback()
    {
        $state = (string) $this->input->get('state', TRUE);
        $saved_state = (string) $this->session->userdata('google_oauth_state');
        $redirect_to = $this->sanitize_redirect($this->session->userdata('google_redirect_to'));

        $this->session->unset_userdata(array('google_oauth_state', 'google_redirect_to'));

        if ($state === '' || $saved_state === '' || $state !== $saved_state) {
            $this->session->set_flashdata('error', 'Login Google tidak valid. Silakan coba lagi.');
            $this->redirect_to_auth($redirect_to);
        }

        $code = (string) $this->input->get('code', TRUE);

        if ($code === '') {
            $this->session->set_flashdata('error', 'Login Google dibatalkan atau gagal.');
            $this->redirect_to_auth($redirect_to);
        }

        $client = $this->build_google_client();
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            $this->session->set_flashdata('error', 'Login Google gagal: ' . $token['error']);
            $this->redirect_to_auth($redirect_to);
        }

        $client->setAccessToken($token);
        $oauth = new \Google\Service\Oauth2($client);
        $profile = $oauth->userinfo->get();

        $google_id = (string) $profile->getId();
        $email = strtolower(trim((string) $profile->getEmail()));
        $name = trim((string) $profile->getName());

        if ($google_id === '' || $email === '') {
            $this->session->set_flashdata('error', 'Akun Google tidak mengirim data email yang dibutuhkan.');
            $this->redirect_to_auth($redirect_to);
        }

        $user = $this->Auth_model->get_by_google_id_or_email($google_id, $email);

        if ($user) {
            $this->Auth_model->sync_google_profile($user->id_user, $google_id, $email, $name);
            $user = $this->Auth_model->get_by_google_id_or_email($google_id, $email);

            $this->set_login_session($user, $redirect_to);
        }

        $username = $this->make_unique_username($email);

        $data_user = array(
            'username' => $username,
            'password' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
            'email' => $email,
            'google_id' => $google_id,
            'role' => 'user',
            'nama_lengkap' => $name !== '' ? $name : $username,
            'alamat' => '',
            'no_wa' => NULL
        );

        if (!$this->Auth_model->register_google_user($data_user)) {
            $this->session->set_flashdata('error', 'Login Google gagal membuat akun baru.');
            $this->redirect_to_auth($redirect_to);
        }

        $user = $this->Auth_model->get_by_google_id_or_email($google_id, $email);
        $this->set_login_session($user, $redirect_to);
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
        $nama_lengkap = trim((string) $this->input->post('nama', TRUE));
        $email = strtolower(trim((string) $this->input->post('email', TRUE)));
        $alamat = trim((string) $this->input->post('alamat', TRUE));
        $no_wa = trim((string) $this->input->post('no_hp', TRUE));
        $username = trim((string) $this->input->post('username'));
        $password = (string) $this->input->post('password');
        $redirect_to = $this->sanitize_redirect($this->input->post('redirect_to', TRUE));

        if ($nama_lengkap === '' || $email === '' || $alamat === '' || $no_wa === '' || $username === '' || $password === '') {
            $this->session->set_flashdata('error', 'Semua field wajib diisi.');
            redirect('auth/register' . ($redirect_to ? '?redirect=' . rawurlencode($redirect_to) : ''));
        }

        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
            $this->session->set_flashdata('error', 'Username harus 3-50 karakter dan hanya boleh berisi huruf, angka, atau underscore.');
            redirect('auth/register' . ($redirect_to ? '?redirect=' . rawurlencode($redirect_to) : ''));
        }

        if (strlen($password) < 8) {
            $this->session->set_flashdata('error', 'Password minimal 8 karakter.');
            redirect('auth/register' . ($redirect_to ? '?redirect=' . rawurlencode($redirect_to) : ''));
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email tidak valid.');
            redirect('auth/register' . ($redirect_to ? '?redirect=' . rawurlencode($redirect_to) : ''));
        }

        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $no_wa)) {
            $this->session->set_flashdata('error', 'No HP / WhatsApp tidak valid.');
            redirect('auth/register' . ($redirect_to ? '?redirect=' . rawurlencode($redirect_to) : ''));
        }

        $cek_duplikat = $this->Auth_model->check_username($username);

        if ($cek_duplikat > 0) {
            $this->session->set_flashdata('error', 'Username sudah terdaftar, silakan gunakan username lain!');
            if ($redirect_to) {
                redirect('auth/register?redirect=' . rawurlencode($redirect_to));
            }
            redirect('auth/register');
        }

        if ($this->Auth_model->check_email($email) > 0) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar, silakan gunakan email lain!');
            if ($redirect_to) {
                redirect('auth/register?redirect=' . rawurlencode($redirect_to));
            }
            redirect('auth/register');
        }

        $data_user = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user',
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'alamat' => $alamat,
            'no_wa' => $no_wa
        ];

        if (!$this->Auth_model->register_user($data_user)) {
            $this->session->set_flashdata('error', 'Register gagal, silakan coba lagi.');
            if ($redirect_to) {
                redirect('auth/register?redirect=' . rawurlencode($redirect_to));
            }
            redirect('auth/register');
        }

        // Arahkan ke halaman login (auth)
        $this->session->set_flashdata('success', 'Register berhasil, silakan login!');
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

    private function build_google_client()
    {
        $this->config->load('google');

        $client_id = (string) $this->config->item('google_client_id');
        $client_secret = (string) $this->config->item('google_client_secret');
        $redirect_uri = (string) $this->config->item('google_redirect_uri');

        if ($redirect_uri === '') {
            $redirect_uri = site_url('auth/google_callback');
        }

        if ($client_id === '' || $client_secret === '' || strpos($client_id, 'ISI_') === 0 || strpos($client_secret, 'ISI_') === 0) {
            show_error('Konfigurasi Google Login belum diisi di application/config/google.php.', 500);
        }

        $client = new \Google\Client();
        $client->setClientId($client_id);
        $client->setClientSecret($client_secret);
        $client->setRedirectUri($redirect_uri);
        $client->addScope('email');
        $client->addScope('profile');

        return $client;
    }

    private function set_login_session($user, $redirect_to = '')
    {
        // Prevent session fixation by invalidating the pre-login session ID.
        $this->session->sess_regenerate(TRUE);

        $display_name = $user->username;
        if (!empty($user->nama_lengkap)) {
            $display_name = $user->nama_lengkap;
        }

        $session = array(
            'id' => $user->id_user,
            'id_user' => $user->id_user,
            'username' => $user->username,
            'nama' => $display_name,
            'id_customer' => $user->role === 'user' ? $user->id_user : NULL,
            'id_admin' => $user->role === 'admin' ? $user->id_user : NULL,
            'role' => $user->role,
            'logged_in' => true
        );

        $this->session->set_userdata($session);

        if ($user->role == 'admin') {
            redirect('dashboard_abidkonveksi/index');
        }

        redirect($redirect_to ? $redirect_to : 'user/dashboard');
    }

    private function make_unique_username($email)
    {
        $base = preg_replace('/[^a-z0-9_]/i', '', strstr($email, '@', TRUE));

        if ($base === '') {
            $base = 'googleuser';
        }

        $username = $base;
        $counter = 1;

        while ($this->Auth_model->check_username($username) > 0) {
            $username = $base . $counter;
            $counter++;
        }

        return $username;
    }

    private function redirect_to_auth($redirect_to = '')
    {
        if ($redirect_to) {
            redirect('auth?redirect=' . rawurlencode($redirect_to));
        }

        redirect('auth');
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
