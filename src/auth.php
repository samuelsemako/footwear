<?php
// src/auth.php

/**
 * Initializes session with secure settings.
 */
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        // Secure session cookie settings
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        
        // If running over HTTPS, set secure cookie flag
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            ini_set('session.cookie_secure', 1);
        }
        
        session_start();
    }
}

/**
 * Checks if the admin is currently authenticated.
 * @return bool
 */
function is_admin_logged_in() {
    init_session();
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Strictly requires admin authorization or redirects to login page.
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Generates and returns a CSRF token, saving it in session.
 * @return string
 */
function get_csrf_token() {
    init_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates the provided CSRF token against the session token.
 * @param string $token
 * @return bool
 */
function verify_csrf_token($token) {
    init_session();
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
