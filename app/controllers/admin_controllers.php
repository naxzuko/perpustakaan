<?php

namespace app\controllers;

require_once __DIR__ . '/../models/admin.php';
require_once __DIR__ . '/../config/SessionManager.php';

/**
 * Admin Controller
 * Mengelola logika bisnis untuk admin
 */
class AdminController {
    
    private $adminModel;

    public function __construct($connection) {
        $this->adminModel = new \app\models\Admin($connection);
    }

    /**
     * Login admin
     */
    public function login($email, $password) {
        $admin = $this->adminModel->authenticate($email, $password);
        
        if ($admin) {
            \SessionManager::set('admin_id', $admin['id_admin']);
            \SessionManager::set('admin_name', $admin['nama']);
            \SessionManager::set('admin_email', $admin['email']);
            return true;
        }
        
        return false;
    }

    /**
     * Logout admin
     */
    public function logout() {
        \SessionManager::destroy();
        return true;
    }

    /**
     * Get admin by ID
     */
    public function getAdmin($id) {
        return $this->adminModel->getById($id);
    }
}

// Backward compatibility for existing non-namespaced calls.
\class_alias(__NAMESPACE__ . '\\AdminController', 'AdminController');
