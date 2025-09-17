<?php
// Header khusus untuk halaman admin
include __DIR__ . '/../../includes/config.php';
include __DIR__ . '/../../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <header>
        <h1>Area Administrator</h1>
        <nav>
             <a href="<?php echo BASE_URL; ?>admin/">Dashboard</a> |
             <a href="<?php echo BASE_URL; ?>logout.php">Logout</a>
        </nav>
    </header>
    <main>