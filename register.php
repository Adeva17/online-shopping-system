<?php
include 'includes/header.php';
include 'includes/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'customer')");
        $stmt->execute([$username, $email, $password]);
        echo "<p>Registrasi berhasil! Silakan <a href='login.php'>login</a>.</p>";
    } catch (PDOException $e) {
        // Cek jika error karena email/username duplikat
        if ($e->errorInfo[1] == 1062) {
            echo "<p class='error'>Error: Email atau Username sudah terdaftar.</p>";
        } else {
            echo "<p class='error'>Error: Gagal mendaftar. Silakan coba lagi.</p>";
        }
    }
}
?>

<h2>Registrasi Akun Baru</h2>
<form action="register.php" method="post">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br>
    <button type="submit">Daftar</button>
</form>

<?php include 'includes/footer.php'; ?>