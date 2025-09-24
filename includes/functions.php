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

/**
 * Memeriksa apakah pengguna adalah vendor yang sudah disetujui
 * @return bool
 */
function isVendor() {
    if (!isLoggedIn()) return false;
    
    global $pdo; 
    
    $stmt = $pdo->prepare("SELECT status FROM vendors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $vendor = $stmt->fetch();

    return $vendor && $vendor['status'] === 'approved';
}
?>