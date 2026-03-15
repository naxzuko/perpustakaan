<?php
ob_start();
use app\controllers\BukuController;
require_once __DIR__ . '/../../app/config/helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo asset('css/style.css'); ?>" rel="stylesheet">

    <style>
.navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
            color: white !important;
        }
        .btn-dropdown {
            color: white;
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dropdown-menu {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .dropdown-item:hover {
            background-color: #667eea;
            color: white;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .page-header h1 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .btn-tambah {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .btn-tambah:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            text-decoration: none;
        }
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #ddd;
        }
        .table th {
            font-weight: bold;
            color: #333;
            padding: 15px;
        }
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .btn-edit, .btn-hapus {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
            text-decoration: none;
            color: white;
        }
        .btn-edit {
            background-color: #667eea;
        }
        .btn-edit:hover {
            background-color: #5568d3;
            color: white;
            text-decoration: none;
        }
        .btn-hapus {
            background-color: #e74c3c;
        }
        .btn-hapus:hover {
            background-color: #c0392b;
            color: white;
        }
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-tersedia {
            background-color: #d4edda;
            color: #155724;
        }
        .status-dipinjam {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-booking {
            background-color: #fff3cd;
            color: #856404;
        }
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php 
    require_once __DIR__ . '/../../app/config/conn.php';
    require_once __DIR__ . '/../../app/config/SessionManager.php';
    require_once __DIR__ . '/../../app/config/helpers.php';
    require_once __DIR__ . '/../../app/controllers/buku_controllers.php';

    SessionManager::start();

    // Check if admin is authenticated
    if (!SessionManager::isAdmin()) {
        redirect(url('public/admin/login.php'));
    }

    $admin = currentAdmin();
    $bukuController = new BukuController($conn);

    // Handle delete
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
        $result = $bukuController->deleteBuku($_POST['id_buku']);
        if ($result['success']) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">' . 
                      $result['message'] . 
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . 
                      $result['message'] . 
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }

    $bukuList = $bukuController->getAllBuku();
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-lg">
            <a class="navbar-brand" href="<?php echo url('public/admin/dashboard.php'); ?>">
                <i class="fas fa-book"></i> ADMIN PERPUSTAKAAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="dropdown">
                    <button class="btn-dropdown" id="adminDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                        <span><?php echo escapeHtml($admin['name']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="<?php echo url('public/admin/logout.php'); ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-lg pb-5">
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <a href="<?php echo url('public/admin/dashboard.php'); ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="page-header">
            <h1><i class="fas fa-book-reader"></i> Kelola Buku</h1>
            <a href="<?php echo url('public/admin/tambah_buku.php'); ?>" class="btn-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Buku Baru
            </a>
        </div>

        <?php echo $message; ?>

        <?php if (empty($bukuList)): ?>
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada buku dalam sistem. 
                <a href="<?php echo url('public/admin/tambah_buku.php'); ?>" style="text-decoration: underline;">Tambah buku sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-container" style="margin-bottom: 30px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 25%;">Nama Buku</th>
                            <th style="width: 15%;">Penulis</th>
                            <th style="width: 15%;">Status</th>
                            <th style="width: 20%;">Deskripsi</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bukuList as $index => $buku): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo escapeHtml($buku['nama_buku']); ?></td>
                                <td><?php echo escapeHtml($buku['penulis']); ?></td>
                                <td>
                                    <span class="badge-status status-<?php echo $buku['status']; ?>">
                                        <?php echo ucfirst($buku['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?php 
                                        $desc = $buku['deskripsi'] ?? '-';
                                        echo escapeHtml(strlen($desc) > 40 ? substr($desc, 0, 40) . '...' : $desc);
                                    ?></small>
                                </td>
                                <td>
                                    <a href="<?php echo url('public/admin/edit_buku.php?id=' . $buku['id_buku']); ?>" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                                        <button type="submit" class="btn-hapus" onclick="return confirm('Anda yakin menghapus buku ini?');">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align: center; color: #666;">
                <p>Total Buku: <strong><?php echo count($bukuList); ?></strong></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer style="background: #f8f9fa; padding: 30px 0; margin-top: 40px; border-top: 1px solid #ddd;">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-6">
                    <h5>Perpustakaan Digital</h5>
                    <p>Platform manajemen perpustakaan digital yang terpercaya.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2026 Perpustakaan Digital. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
