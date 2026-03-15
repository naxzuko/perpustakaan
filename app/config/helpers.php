<?php

require_once __DIR__ . '/SessionManager.php';

/**
 * Helper Functions
 * Fungsi-fungsi umum yang digunakan di seluruh aplikasi
 */

/**
 * Redirect ke halaman lain
 */
function redirect($path) {
    header("Location: " . $path);
    exit;
}

/**
 * Get base URL
 */
function baseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . '://' . $host;
}

/**
 * Get base path
 */
function basePath() {
    return '/perpus';
}

/**
 * Get URL
 */
function url($path = '') {
    return basePath() . '/' . ltrim($path, '/');
}

/**
 * Get asset path
 */
function asset($path) {
    return basePath() . '/public/' . ltrim($path, '/');
}

/**
 * Escape HTML
 */
function escapeHtml($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format date
 */
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

/**
 * Format date dengan hari
 */
function formatDateWithDay($date) {
    return date('l, d M Y', strtotime($date));
}

/**
 * Check if date is overdue
 */
function isOverdue($deadline) {
    return strtotime($deadline) < strtotime(date('Y-m-d'));
}

/**
 * Calculate days difference
 */
function daysDifference($date1, $date2) {
    $d1 = new DateTime($date1);
    $d2 = new DateTime($date2);
    return $d2->diff($d1)->days;
}

/**
 * Flash message
 */
function flashMessage($key = null) {
    SessionManager::start();
    
    if ($key === null) {
        return $_SESSION['flash_message'] ?? [];
    }
    
    $message = $_SESSION['flash_message'][$key] ?? null;
    unset($_SESSION['flash_message'][$key]);
    
    return $message;
}

/**
 * Set flash message
 */
function setFlashMessage($key, $message) {
    SessionManager::start();
    if (!isset($_SESSION['flash_message'])) {
        $_SESSION['flash_message'] = [];
    }
    $_SESSION['flash_message'][$key] = $message;
}

/**
 * Get current logged in user
 */
function currentUser() {
    return [
        'id' => SessionManager::get('user_id'),
        'name' => SessionManager::get('user_name'),
        'email' => SessionManager::get('user_email')
    ];
}

/**
 * Get current logged in admin
 */
function currentAdmin() {
    return [
        'id' => SessionManager::get('admin_id'),
        'name' => SessionManager::get('admin_name'),
        'email' => SessionManager::get('admin_email')
    ];
}

/**
 * Check if authenticated
 */
function isAuthenticated() {
    return SessionManager::isAuthenticated();
}

/**
 * Check if admin
 */
function isAdmin() {
    return SessionManager::isAdmin();
}

/**
 * Check if user
 */
function isUser() {
    return SessionManager::isUser();
}
