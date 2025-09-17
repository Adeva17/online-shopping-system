<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Hancurkan semua session
session_unset();
session_destroy();

// Alihkan ke halaman utama
redirect('index.php');
?>