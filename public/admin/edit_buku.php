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
    <title>Edit Buku - Admin Perpustakaan Digital</title>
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
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            margin: 30px auto;
        }
        .form-container h1 {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        .btn-submit, .btn-cancel {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        .btn-cancel:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }
        .button-group {
            text-align: center;
            margin-top: 30px;
        }
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }
        .file-input-wrapper {
            position: relative;
        }
        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-input-label:hover {
            border-color: #667eea;
            background: #f0f2ff;
        }
        .file-input-label i {
            font-size: 30px;
            color: #667eea;
            margin-right: 10px;
        }
        input[type="file"] {
            display: none;
        }
        .current-cover {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .current-cover img {
            max-width: 150px;
            max-height: 200px;
            border-radius: 8px;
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

    if (!isset($_GET['id'])) {
        redirect(url('public/admin/buku.php'));
    }

    $admin = currentAdmin();
    $bukuController = new BukuController($conn);
    $buku = $bukuController->getBuku($_GET['id']);

    if (!$buku) {
        redirect(url('public/admin/buku.php'));
    }

    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'nama_buku' => $_POST['nama_buku'],
            'penulis' => $_POST['penulis'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
        ];

        $result = $bukuController->updateBuku($_GET['id'], $data);
        if ($result['success']) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">' . 
                      $result['message'] . 
                      '<br><a href="' . url('public/admin/buku.php') . '">Kembali ke daftar buku</a>' . 
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            // Refresh buku data
            $buku = $bukuController->getBuku($_GET['id']);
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
            <a class="navbar-brand" href="<?php echo url('public/admin/dashboard.php'); ?>">
                <i class="fas fa-book"></i> ADMIN PERPUSTAKAAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="dropdown">
                    <button class="btn-dropdown" id="adminDropdown" data-bs-toggle="dropdown" style="color: white;">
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
        <div class="form-container">
            <h1><i class="fas fa-edit"></i> Edit Buku</h1>

            <?php echo $message; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_buku" class="form-label">Nama Buku <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="nama_buku" name="nama_buku" required placeholder="Masukkan nama buku" value="<?php echo escapeHtml($buku['nama_buku']); ?>">
                </div>

                <div class="form-group">
                    <label for="penulis" class="form-label">Penulis <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="penulis" name="penulis" required placeholder="Masukkan nama penulis" value="<?php echo escapeHtml($buku['penulis']); ?>">
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi buku"><?php echo escapeHtml($buku['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Cover Saat Ini</label>
                    <?php if ($buku['cover'] && file_exists(__DIR__ . '/../uploads/covers/' . $buku['cover'])): ?>
                        <div class="current-cover">
                            <img src="<?php echo asset('uploads/covers/' . $buku['cover']); ?>" alt="<?php echo escapeHtml($buku['nama_buku']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="current-cover">
                            <p><i class="fas fa-image" style="font-size: 40px; color: #ddd;"></i><br>Tidak ada cover</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="cover" class="form-label">Update Cover Buku</label>
                    <div class="file-input-wrapper">
                        <label for="cover" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Klik untuk upload atau drag & drop gambar (opsional)</span>
                        </label>
                        <input type="file" id="cover" name="cover" accept="image/*">
                    </div>
                    <small style="color: #666; display: block; margin-top: 10px;">
                        <i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF | Max: 5MB
                    </small>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?php echo url('public/admin/buku.php'); ?>" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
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
    <script>
        // Drag and drop file upload
        const fileInput = document.getElementById('cover');
        const fileLabel = document.querySelector('.file-input-label');

        fileLabel.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileLabel.style.borderColor = '#667eea';
            fileLabel.style.background = '#f0f2ff';
        });

        fileLabel.addEventListener('dragleave', () => {
            fileLabel.style.borderColor = '#ddd';
            fileLabel.style.background = '#f8f9fa';
        });

        fileLabel.addEventListener('drop', (e) => {
            e.preventDefault();
            const files = e.dataTransfer.files;
            fileInput.files = files;
            fileLabel.style.borderColor = '#ddd';
            fileLabel.style.background = '#f8f9fa';
        });
    </script>
</body>
</html>
