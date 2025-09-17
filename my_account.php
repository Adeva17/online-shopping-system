<?php
include 'includes/header.php';
include 'includes/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// --- BAGIAN 1: Mengambil semua data pengguna yang sedang login ---
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);


// --- BAGIAN 2: Logika untuk membatalkan pesanan ---
if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
}


// --- BAGIAN 3: Mengambil riwayat pesanan milik pengguna yang login ---
$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt_orders->execute([$_SESSION['user_id']]);
$orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Akun Saya</h2>
<p class="lead">Halo, <strong><?php echo sanitize($user['username']); ?></strong>!</p>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h5 class="mb-0">Detail Profil</h5></div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Email:</strong> <?php echo sanitize($user['email']); ?></li>
                    <li class="list-group-item"><strong>Tanggal Lahir:</strong> <?php echo sanitize($user['date_of_birth'] ?? '-'); ?></li>
                    <li class="list-group-item"><strong>Gender:</strong> <?php echo ucfirst(sanitize($user['gender'] ?? '-')); ?></li>
                    <li class="list-group-item"><strong>No. Kontak:</strong> <?php echo sanitize($user['contact_no'] ?? '-'); ?></li>
                    <li class="list-group-item"><strong>Kota:</strong> <?php echo sanitize($user['city'] ?? '-'); ?></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h5 class="mb-0">Riwayat Pesanan Anda</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Anda belum memiliki riwayat pesanan.</td></tr>
                            <?php else: ?>
                                <?php foreach($orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                    <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-primary"><?php echo sanitize($order['status']); ?></span></td>
                                    <td class="text-center">
                                        <?php if ($order['status'] === 'Pending'): ?>
                                        <form action="my_account.php" method="post" class="d-inline">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <button type="submit" name="cancel_order" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin membatalkan pesanan ini?');">Batalkan</button>
                                        </form>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>