<?php

namespace app\models;

require_once __DIR__ . '/BaseModel.php';

/**
 * User Model
 * Mengelola data user (anggota perpustakaan)
 */
class User extends BaseModel implements IAuthenticatable {
    protected $table = 'user';

    /**
     * Authenticate user berdasarkan email dan password
     */
    public function authenticate($email, $password) {
        $user = $this->getByEmail($email);
        if (!$user) {
            return false;
        }

        $storedPassword = (string) ($user['pass'] ?? '');
        $plainInput = trim((string) $password);

        if ($storedPassword !== '' && hash_equals($storedPassword, $plainInput)) {
            return $user;
        }

        return false;
    }

    /**
     * Ambil user berdasarkan email
     */
    public function getByEmail($email) {
        $email = $this->escape($email);
        $query = "SELECT * FROM " . $this->table . " WHERE email = '" . $email . "'";
        $result = $this->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_assoc();
    }

    /**
     * Register user baru
     */
    public function register($data) {
        // Check if email already exists
        $email = $this->getByEmail($data['email']);
        if ($email) {
            return false; // Email already exists
        }

        // Simpan password apa adanya (tanpa hash)
        $data['pass'] = trim((string) $data['pass']);

        return $this->save($data);
    }

    /**
     * Ambil daftar peminjaman user
     */
    public function getPeminjamanByUserId($id_user) {
        $id_user = intval($id_user);
        $query = "SELECT p.id_pinjaman, p.id_buku, p.id_user, p.tgl_pinjaman, p.tgl_deadline, b.nama_buku, b.penulis
                  FROM peminjaman p 
                  INNER JOIN buku b ON p.id_buku = b.id_buku 
                  WHERE p.id_user = " . $id_user . " 
                  ORDER BY p.tgl_pinjaman DESC";
        
        $result = $this->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\User', 'User');
