<?php
// File Konfigurasi Database dan Sistem
// Sesuai dengan spesifikasi teknis (4.1, 4.3)

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Sesuaikan dengan password database Anda
define('DB_NAME', 'oss_alkes');

// Konfigurasi Sistem
define('SITE_NAME', 'OSS Alat Kesehatan');
define('BASE_URL', 'http://localhost/online-shopping-system/');

// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>