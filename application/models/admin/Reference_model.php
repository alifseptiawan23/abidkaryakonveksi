<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reference_model extends CI_Model
{
    /**
     * Mengambil daftar jenis kain beserta produk dan warna yang terhubung.
     */
    public function jenis_kain()
    {
        $this->db->select('jenis_kain.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_jenis_kain.id_produk ORDER BY produk_jenis_kain.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT warna.id_warna ORDER BY warna.nama_warna SEPARATOR ",") AS warna_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT warna.nama_warna ORDER BY warna.nama_warna SEPARATOR ", ") AS nama_warna', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT CONCAT(warna.nama_warna, "::", COALESCE(NULLIF(warna.hex_color, ""), "#D1D5DB")) ORDER BY warna.nama_warna SEPARATOR "||") AS warna_data', FALSE);
        $this->db->from('jenis_kain');
        $this->db->join('produk_jenis_kain', 'produk_jenis_kain.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_jenis_kain.id_produk', 'left');
        $this->db->join('jenis_kain_warna', 'jenis_kain_warna.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('warna', 'warna.id_warna = jenis_kain_warna.id_warna', 'left');
        $this->db->group_by('jenis_kain.id_jenis_kain');
        $this->db->order_by('jenis_kain.nama_kain', 'ASC');
        return $this->db->get();
    }

    /**
     * Mengambil daftar warna beserta jenis kain dan produk yang terhubung.
     */
    public function warna()
    {
        $this->db->select('warna.*');
        $this->db->select('GROUP_CONCAT(DISTINCT jenis_kain.id_jenis_kain ORDER BY jenis_kain.nama_kain SEPARATOR ",") AS kain_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT jenis_kain.nama_kain ORDER BY jenis_kain.nama_kain SEPARATOR ", ") AS nama_kain', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk_jenis_kain.id_produk ORDER BY produk_jenis_kain.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('warna');
        $this->db->join('jenis_kain_warna', 'jenis_kain_warna.id_warna = warna.id_warna', 'left');
        $this->db->join('jenis_kain', 'jenis_kain.id_jenis_kain = jenis_kain_warna.id_jenis_kain', 'left');
        $this->db->join('produk_jenis_kain', 'produk_jenis_kain.id_jenis_kain = jenis_kain.id_jenis_kain', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_jenis_kain.id_produk', 'left');
        $this->db->group_by('warna.id_warna');
        $this->db->order_by('warna.nama_warna', 'ASC');
        return $this->db->get();
    }

    /**
     * Mengambil daftar varian baju beserta relasi produk.
     */
    public function varian_baju()
    {
        $this->db->select('varian_baju.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_varian_baju.id_produk ORDER BY produk_varian_baju.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('varian_baju');
        $this->db->join('produk_varian_baju', 'produk_varian_baju.id_varian = varian_baju.id_varian', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_varian_baju.id_produk', 'left');
        $this->db->group_by('varian_baju.id_varian');
        $this->db->order_by('varian_baju.nama_varian', 'ASC');
        return $this->db->get();
    }

    /**
     * Mengambil daftar kombinasi warna beserta relasi produk.
     */
    public function kombinasi_warna()
    {
        $this->db->select('kombinasi_warna.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_kombinasi_warna.id_produk ORDER BY produk_kombinasi_warna.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('kombinasi_warna');
        $this->db->join('produk_kombinasi_warna', 'produk_kombinasi_warna.id_kombinasi_warna = kombinasi_warna.id_kombinasi_warna', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_kombinasi_warna.id_produk', 'left');
        $this->db->group_by('kombinasi_warna.id_kombinasi_warna');
        $this->db->order_by('kombinasi_warna.nama_kombinasi_warna', 'ASC');
        return $this->db->get();
    }

    /**
     * Mengambil daftar media cetak beserta relasi produk.
     */
    public function media_cetak()
    {
        $this->db->select('media_cetak.*');
        $this->db->select('GROUP_CONCAT(DISTINCT produk_media_cetak.id_produk ORDER BY produk_media_cetak.id_produk SEPARATOR ",") AS product_ids', FALSE);
        $this->db->select('GROUP_CONCAT(DISTINCT produk.nama_produk ORDER BY produk.nama_produk SEPARATOR ", ") AS nama_produk', FALSE);
        $this->db->from('media_cetak');
        $this->db->join('produk_media_cetak', 'produk_media_cetak.id_media_cetak = media_cetak.id_media_cetak', 'left');
        $this->db->join('produk', 'produk.id_produk = produk_media_cetak.id_produk', 'left');
        $this->db->group_by('media_cetak.id_media_cetak');
        $this->db->order_by('media_cetak.nama_media_cetak', 'ASC');
        return $this->db->get();
    }

    /**
     * Memeriksa apakah record master data tersedia berdasarkan primary key.
     */
    public function record_exists($table, $primary_key, $id)
    {
        if ($id === NULL || $id === '') {
            return FALSE;
        }

        return $this->db
            ->where($primary_key, (int) $id)
            ->count_all_results($table) > 0;
    }

    /**
     * Memastikan pilihan master data memang terhubung dengan produk tertentu.
     */
    public function is_related_to_product($relation_table, $relation_column, $relation_id, $id_produk)
    {
        if ($relation_id === NULL || $relation_id === '') {
            return TRUE;
        }

        return $this->db
            ->where('id_produk', (int) $id_produk)
            ->where($relation_column, (int) $relation_id)
            ->count_all_results($relation_table) > 0;
    }

    /**
     * Memastikan warna yang dipilih tersedia untuk jenis kain tertentu.
     */
    public function is_warna_related_to_jenis_kain($id_warna, $id_jenis_kain)
    {
        return $this->db
            ->where('id_warna', (int) $id_warna)
            ->where('id_jenis_kain', (int) $id_jenis_kain)
            ->count_all_results('jenis_kain_warna') > 0;
    }

    /**
     * Mengambil daftar warna untuk pilihan form jenis kain.
     */
    public function warna_options()
    {
        return $this->db->order_by('nama_warna', 'ASC')->get('warna')->result();
    }

    /**
     * Mengambil daftar ID warna yang sudah terhubung ke satu jenis kain.
     */
    public function warna_ids_for_jenis_kain($id_jenis_kain)
    {
        $ids = array();
        $rows = $this->db
            ->select('id_warna')
            ->where('id_jenis_kain', (int) $id_jenis_kain)
            ->get('jenis_kain_warna')
            ->result();

        foreach ($rows as $row) {
            $ids[] = (int) $row->id_warna;
        }

        return $ids;
    }

    /**
     * Menyinkronkan relasi jenis kain dengan warna berdasarkan input terbaru.
     */
    public function sync_jenis_kain_warna($id_jenis_kain, $warna_ids)
    {
        $clean_ids = array();

        foreach ((array) $warna_ids as $id_warna) {
            $id_warna = (int) $id_warna;
            if ($id_warna > 0 && !in_array($id_warna, $clean_ids, TRUE)) {
                $clean_ids[] = $id_warna;
            }
        }

        $this->db->where('id_jenis_kain', (int) $id_jenis_kain)->delete('jenis_kain_warna');

        foreach ($clean_ids as $id_warna) {
            $this->db->insert('jenis_kain_warna', array(
                'id_jenis_kain' => (int) $id_jenis_kain,
                'id_warna' => $id_warna
            ));
        }
    }
}
