<?php

/**
 * Session Manager
 * Mengelola session user
 */
class SessionManager {
    
    /**
     * Mulai session
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Set session
     */
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get session
     */
    public static function get($key) {
        self::start();
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    /**
     * Check if session exists
     */
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session
     */
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Destroy all session (logout)
     */
    public static function destroy() {
        self::start();
        session_destroy();
        setcookie(session_name(), '', time() - 3600);
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        self::start();
        return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin() {
        self::start();
        return isset($_SESSION['admin_id']);
    }

    /**
     * Check if user is regular user
     */
    public static function isUser() {
        self::start();
        return isset($_SESSION['user_id']) && !isset($_SESSION['admin_id']);
    }
}
