<?php
ob_start();
use app\controllers\UserController;
use app\controllers\PeminjamanController;
require_once __DIR__ . '/../../app/config/helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Perpustakaan Digital</title>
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
        .section-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 40px 0 30px 0;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .pinjaman-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .pinjaman-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }
        .pinjaman-body {
            padding: 20px;
        }
        .book-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-weight: bold;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 16px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-aktif {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-overdue {
            background-color: #f8d7da;
            color: #721c24;
        }
        .btn-kembali {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-kembali:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            text-decoration: none;
        }
        .btn-kembali:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        .btn-home {
            background: #667eea;
            border: none;
            color: white;
        }
        .btn-home:hover {
            background: #764ba2;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        .deadline-warning {
            font-size: 12px;
            color: #721c24;
            margin-top: 10px;
            padding: 10px;
            background-color: #f8d7da;
            border-left: 3px solid #721c24;
        }
    </style>
</head>
<body>
    <?php 
    require_once __DIR__ . '/../../app/config/conn.php';
    require_once __DIR__ . '/../../app/config/SessionManager.php';
    require_once __DIR__ . '/../../app/config/helpers.php';
    require_once __DIR__ . '/../../app/controllers/user_controllers.php';
    require_once __DIR__ . '/../../app/controllers/peminjaman_controllers.php';

    SessionManager::start();

    // Check if user is authenticated
    if (!SessionManager::isUser()) {
        redirect(url('public/login.php'));
    }

    $user = currentUser();
    $userController = new UserController($conn);
    $peminjamanController = new PeminjamanController($conn);

    $peminjaman = $userController->getUserPeminjaman($user['id']);

    // Handle return book action
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pinjaman'])) {
        $result = $peminjamanController->kembaliKanBuku($_POST['id_pinjaman']);
        if ($result['success']) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">' . 
                      $result['message'] . 
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            // Refresh data
            $peminjaman = $userController->getUserPeminjaman($user['id']);
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . 
                      $result['message'] . 
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-lg">
            <a class="navbar-brand" href="<?php echo url('public/home.php'); ?>">
                <i class="fas fa-book"></i> PERPUSTAKAAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="dropdown">
                    <button class="btn-dropdown" id="userDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                        <span><?php echo escapeHtml($user['name']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="<?php echo url('public/home.php'); ?>">
                            <i class="fas fa-home"></i> Home
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo url('public/logout.php'); ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-lg pb-5">
        <h2 class="section-title">📖 Riwayat Peminjaman Saya</h2>

        <?php echo $message; ?>

        <?php if (empty($peminjaman)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Belum Ada Peminjaman</h3>
                <p>Anda belum meminjam buku apapun</p>
                <a href="<?php echo url('public/home.php'); ?>" class="btn btn-home mt-3">
                    <i class="fas fa-arrow-left"></i> Kembali ke Home
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($peminjaman as $p): ?>
                <div class="pinjaman-card">
                    <div class="pinjaman-header">
                        <h5 style="margin: 0;">
                            <i class="fas fa-book-open"></i> 
                            <?php echo escapeHtml($p['nama_buku']); ?>
                        </h5>
                    </div>

                    <div class="pinjaman-body">
                        <div class="book-info">
                            <div class="info-item">
                                <span class="info-label">Penulis</span>
                                <span class="info-value"><?php echo escapeHtml($p['penulis']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status</span>
                                <span class="status-badge status-<?php echo isOverdue($p['tgl_deadline']) ? 'overdue' : 'aktif'; ?>">
                                    <?php echo isOverdue($p['tgl_deadline']) ? 'Terlambat' : 'Dipinjam'; ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Pinjam</span>
                                <span class="info-value"><?php echo formatDate($p['tgl_pinjaman']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Deadline Pengembalian</span>
                                <span class="info-value"><?php echo formatDate($p['tgl_deadline']); ?></span>
                            </div>
                        </div>

                        <?php if (isOverdue($p['tgl_deadline'])): ?>
                            <div class="deadline-warning">
                                <i class="fas fa-exclamation-circle"></i> 
                                Waktu pengembalian sudah terlampaui. Silakan segera dikembalikan!
                            </div>
                        <?php endif; ?>

                        <div style="margin-top: 20px;">
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="id_pinjaman" value="<?php echo $p['id_pinjaman']; ?>">
                                <button type="submit" class="btn-kembali">
                                    <i class="fas fa-undo"></i> Kembalikan Buku
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 30px;">
                <a href="<?php echo url('public/home.php'); ?>" class="btn btn-home">
                    <i class="fas fa-arrow-left"></i> Kembali ke Home
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer style="background: #f8f9fa; padding: 30px 0; margin-top: 40px; border-top: 1px solid #ddd;">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-6">
                    <h5>Perpustakaan Digital</h5>
                    <p>Platform terpercaya untuk membaca dan meminjam buku favorit Anda.</p>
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
