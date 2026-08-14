<?php
class Auth_model extends CI_Model {

    /**
     * Mencari user berdasarkan username dan password untuk proses login biasa.
     */
    public function login($username, $password)
    {
        $username = trim((string) $username);

        $this->db->select('
            users.id AS id_user,
            users.username,
            users.password,
            users.email,
            users.google_id,
            users.role,
            users.nama_lengkap,
            users.alamat,
            users.no_wa
        ');
        $this->db->from('users');
        $this->db->where('users.username', $username);
        $user = $this->db->get()->row();

        if (!$user) {
            return NULL;
        }

        $stored_hash = (string) $user->password;
        $is_legacy_md5 = (bool) preg_match('/^[a-f0-9]{32}$/i', $stored_hash);
        $password_valid = $is_legacy_md5
            ? hash_equals(strtolower($stored_hash), md5($password))
            : password_verify($password, $stored_hash);

        if (!$password_valid) {
            return NULL;
        }

        // Upgrade legacy MD5 hashes transparently after a successful login.
        if ($is_legacy_md5 || password_needs_rehash($stored_hash, PASSWORD_DEFAULT)) {
            $this->db
                ->where('id', (int) $user->id_user)
                ->update('users', array('password' => password_hash($password, PASSWORD_DEFAULT)));
        }

        unset($user->password);
        return $user;
    }

    /**
     * Mencari user berdasarkan Google ID atau email saat login Google.
     */
    public function get_by_google_id_or_email($google_id, $email)
    {
        $this->db->select('
            users.id AS id_user,
            users.username,
            users.email,
            users.google_id,
            users.role,
            users.nama_lengkap,
            users.alamat,
            users.no_wa
        ');
        $this->db->from('users');
        $this->db->group_start();
        $this->db->where('users.google_id', $google_id);
        if ($email !== '') {
            $this->db->or_where('users.email', $email);
        }
        $this->db->group_end();

        return $this->db->get()->row();
    }

    /**
     * Menghubungkan akun user yang sudah ada dengan akun Google.
     */
    public function link_google_account($id_user, $google_id, $email, $name = '')
    {
        $data = array('google_id' => $google_id);

        if ($email !== '') {
            $data['email'] = $email;
        }

        if ($name !== '') {
            $data['nama_lengkap'] = $name;
        }

        $this->db->where('id', (int) $id_user);
        return $this->db->update('users', $data);
    }

    /**
     * Menyelaraskan data profil user dengan data dari Google.
     */
    public function sync_google_profile($id_user, $google_id, $email, $name)
    {
        $data = array('google_id' => $google_id);

        if ($email !== '') {
            $data['email'] = $email;
        }

        $current = $this->db
            ->select('nama_lengkap')
            ->where('id', (int) $id_user)
            ->get('users')
            ->row();

        if ($name !== '' && (!$current || trim((string) $current->nama_lengkap) === '')) {
            $data['nama_lengkap'] = $name;
        }

        $this->db->where('id', (int) $id_user);
        return $this->db->update('users', $data);
    }

    /**
     * Menyimpan akun user baru dari proses register biasa.
     */
    public function register_user($data_user)
    {
        return $this->db->insert('users', $data_user);
    }

    /**
     * Menyimpan akun user baru dari proses register Google.
     */
    public function register_google_user($data_user)
    {
        return $this->register_user($data_user);
    }

    /**
     * Memeriksa apakah username sudah digunakan.
     */
    public function check_username($username)
    {
        $this->db->where('username', trim((string) $username));
        $query = $this->db->get('users'); 
        
        return $query->num_rows();
    }

    /**
     * Memeriksa apakah email sudah digunakan.
     */
    public function check_email($email)
    {
        $this->db->where('email', trim((string) $email));
        $query = $this->db->get('users');

        return $query->num_rows();
    }
}
