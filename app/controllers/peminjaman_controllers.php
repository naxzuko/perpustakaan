<?php

namespace app\controllers;

use app\models\Peminjaman;

require_once __DIR__ . '/../models/peminjaman.php';

/**
 * Peminjaman Controller
 * Mengelola logika bisnis untuk peminjaman
 */
class PeminjamanController {
    
    private $peminjamanModel;

    public function __construct($connection) {
        $this->peminjamanModel = new Peminjaman($connection);
    }

    /**
     * Get all peminjaman dengan details
     */
    public function getAllPeminjaman() {
        return $this->peminjamanModel->getAllWithDetails();
    }

    /**
     * Get peminjaman aktif
     */
    public function getPeminjamanAktif() {
        return $this->peminjamanModel->getAktif();
    }

    /**
     * Get peminjaman by ID
     */
    public function getPeminjaman($id) {
        return $this->peminjamanModel->getById($id);
    }

    /**
     * Pinjam buku
     */
    public function pinjamBuku($id_buku, $id_user, $durasi_hari = 14) {
        // Validate input
        if (empty($id_buku) || empty($id_user)) {
            return ['success' => false, 'message' => 'Data tidak lengkap'];
        }

        $tgl_pinjaman = date('Y-m-d');
        $tgl_deadline = date('Y-m-d', strtotime("+{$durasi_hari} days"));

        $result = $this->peminjamanModel->pinjamBuku($id_buku, $id_user, $tgl_pinjaman, $tgl_deadline);

        if ($result) {
            return ['success' => true, 'message' => 'Buku berhasil dipinjam'];
        }

        return ['success' => false, 'message' => 'Buku tidak tersedia atau terjadi kesalahan'];
    }

    /**
     * Kembalikan buku
     */
    public function kembaliKanBuku($id_pinjaman) {
        // Validate input
        if (empty($id_pinjaman)) {
            return ['success' => false, 'message' => 'ID peminjaman tidak valid'];
        }

        // Try to return
        $result = $this->peminjamanModel->kembaliKan($id_pinjaman);
        
        if ($result) {
            return ['success' => true, 'message' => 'Buku berhasil dikembalikan'];
        }
        
        return ['success' => false, 'message' => 'Gagal mengembalikan buku'];
    }

    /**
     * Get count peminjaman aktif
     */
    public function getCountAktif() {
        return $this->peminjamanModel->countAktif();
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\PeminjamanController', 'PeminjamanController');
