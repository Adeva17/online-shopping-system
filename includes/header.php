<?php require_once 'config.php'; ?>
<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <header>
        <h1><a href="<?php echo BASE_URL; ?>">OSS Alat Kesehatan</a></h1>
        <nav>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>">Home (Browse Category)</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo BASE_URL; ?>my_account.php">Akun Saya</a></li>
                    <li><a href="<?php echo BASE_URL; ?>cart.php">Keranjang</a></li>
                    <li><a href="<?php echo BASE_URL; ?>logout.php">Logout</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?php echo BASE_URL; ?>admin/">Dashboard Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>login.php">Login</a></li>
                    <li><a href="<?php echo BASE_URL; ?>register.php">Registrasi (Create New Account)</a></li>
                <?php endif; ?>
                 <li><a href="<?php echo BASE_URL; ?>guestbook.php">Buku Tamu</a></li>
            </ul>
        </nav>
    </header>
    <main>