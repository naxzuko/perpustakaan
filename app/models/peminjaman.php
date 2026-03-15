<?php

namespace app\models;

require_once __DIR__ . '/BaseModel.php';

/**
 * Peminjaman Model
 * Mengelola data peminjaman dan pengembalian buku
 */
class Peminjaman extends BaseModel
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_pinjaman';

    /**
     * Ambil semua peminjaman dengan data buku dan user
     */
    public function getAllWithDetails()
    {
        $query = "SELECT p.id_pinjaman, p.id_buku, p.id_user, p.tgl_pinjaman, p.tgl_deadline, b.nama_buku, b.penulis, u.nama as nama_user, u.email 
                  FROM " . $this->table . " p 
                  INNER JOIN buku b ON p.id_buku = b.id_buku 
                  INNER JOIN user u ON p.id_user = u.id_user 
                  ORDER BY p.tgl_pinjaman DESC";

        $result = $this->query($query);

        if (!$result) {
            return false;
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Ambil peminjaman aktif (belum dikembalikan)
     */
    public function getAktif()
    {
        $query = "SELECT p.id_pinjaman, p.id_buku, p.id_user, p.tgl_pinjaman, p.tgl_deadline, b.nama_buku, b.penulis, u.nama as nama_user 
                  FROM " . $this->table . " p 
                  INNER JOIN buku b ON p.id_buku = b.id_buku 
                  INNER JOIN user u ON p.id_user = u.id_user 
                  ORDER BY p.tgl_deadline ASC";

        $result = $this->query($query);

        if (!$result) {
            return false;
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Kembalikan buku (hapus data peminjaman aktif)
     */
    public function kembaliKan($id_pinjaman)
    {
        $id_pinjaman = intval($id_pinjaman);

        // Get peminjaman data
        $peminjaman = $this->getById($id_pinjaman);
        if (!$peminjaman) {
            return false;
        }

        $isSuccess = $this->delete($id_pinjaman);

        if ($isSuccess) {
            // Update status buku menjadi tersedia
            require_once __DIR__ . '/buku.php';
            $bukuModel = new Buku($this->conn);
            $bukuModel->updateStatus($peminjaman['id_buku'], 'tersedia');

            return true;
        }

        return false;
    }

    /**
     * Pinjam buku (buat record peminjaman baru)
     */
    public function pinjamBuku($id_buku, $id_user, $tgl_pinjaman, $tgl_deadline)
    {
        require_once __DIR__ . '/buku.php';
        $bukuModel = new Buku($this->conn);

        // Check status buku
        $buku = $bukuModel->getById($id_buku);
        if (!$buku || $buku['status'] !== 'tersedia') {
            return false;
        }

        // Create peminjaman record
        $data = [
            'id_buku' => intval($id_buku),
            'id_user' => intval($id_user),
            'tgl_pinjaman' => $tgl_pinjaman,
            'tgl_deadline' => $tgl_deadline
        ];

        $result = $this->save($data);

        if ($result) {
            // Update status buku menjadi dipinjam
            $bukuModel->updateStatus($id_buku, 'dipinjam');
            return $result;
        }

        return false;
    }

    /**
     * Hitung jumlah peminjaman aktif
     */
    public function countAktif()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->query($query);

        if (!$result) {
            return 0;
        }

        $data = $result->fetch_assoc();
        return $data['total'];
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\Peminjaman', 'Peminjaman');
