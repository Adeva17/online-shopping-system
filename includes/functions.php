<?php
// Berisi fungsi-fungsi yang sering digunakan

/**
 * Memeriksa apakah pengguna sudah login
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Memeriksa apakah pengguna adalah Administrator
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'administrator';
}

/**
 * Mengalihkan pengguna ke halaman lain
 * @param string $url
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

/**
 * Membersihkan input untuk keamanan
 * @param mixed $data
 * @return mixed
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags($data));
}
?>