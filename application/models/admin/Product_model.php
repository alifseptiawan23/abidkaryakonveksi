<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
    /**
     * Mengambil semua produk lengkap dengan ringkasan relasi master data.
     */
    public function all()
    {
        $this->db->select('produk.*, produk.harga_produk AS harga');
        $this->db->select('GROUP_CONCAT(DISTINCT jenis_kain.nama_kain ORDER BY jenis_kain.nama_kain SEPARATOR ", ") AS jenis_kain', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT media_cetak.nama_media_cetak ORDER BY media_cetak.nama_media_cetak SEPARATOR ", ") AS media_cetak', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT varian_baju.nama_varian ORDER BY varian_baju.nama_varian SEPARATOR ", ") AS varian_baju', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT kombinasi_warna.nama_kombinasi_warna ORDER BY kombinasi_warna.nama_kombinasi_warna SEPARATOR ", ") AS kombinasi_warna', FALSE);
        $this->db->from('produk');
        $this->db->join('produk_jenis_kain', 'produk_jenis_kain.id_produk = produk.id_produk', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = produk_jenis_kain.id_jenis_kain', 'left');
        $this->db->join('produk_media_cetak', 'produk_media_cetak.id_produk = produk.id_produk', 'left');
        $this->db->join('media_cetak', 'media_cetak.id_media_cetak = produk_media_cetak.id_media_cetak', 'left');
        $this->db->join('produk_varian_baju', 'produk_varian_baju.id_produk = produk.id_produk', 'left');
        $this->db->join('varian_baju', 'varian_baju.id_varian = produk_varian_baju.id_varian', 'left');
        $this->db->join('produk_kombinasi_warna', 'produk_kombinasi_warna.id_produk = produk.id_produk', 'left');
        $this->db->join('kombinasi_warna', 'kombinasi_warna.id_kombinasi_warna = produk_kombinasi_warna.id_kombinasi_warna', 'left');
        $this->db->group_by('produk.id_produk');
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get();
    }

    /**
     * Mengambil daftar produk untuk katalog atau pilihan order.
     */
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

    /**
     * Mengambil satu produk berdasarkan ID produk.
     */
    public function find($id_produk)
    {
        return $this->db
            ->select('produk.*, produk.harga_produk AS harga')
            ->where('id_produk', (int) $id_produk)
            ->get('produk')
            ->row();
    }

    /**
     * Membuat kode produk baru secara berurutan.
     */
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

    /**
     * Menyimpan data produk baru tanpa relasi.
     */
    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    /**
     * Menyimpan produk baru beserta seluruh relasi master datanya.
     */
    public function insert_with_relations($data, $relations)
    {
        $this->db->trans_start();
        $this->db->insert('produk', $data);
        $id_produk = (int) $this->db->insert_id();
        $this->sync_relations($id_produk, $relations);
        $this->db->trans_complete();

        return $this->db->trans_status() ? $id_produk : FALSE;
    }

    /**
     * Memperbarui data utama produk berdasarkan ID.
     */
    public function update($id_produk, $data)
    {
        return $this->db->where('id_produk', (int) $id_produk)->update('produk', $data);
    }

    /**
     * Memperbarui produk beserta relasi master datanya dalam transaksi.
     */
    public function update_with_relations($id_produk, $data, $relations)
    {
        $this->db->trans_start();
        $this->update($id_produk, $data);
        $this->sync_relations($id_produk, $relations);
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    /**
     * Menghapus produk berdasarkan ID produk.
     */
    public function delete($id_produk)
    {
        return $this->db->where('id_produk', (int) $id_produk)->delete('produk');
    }

    /**
     * Mengambil pilihan master data untuk form tambah/edit produk.
     */
    public function reference_options()
    {
        return array(
            'jenis_kain' => $this->db->order_by('nama_kain', 'ASC')->get('jenis_kain')->result(),
            'media_cetak' => $this->db->order_by('nama_media_cetak', 'ASC')->get('media_cetak')->result(),
            'varian_baju' => $this->db->order_by('nama_varian', 'ASC')->get('varian_baju')->result(),
            'kombinasi_warna' => $this->db->order_by('nama_kombinasi_warna', 'ASC')->get('kombinasi_warna')->result()
        );
    }

    /**
     * Mengambil daftar ID relasi yang sudah terhubung ke produk.
     */
    public function relation_ids($id_produk)
    {
        return array(
            'jenis_kain' => $this->pluck_relation_ids('produk_jenis_kain', 'id_jenis_kain', $id_produk),
            'media_cetak' => $this->pluck_relation_ids('produk_media_cetak', 'id_media_cetak', $id_produk),
            'varian_baju' => $this->pluck_relation_ids('produk_varian_baju', 'id_varian', $id_produk),
            'kombinasi_warna' => $this->pluck_relation_ids('produk_kombinasi_warna', 'id_kombinasi_warna', $id_produk)
        );
    }

    /**
     * Menyinkronkan semua jenis relasi produk dengan input terbaru.
     */
    private function sync_relations($id_produk, $relations)
    {
        $map = array(
            'jenis_kain' => array('table' => 'produk_jenis_kain', 'column' => 'id_jenis_kain'),
            'media_cetak' => array('table' => 'produk_media_cetak', 'column' => 'id_media_cetak'),
            'varian_baju' => array('table' => 'produk_varian_baju', 'column' => 'id_varian'),
            'kombinasi_warna' => array('table' => 'produk_kombinasi_warna', 'column' => 'id_kombinasi_warna')
        );

        foreach ($map as $key => $config) {
            $ids = isset($relations[$key]) && is_array($relations[$key]) ? $relations[$key] : array();
            $this->sync_relation($id_produk, $config, $ids);
        }
    }

    /**
     * Menyinkronkan satu tabel relasi produk dengan daftar ID bersih.
     */
    private function sync_relation($id_produk, $config, $ids)
    {
        $clean_ids = array();

        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0 && !in_array($id, $clean_ids, TRUE)) {
                $clean_ids[] = $id;
            }
        }

        $this->db->where('id_produk', (int) $id_produk)->delete($config['table']);

        foreach ($clean_ids as $id) {
            $this->db->insert($config['table'], array(
                'id_produk' => (int) $id_produk,
                $config['column'] => $id
            ));
        }
    }

    /**
     * Mengambil daftar ID relasi dari tabel penghubung produk.
     */
    private function pluck_relation_ids($table, $column, $id_produk)
    {
        $ids = array();

        $rows = $this->db
            ->select($column)
            ->where('id_produk', (int) $id_produk)
            ->get($table)
            ->result();

        foreach ($rows as $row) {
            $ids[] = (int) $row->$column;
        }

        return $ids;
    }
}
