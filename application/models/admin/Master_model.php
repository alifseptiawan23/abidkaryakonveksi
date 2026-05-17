<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model
{
    public function find($table, $where)
    {
        return $this->db->get_where($table, $where);
    }

    public function insert($table, $data)
    {
        return $this->db->insert($table, $data);
    }

    public function update($table, $where, $data)
    {
        return $this->db->where($where)->update($table, $data);
    }

    public function delete($table, $where)
    {
        return $this->db->where($where)->delete($table);
    }
}
