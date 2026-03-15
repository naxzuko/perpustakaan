<?php

namespace app\models;

/**
 * Interface BaseModelInterface
 * Mendefinisikan kontrak untuk semua model
 */
interface IModel {
    public function getAll();
    public function getById($id);
    public function save($data);
    public function update($id, $data);
    public function delete($id);
}

/**
 * Base Abstract Class untuk Model
 * Menyediakan fungsi umum yang digunakan oleh semua model
 */
abstract class BaseModel implements IModel {
    protected $conn;
    protected $table;
    protected $primaryKey;

    public function __construct($connection) {
        $this->conn = $connection;
        if (empty($this->primaryKey)) {
            $this->primaryKey = 'id_' . $this->table;
        }
    }

    /**
     * Ambil semua data dari tabel
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $result = $this->conn->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Ambil data berdasarkan ID
     */
    public function getById($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "SELECT * FROM " . $this->table . " WHERE " . $this->primaryKey . " = " . intval($id);
        $result = $this->conn->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_assoc();
    }

    /**
     * Simpan data baru
     */
    public function save($data) {
        $columns = implode(', ', array_keys($data));
        $values = implode(', ', array_map(function($val) {
            return "'" . $this->conn->real_escape_string($val) . "'";
        }, array_values($data)));

        $query = "INSERT INTO " . $this->table . " (" . $columns . ") VALUES (" . $values . ")";
        
        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }

    /**
     * Update data
     */
    public function update($id, $data) {
        $id = intval($id);
        $set = [];
        
        foreach ($data as $key => $value) {
            $set[] = $key . " = '" . $this->conn->real_escape_string($value) . "'";
        }

        $query = "UPDATE " . $this->table . " SET " . implode(', ', $set) . " WHERE " . $this->primaryKey . " = " . $id;
        
        return $this->conn->query($query);
    }

    /**
     * Hapus data
     */
    public function delete($id) {
        $id = intval($id);
        $query = "DELETE FROM " . $this->table . " WHERE " . $this->primaryKey . " = " . $id;
        
        return $this->conn->query($query);
    }

    /**
     * Helper: Escape string untuk keamanan
     */
    protected function escape($value) {
        return $this->conn->real_escape_string($value);
    }

    /**
     * Helper: Execute raw query
     */
    protected function query($sql) {
        return $this->conn->query($sql);
    }

}

/**
 * Interface untuk Authentication
 */
interface IAuthenticatable {
    public function authenticate($email, $password);
    public function getByEmail($email);
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\BaseModel', 'BaseModel');
