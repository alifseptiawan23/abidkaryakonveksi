<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reference_model extends CI_Model
{
    public function jenis_kain()
    {
        $this->db->select('jenis_kain.*, produk.nama_produk');
        $this->db->from('jenis_kain');
        $this->db->join('produk', 'produk.id_produk = jenis_kain.id_produk', 'left');
        $this->db->order_by('jenis_kain.nama_kain', 'ASC');
        return $this->db->get();
    }

    public function warna()
    {
        $this->db->select('warna.*, jenis_kain.nama_kain, jenis_kain.id_produk, produk.nama_produk');
        $this->db->from('warna');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = warna.id_jenis_kain', 'left');
        $this->db->join('produk', 'produk.id_produk = jenis_kain.id_produk', 'left');
        $this->db->order_by('warna.nama_warna', 'ASC');
        return $this->db->get();
    }

    public function varian_baju()
    {
        $this->db->select('varian_baju.*, produk.nama_produk');
        $this->db->from('varian_baju');
        $this->db->join('produk', 'produk.id_produk = varian_baju.id_produk', 'left');
        $this->db->order_by('varian_baju.nama_varian', 'ASC');
        return $this->db->get();
    }

    public function media_cetak()
    {
        $this->db->select('media_cetak.*, produk.nama_produk');
        $this->db->from('media_cetak');
        $this->db->join('produk', 'produk.id_produk = media_cetak.id_produk', 'left');
        $this->db->order_by('media_cetak.nama_media_cetak', 'ASC');
        return $this->db->get();
    }

    public function record_exists($table, $primary_key, $id)
    {
        if ($id === NULL || $id === '') {
            return FALSE;
        }

        return $this->db
            ->where($primary_key, (int) $id)
            ->count_all_results($table) > 0;
    }

    public function parent_id($table, $primary_key, $id, $parent_column)
    {
        if ($id === NULL || $id === '') {
            return NULL;
        }

        $row = $this->db
            ->select($parent_column)
            ->where($primary_key, (int) $id)
            ->get($table)
            ->row();

        if (!$row || !isset($row->$parent_column)) {
            return NULL;
        }

        return $row->$parent_column !== NULL ? (int) $row->$parent_column : NULL;
    }
}
