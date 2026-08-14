<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model
{
    public function all()
    {
        $this->db->select("
            id,
            username,
            email,
            google_id,
            CONCAT('USR-', LPAD(id, 3, '0')) AS kode_customer,
            COALESCE(NULLIF(nama_lengkap, ''), username) AS nama_customer,
            alamat,
            no_wa AS no_hp
        ", FALSE);
        $this->db->where('role', 'user');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('users');
    }

    public function find_array($id)
    {
        $this->db->select("
            id,
            username,
            email,
            google_id,
            CONCAT('USR-', LPAD(id, 3, '0')) AS kode_customer,
            COALESCE(NULLIF(nama_lengkap, ''), username) AS nama_customer,
            alamat,
            no_wa AS no_hp
        ", FALSE);
        return $this->db->get_where('users', array('id' => (int) $id, 'role' => 'user'))->row_array();
    }

    public function count_all()
    {
        return (int) $this->db->where('role', 'user')->count_all_results('users');
    }

    public function generate_code()
    {
        $next_id = ((int) $this->db->select_max('id')->get('users')->row()->id) + 1;
        return 'USR-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
    }

    public function insert($data)
    {
        $username = strtolower(preg_replace('/[^a-z0-9_]/i', '', isset($data['nama_customer']) ? $data['nama_customer'] : 'user'));
        if ($username === '') {
            $username = 'user';
        }

        $base_username = $username;
        $counter = 1;
        while ($this->db->where('username', $username)->count_all_results('users') > 0) {
            $username = $base_username . $counter;
            $counter++;
        }

        return $this->db->insert('users', array(
            'username' => $username,
            'password' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            'role' => 'user',
            'nama_lengkap' => isset($data['nama_customer']) ? $data['nama_customer'] : '',
            'alamat' => isset($data['alamat']) ? $data['alamat'] : '',
            'no_wa' => isset($data['no_hp']) ? $data['no_hp'] : NULL
        ));
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('users', array(
            'nama_lengkap' => isset($data['nama_customer']) ? $data['nama_customer'] : '',
            'alamat' => isset($data['alamat']) ? $data['alamat'] : '',
            'no_wa' => isset($data['no_hp']) ? $data['no_hp'] : NULL
        ));
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->where('role', 'user')->delete('users');
    }
}
