<?php
class Auth_model extends CI_Model {

    // LOGIN
    public function login($username, $password)
    {
        return $this->db->get_where('users', [
            'username' => $username,
            'password' => md5($password)
        ])->row();
    }

    // REGISTER USER + AUTO CUSTOMER
    public function register_user($data_customer, $data_user)
    {
        // insert ke customer dulu
        $this->db->insert('customer', $data_customer);
        $id_customer = $this->db->insert_id();

        // insert ke users (role user saja)
        $data_user['id_customer'] = $id_customer;

        return $this->db->insert('users', $data_user);
    }

    public function check_username($username)
    {
        // Sesuaikan 'users' dengan nama tabel user di database Anda (misal: 'user' atau 'tb_user')
        $this->db->where('username', $username);
        $query = $this->db->get('users'); 
        
        return $query->num_rows(); // Akan mereturn angka 1 jika ada, 0 jika belum ada
    }
}