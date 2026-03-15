<?php

require_once __DIR__ . '/app/config/conn.php';
require_once __DIR__ . '/app/config/SessionManager.php';
require_once __DIR__ . '/app/config/helpers.php';
require_once __DIR__ . '/app/controllers/user_controllers.php';
require_once __DIR__ . '/app/controllers/peminjaman_controllers.php';

SessionManager::start();

// Determine action
$action = $_GET['action'] ?? 'home';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // User Login
    $userControllerClass = 'app' . '\\' . 'controllers' . '\\' . 'UserController';
    $userController = new $userControllerClass($conn);
    
    if ($userController->login($_POST['email'], $_POST['password'])) {
        redirect(url('public/home.php'));
    } else {
        redirect(url('public/login.php?error=Email atau password salah'));
    }
}

elseif ($action === 'pinjam' && isset($_GET['id'])) {
    // Pinjam Buku
    if (!SessionManager::isUser()) {
        redirect(url('public/login.php'));
    }

    $peminjamanControllerClass = 'app' . '\\' . 'controllers' . '\\' . 'PeminjamanController';
    $peminjamanController = new $peminjamanControllerClass($conn);
    $user = currentUser();
    
    $result = $peminjamanController->pinjamBuku($_GET['id'], $user['id']);
    
    if ($result['success']) {
        setFlashMessage('success', $result['message']);
    } else {
        setFlashMessage('error', $result['message']);
    }
    
    redirect(url('public/home.php'));
}

else {
    // Default redirect
    if (SessionManager::isUser()) {
        redirect(url('public/home.php'));
    } elseif (SessionManager::isAdmin()) {
        redirect(url('public/admin/dashboard.php'));
    } else {
        redirect(url('public/login.php'));
    }
}