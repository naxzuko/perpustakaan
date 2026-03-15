<?php
ob_start();
use app\controllers\BukuController;
use app\controllers\PeminjamanController;
use app\controllers\UserController;
require_once __DIR__ . '/../../app/config/helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Perpustakaan Digital</title>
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
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 40px;
        }
        .welcome-section h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .welcome-section p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        .nav-card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .nav-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px 20px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
        }
        .nav-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            color: inherit;
            text-decoration: none;
        }
        .nav-card i {
            font-size: 50px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .nav-card h3 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .nav-card p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        .logout-btn {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <?php 
    require_once __DIR__ . '/../../app/config/conn.php';
    require_once __DIR__ . '/../../app/config/SessionManager.php';
    require_once __DIR__ . '/../../app/config/helpers.php';
    require_once __DIR__ . '/../../app/controllers/buku_controllers.php';
    require_once __DIR__ . '/../../app/controllers/peminjaman_controllers.php';
    require_once __DIR__ . '/../../app/controllers/user_controllers.php';

    SessionManager::start();

    // Check if admin is authenticated
    if (!SessionManager::isAdmin()) {
        redirect(url('public/admin/login.php'));
    }

    $admin = currentAdmin();
    $bukuController = new BukuController($conn);
    $peminjamanController = new PeminjamanController($conn);
    $userController = new UserController($conn);

    // Get statistics
    $totalBuku = count($bukuController->getAllBuku());
    $bukuTersedia = $bukuController->getCountByStatus('tersedia');
    $bukuDipinjam = $bukuController->getCountByStatus('dipinjam');
    $totalUser = count($userController->getAllUsers());
    $totalPeminjaman = count($peminjamanController->getAllPeminjaman());
    $peminjamanAktif = $peminjamanController->getCountAktif();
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
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1><i class="fas fa-wave-hand"></i> Selamat Datang, <?php echo escapeHtml($admin['name']); ?>!</h1>
            <p>Dashboard control panel perpustakaan digital. Kelola data buku, peminjaman, dan pengguna.</p>
        </div>

        <!-- Statistics Row -->
        <div class="row mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $totalBuku; ?></div>
                    <div class="stat-label"><i class="fas fa-book"></i> Total Buku</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $bukuTersedia; ?></div>
                    <div class="stat-label"><i class="fas fa-check-circle"></i> Buku Tersedia</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $bukuDipinjam; ?></div>
                    <div class="stat-label"><i class="fas fa-hand-holding-heart"></i> Buku Dipinjam</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $peminjamanAktif; ?></div>
                    <div class="stat-label"><i class="fas fa-clock"></i> Peminjaman Aktif</div>
                </div>
            </div>
        </div>

        <!-- Navigation Cards -->
        <h2 style="font-size: 24px; font-weight: bold; margin-bottom: 30px;">
            <i class="fas fa-cogs"></i> Menu Manajemen
        </h2>

        <div class="nav-card-grid">
            <!-- Manage Buku -->
            <a href="<?php echo url('public/admin/buku.php'); ?>" class="nav-card">
                <i class="fas fa-book-reader"></i>
                <h3>Kelola Buku</h3>
                <p>Tambah, edit, atau hapus buku dalam katalog</p>
            </a>

            <!-- Manage Peminjaman -->
            <a href="<?php echo url('public/admin/pinjaman.php'); ?>" class="nav-card">
                <i class="fas fa-clipboard-list"></i>
                <h3>Riwayat Peminjaman</h3>
                <p>Kelola data peminjaman dan pengembalian buku</p>
            </a>

            <!-- Manage Users -->
            <a href="<?php echo url('public/admin/user.php'); ?>" class="nav-card">
                <i class="fas fa-users"></i>
                <h3>Kelola User</h3>
                <p>Lihat dan kelola data pengguna terdaftar</p>
            </a>
        </div>

        <!-- Summary Section -->
        <div style="background: #f8f9fa; padding: 40px; border-radius: 15px; margin-top: 40px;">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-chart-bar"></i> Ringkasan Sistem</h3>
            <div class="row text-center">
                <div class="col-md-3">
                    <h4><?php echo $totalUser; ?></h4>
                    <p>User Terdaftar</p>
                </div>
                <div class="col-md-3">
                    <h4><?php echo $totalPeminjaman; ?></h4>
                    <p>Total Peminjaman</p>
                </div>
                <div class="col-md-3">
                    <h4><?php echo $peminjamanAktif; ?></h4>
                    <p>Peminjaman Aktif</p>
                </div>
                <div class="col-md-3">
                    <h4><?php echo $bukuTersedia; ?></h4>
                    <p>Buku Siap Dipinjam</p>
                </div>
            </div>
        </div>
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
