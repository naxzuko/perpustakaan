<?php
ob_start();
use app\controllers\PeminjamanController;
require_once __DIR__ . '/../../app/config/helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Admin Perpustakaan Digital</title>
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
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-aktif {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-dikembalikan {
            background-color: #d4edda;
            color: #155724;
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
    require_once __DIR__ . '/../../app/controllers/peminjaman_controllers.php';

    SessionManager::start();

    // Check if admin is authenticated
    if (!SessionManager::isAdmin()) {
        redirect(url('public/admin/login.php'));
    }

    $admin = currentAdmin();
    $peminjamanController = new PeminjamanController($conn);

    $peminjamanList = $peminjamanController->getAllPeminjaman();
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
            <h1><i class="fas fa-clipboard-list"></i> Riwayat Peminjaman</h1>
        </div>

        <?php if (empty($peminjamanList)): ?>
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada riwayat peminjaman.
            </div>
        <?php else: ?>
            <div class="table-container" style="margin-bottom: 30px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Buku</th>
                            <th style="width: 15%;">User</th>
                            <th style="width: 12%;">Tgl Peminjaman</th>
                            <th style="width: 12%;">Deadline</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($peminjamanList as $index => $p): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo escapeHtml($p['nama_buku']); ?></td>
                                <td><?php echo escapeHtml($p['nama_user']); ?></td>
                                <td><?php echo formatDate($p['tgl_pinjaman']); ?></td>
                                <td><?php echo formatDate($p['tgl_deadline']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align: center; color: #666;">
                <p>Total Peminjaman: <strong><?php echo count($peminjamanList); ?></strong></p>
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
