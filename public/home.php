<?php
ob_start();
use app\controllers\BukuController;
use app\controllers\PeminjamanController;
require_once __DIR__ . '/../app/config/helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Perpustakaan Digital</title>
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
        .book-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .book-cover {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
        }
        .card-body {
            padding: 20px;
        }
        .book-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 16px;
            line-height: 1.4;
        }
        .book-author {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .book-status {
            font-size: 12px;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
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
        .btn-pinjam {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-pinjam:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-pinjam:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        .section-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 40px 0 30px 0;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 40px;
        }
        .hero-section h1 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .hero-section p {
            font-size: 18px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <?php 
    require_once __DIR__ . '/../app/config/conn.php';
    require_once __DIR__ . '/../app/config/SessionManager.php';
    require_once __DIR__ . '/../app/config/helpers.php';
    require_once __DIR__ . '/../app/controllers/buku_controllers.php';
    require_once __DIR__ . '/../app/controllers/peminjaman_controllers.php';

    SessionManager::start();

    // Check if user is authenticated
    if (!SessionManager::isUser()) {
        redirect(url('public/login.php'));
    }

    $user = currentUser();
    $bukuController = new BukuController($conn);
    $peminjamanController = new PeminjamanController($conn);

    $bukuList = $bukuController->getAllBuku();
    $peminjamanAktif = $peminjamanController->getPeminjamanAktif();
    $countPeminjamanAktif = count($peminjamanAktif);
    $successMessage = flashMessage('success');
    $errorMessage = flashMessage('error');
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
                        <li><a class="dropdown-item" href="<?php echo url('public/user/dashboard.php'); ?>">
                            <i class="fas fa-bookmark"></i> Dashboard
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo url('public/logout.php'); ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container-lg mt-4">
        <div class="hero-section">
            <h1>Selamat Datang di Perpustakaan Digital</h1>
            <p>Jelajahi koleksi buku kami dan pinjam buku favoritmu</p>
            <p style="font-size: 14px; margin-top: 15px;">
                <i class="fas fa-info-circle"></i> 
                Anda sedang meminjam <strong><?php echo $countPeminjamanAktif; ?></strong> buku
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-lg pb-5">
        <h2 class="section-title">📚 Koleksi Buku Kami</h2>

        <?php if ($successMessage): ?>
            <div class="alert alert-success" role="alert">
                <?php echo escapeHtml($successMessage); ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo escapeHtml($errorMessage); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($bukuList)): ?>
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada buku yang tersedia saat ini.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($bukuList as $buku): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card book-card">
                            <!-- Book Cover -->
                            <div class="book-cover">
                                <?php if ($buku['cover'] && file_exists(__DIR__ . '/uploads/covers/' . $buku['cover'])): ?>
                                    <img src="<?php echo asset('uploads/covers/' . $buku['cover']); ?>" alt="<?php echo escapeHtml($buku['nama_buku']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-book"></i>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <h5 class="book-title"><?php echo escapeHtml($buku['nama_buku']); ?></h5>
                                <p class="book-author">
                                    <i class="fas fa-pen"></i> <?php echo escapeHtml($buku['penulis']); ?>
                                </p>

                                <!-- Status Badge -->
                                <div>
                                    <span class="book-status status-<?php echo $buku['status']; ?>">
                                        <?php echo ucfirst($buku['status']); ?>
                                    </span>
                                </div>

                                <!-- Description (truncated) -->
                                <p style="font-size: 13px; color: #666; margin: 10px 0;">
                                    <?php 
                                    $desc = $buku['deskripsi'] ?? 'Tidak ada deskripsi';
                                    echo escapeHtml(strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc);
                                    ?>
                                </p>

                                <!-- Borrow Button -->
                                <form method="POST" action="<?php echo url('index.php?action=pinjam&id=' . $buku['id_buku']); ?>" style="display: inline;">
                                    <button type="submit" class="btn-pinjam" 
                                        <?php echo $buku['status'] !== 'tersedia' ? 'disabled' : ''; ?>>
                                        <i class="fas fa-book-reader"></i> Pinjam
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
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
