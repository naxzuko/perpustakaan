<?php

namespace app\controllers;

use app\models\User;

require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../config/SessionManager.php';

/**
 * User Controller
 * Mengelola logika bisnis untuk user
 */
class UserController {
    
    private $userModel;

    public function __construct($connection) {
        $this->userModel = new User($connection);
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            \SessionManager::set('user_id', $user['id_user']);
            \SessionManager::set('user_name', $user['nama']);
            \SessionManager::set('user_email', $user['email']);
            return true;
        }
        
        return false;
    }

    /**
     * Register user baru
     */
    public function register($data) {
        // Validate input
        if (empty($data['nama']) || empty($data['email']) || empty($data['pass']) || empty($data['no_tlp'])) {
            return ['success' => false, 'message' => 'Semua field harus diisi'];
        }

        // Check if email valid
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email tidak valid'];
        }

        // Check if password min 6 char
        if (strlen($data['pass']) < 6) {
            return ['success' => false, 'message' => 'Password minimal 6 karakter'];
        }

        // Try to register
        $result = $this->userModel->register($data);
        
        if ($result) {
            return ['success' => true, 'message' => 'Registrasi berhasil, silahkan login'];
        } else {
            return ['success' => false, 'message' => 'Email sudah terdaftar atau terjadi kesalahan'];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        \SessionManager::destroy();
        return true;
    }

    /**
     * Get user by ID
     */
    public function getUser($id) {
        return $this->userModel->getById($id);
    }

    /**
     * Get all users (untuk admin)
     */
    public function getAllUsers() {
        return $this->userModel->getAll();
    }

    /**
     * Get user peminjaman
     */
    public function getUserPeminjaman($id_user) {
        return $this->userModel->getPeminjamanByUserId($id_user);
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\UserController', 'UserController');
