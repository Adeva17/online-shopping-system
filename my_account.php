<?php
include 'includes/header.php';
include 'includes/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Logika untuk pembatalan pesanan (Use Case: Cancel Order before Shipping)
if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Akun Saya (View Account Detail)</h2>
<h3>Halo, <?php echo sanitize($_SESSION['username']); ?>!</h3>

<h4>Riwayat Pesanan Anda:</h4>
<table>
    <thead>
        <tr>
            <th>ID Pesanan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($orders as $order): ?>
        <tr>
            <td>#<?php echo $order['id']; ?></td>
            <td><?php echo $order['created_at']; ?></td>
            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
            <td><?php echo sanitize($order['status']); ?></td>
            <td>
                <?php if ($order['status'] === 'Pending'): // Hanya bisa cancel jika belum dikirim ?>
                <form action="my_account.php" method="post" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <button type="submit" name="cancel_order">Batalkan</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>