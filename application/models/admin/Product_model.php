<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
    public function all()
    {
        $this->db->select('produk.*, produk.harga_produk AS harga');
        $this->db->from('produk');
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get();
    }

    public function catalog($limit = NULL)
    {
        $this->db->select('
            produk.id_produk,
            produk.kode_produk,
            produk.nama_produk,
            produk.deskripsi,
            produk.harga_produk AS harga,
            produk.gambar
        ');
        $this->db->from('produk');
        $this->db->order_by('produk.created_at', 'DESC');
        $this->db->order_by('produk.id_produk', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get();
    }

    public function find($id_produk)
    {
        return $this->db
            ->select('produk.*, produk.harga_produk AS harga')
            ->where('id_produk', (int) $id_produk)
            ->get('produk')
            ->row();
    }

    public function generate_code()
    {
        $this->db->select_max('kode_produk');
        $this->db->like('kode_produk', 'PR');
        $hasil = $this->db->get('produk')->row();

        $angka_baru = 1;
        if (!empty($hasil->kode_produk)) {
            $angka_baru = ((int) preg_replace('/[^0-9]/', '', $hasil->kode_produk)) + 1;
        }

        return 'PR' . str_pad($angka_baru, 3, '0', STR_PAD_LEFT);
    }

    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id_produk, $data)
    {
        return $this->db->where('id_produk', (int) $id_produk)->update('produk', $data);
    }

    public function delete($id_produk)
    {
        return $this->db->where('id_produk', (int) $id_produk)->delete('produk');
    }
}
