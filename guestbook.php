<?php
include 'includes/header.php';
include 'includes/database.php';

$success_message = '';
// Logika untuk menyimpan pesan baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO guestbook_entries (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    $success_message = "Terima kasih! Pesan Anda telah berhasil dikirim.";
}

// Mengambil semua entri yang ada untuk ditampilkan
$entries = $pdo->query("SELECT * FROM guestbook_entries ORDER BY created_at DESC")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-5">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Buku Tamu</h2>
                <p class="text-center text-muted">Silakan tinggalkan pesan, kritik, atau saran Anda.</p>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <form action="guestbook.php" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Anda</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan Anda</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>

        <h3 class="mt-5 border-bottom pb-2 mb-4">Pesan yang Masuk:</h3>
        
        <?php if (empty($entries)): ?>
            <div class="alert alert-info">Belum ada pesan yang masuk. Jadilah yang pertama!</div>
        <?php else: ?>
            <?php foreach ($entries as $entry): ?>
            <div class="card mb-3">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <strong class="text-primary"><i class="bi bi-person-circle"></i> <?php echo sanitize($entry['name']); ?></strong>
                    <small class="text-muted"><?php echo date('d M Y, H:i', strtotime($entry['created_at'])); ?></small>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo nl2br(sanitize($entry['message'])); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>