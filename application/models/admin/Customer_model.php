<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model
{
    public function all()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('customer');
    }

    public function find_array($id)
    {
        return $this->db->get_where('customer', array('id' => (int) $id))->row_array();
    }

    public function count_all()
    {
        return (int) $this->db->count_all('customer');
    }

    public function generate_code()
    {
        $this->db->select_max('kode_customer');
        $this->db->like('kode_customer', 'CUST-');
        $hasil = $this->db->get('customer')->row();

        $angka_baru = 1;
        if (!empty($hasil->kode_customer)) {
            $angka_baru = ((int) substr($hasil->kode_customer, 5)) + 1;
        }

        return 'CUST-' . str_pad($angka_baru, 3, '0', STR_PAD_LEFT);
    }

    public function insert($data)
    {
        return $this->db->insert('customer', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('customer', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete('customer');
    }
}
