<?php

namespace app\models;

require_once __DIR__ . '/BaseModel.php';

/**
 * Admin Model
 * Mengelola data admin portal perpustakaan
 */
class Admin extends BaseModel implements IAuthenticatable {
    protected $table = 'admin';

    /**
     * Authenticate admin berdasarkan email dan password
     */
    public function authenticate($email, $password) {
        $admin = $this->getByEmail($email);
        if (!$admin) {
            return false;
        }

        $storedPassword = (string) ($admin['pass'] ?? '');
        $plainInput = trim((string) $password);

        if ($storedPassword !== '' && hash_equals($storedPassword, $plainInput)) {
            return $admin;
        }
        
        return false;
    }

    /**
     * Ambil admin berdasarkan email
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
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\Admin', 'Admin');
