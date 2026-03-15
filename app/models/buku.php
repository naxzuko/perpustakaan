<?php

namespace app\models;

require_once __DIR__ . '/BaseModel.php';

/**
 * Buku Model
 * Mengelola data buku perpustakaan
 */
class Buku extends BaseModel {
    protected $table = 'buku';

    /**
     * Ambil buku berdasarkan status
     */
    public function getByStatus($status) {
        $status = $this->escape($status);
        $query = "SELECT * FROM " . $this->table . " WHERE status = '" . $status . "' ORDER BY nama_buku ASC";
        $result = $this->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cari buku berdasarkan nama, penulis, atau deskripsi
     */
    public function search($keyword) {
        $keyword = $this->escape($keyword);
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE nama_buku LIKE '%" . $keyword . "%' 
                  OR penulis LIKE '%" . $keyword . "%' 
                  OR deskripsi LIKE '%" . $keyword . "%'
                  ORDER BY nama_buku ASC";
        
        $result = $this->query($query);
        
        if (!$result) {
            return false;
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Update status buku
     */
    public function updateStatus($id_buku, $status) {
        $id_buku = intval($id_buku);
        $status = $this->escape($status);
        
        $query = "UPDATE " . $this->table . " SET status = '" . $status . "' WHERE id_buku = " . $id_buku;
        
        return $this->query($query);
    }

    /**
     * Ambil buku yang sedang dipinjam
     */
    public function getBukuDipinjam() {
        return $this->getByStatus('dipinjam');
    }

    /**
     * Ambil buku yang tersedia
     */
    public function getBukuTersedia() {
        return $this->getByStatus('tersedia');
    }

    /**
     * Hitung jumlah buku berdasarkan status
     */
    public function countByStatus($status) {
        $status = $this->escape($status);
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = '" . $status . "'";
        $result = $this->query($query);
        
        if (!$result) {
            return 0;
        }
        
        $data = $result->fetch_assoc();
        return $data['total'];
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\Buku', 'Buku');
