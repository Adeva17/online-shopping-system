<?php
include 'includes/header.php';
include 'includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO guestbook_entries (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    echo "<p class='success'>Terima kasih atas pesan Anda!</p>";
}

$entries = $pdo->query("SELECT * FROM guestbook_entries ORDER BY created_at DESC")->fetchAll();
?>

<h2>Buku Tamu</h2>
<p>Silakan tinggalkan pesan, kritik, atau saran Anda.</p>

<form action="guestbook.php" method="post">
    <label for="name">Nama:</label>
    <input type="text" id="name" name="name" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <br>
    <label for="message">Pesan:</label>
    <textarea id="message" name="message" rows="5" required></textarea>
    <br>
    <button type="submit">Kirim Pesan</button>
</form>

<hr>
<h3>Pesan yang Masuk:</h3>
<div class="guestbook-entries">
    <?php foreach ($entries as $entry): ?>
    <div class="entry">
        <p><strong><?php echo sanitize($entry['name']); ?></strong> (<?php echo sanitize($entry['email']); ?>) menulis:</p>
        <blockquote><?php echo nl2br(sanitize($entry['message'])); ?></blockquote>
        <small>Pada: <?php echo $entry['created_at']; ?></small>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>