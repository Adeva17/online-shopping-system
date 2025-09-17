<?php
include 'includes/header.php';
include 'includes/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Akun Saya</h2>
<p class="lead">Halo, <strong><?php echo sanitize($_SESSION['username']); ?></strong>! Di sini Anda dapat melihat riwayat pesanan Anda.</p>

<div class="card shadow-sm mt-4">
    <div class="card-header">
        <h5 class="mb-0">Riwayat Pesanan Anda</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="5" class="text-center">Anda belum memiliki riwayat pesanan.</td></tr>
                    <?php else: ?>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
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

<?php include 'includes/footer.php'; ?>