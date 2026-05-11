<?php
/**
 * auth.php - Helper autentikasi session
 * Include file ini di setiap halaman yang butuh login
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 * Jika belum, redirect ke halaman login
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Cek apakah user adalah admin
 * Jika bukan, tampilkan pesan error atau redirect
 */
function requireAdmin() {
    requireLogin();
    if ($_SESSION['level'] !== 'admin') {
        header("Location: index.php?error=akses_ditolak");
        exit;
    }
}

/**
 * Cek apakah user sudah login (return bool)
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Cek apakah user adalah admin (return bool)
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['level'] === 'admin';
}

/**
 * Ambil data user yang sedang login
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id'       => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'level'    => $_SESSION['level'],
    ];
}
?>
