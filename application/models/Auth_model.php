<?php
class Auth_model extends CI_Model {

    // LOGIN
    public function login($username, $password)
    {
        $this->db->select('users.*, customer.id AS id_customer, admin.id_admin');
        $this->db->from('users');
        $this->db->join('customer', '(customer.id_user = users.id OR (customer.id_user IS NULL AND customer.nama_customer = users.username))', 'left', FALSE);
        $this->db->join('admin', 'admin.id_user = users.id', 'left');
        $this->db->where('users.username', $username);
        $this->db->where('users.password', md5($password));

        return $this->db->get()->row();
    }

    // REGISTER USER + AUTO CUSTOMER
    public function register_user($data_customer, $data_user)
    {
        $this->db->trans_start();

        $this->db->insert('users', $data_user);
        $id_user = $this->db->insert_id();

        $data_customer['id_user'] = $id_user;
        $this->db->insert('customer', $data_customer);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function check_username($username)
    {
        // Sesuaikan 'users' dengan nama tabel user di database Anda (misal: 'user' atau 'tb_user')
        $this->db->where('username', $username);
        $query = $this->db->get('users'); 
        
        return $query->num_rows(); // Akan mereturn angka 1 jika ada, 0 jika belum ada
    }
}
