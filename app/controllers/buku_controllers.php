<?php

namespace app\controllers;

use app\models\Buku;

require_once __DIR__ . '/../models/buku.php';

/**
 * Buku Controller
 * Mengelola logika bisnis untuk buku
 */
class BukuController {
    
    private $bukuModel;

    public function __construct($connection) {
        $this->bukuModel = new Buku($connection);
    }

    /**
     * Get all buku
     */
    public function getAllBuku() {
        return $this->bukuModel->getAll();
    }

    /**
     * Get buku by ID
     */
    public function getBuku($id) {
        return $this->bukuModel->getById($id);
    }

    /**
     * Get buku tersedia
     */
    public function getBukuTersedia() {
        return $this->bukuModel->getBukuTersedia();
    }

    /**
     * Search buku
     */
    public function searchBuku($keyword) {
        return $this->bukuModel->search($keyword);
    }

    /**
     * Create buku (admin)
     */
    public function createBuku($data) {
        // Validate input
        if (empty($data['nama_buku']) || empty($data['penulis'])) {
            return ['success' => false, 'message' => 'Nama buku dan penulis harus diisi'];
        }

        // Process file upload
        $cover = null;
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $cover = $this->uploadCover($_FILES['cover']);
            if (!$cover) {
                return ['success' => false, 'message' => 'Gagal upload cover'];
            }
        }

        $data['cover'] = $cover ?? 'default.jpg';
        $data['status'] = 'tersedia';

        // Save to database
        $result = $this->bukuModel->save($data);
        
        if ($result) {
            return ['success' => true, 'message' => 'Buku berhasil ditambahkan'];
        }
        
        return ['success' => false, 'message' => 'Gagal menambahkan buku'];
    }

    /**
     * Update buku
     */
    public function updateBuku($id, $data) {
        // Validate input
        if (empty($data['nama_buku']) || empty($data['penulis'])) {
            return ['success' => false, 'message' => 'Nama buku dan penulis harus diisi'];
        }

        // Process file upload if exists
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $cover = $this->uploadCover($_FILES['cover']);
            if ($cover) {
                $data['cover'] = $cover;
            }
        }

        // Update database
        $result = $this->bukuModel->update($id, $data);
        
        if ($result) {
            return ['success' => true, 'message' => 'Buku berhasil diupdate'];
        }
        
        return ['success' => false, 'message' => 'Gagal mengupdate buku'];
    }

    /**
     * Delete buku
     */
    public function deleteBuku($id) {
        $result = $this->bukuModel->delete($id);
        
        if ($result) {
            return ['success' => true, 'message' => 'Buku berhasil dihapus'];
        }
        
        return ['success' => false, 'message' => 'Gagal menghapus buku'];
    }

    /**
     * Upload cover file
     */
    private function uploadCover($file) {
        $uploadDir = __DIR__ . '/../../public/uploads/covers/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }

        // Validate file size (max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            return false;
        }

        // Generate unique filename
        $filename = uniqid('cover_') . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $filepath = $uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filename;
        }

        return false;
    }

    /**
     * Get count by status
     */
    public function getCountByStatus($status) {
        return $this->bukuModel->countByStatus($status);
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\BukuController', 'BukuController');
