<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) {
    redirect('login.php');
}

// Logika untuk update status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $order_id]);
    echo "<p class='success'>Status pesanan #{$order_id} berhasil diupdate.</p>";
}

$orders = $pdo->query("SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id ORDER BY created_at DESC")->fetchAll();
$statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
?>

<h2>Kelola Pesanan</h2>
<table>
    <thead>
        <tr>
            <th>ID Pesanan</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Metode Bayar</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?php echo $order['id']; ?></td>
            <td><?php echo sanitize($order['username']); ?></td>
            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
            <td><?php echo sanitize($order['payment_method']); ?></td>
            <td><strong><?php echo sanitize($order['status']); ?></strong></td>
            <td><?php echo $order['created_at']; ?></td>
            <td>
                <form action="manage_orders.php" method="post">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <select name="status">
                        <?php foreach($statuses as $status): ?>
                        <option value="<?php echo $status; ?>" <?php if ($order['status'] == $status) echo 'selected'; ?>>
                            <?php echo $status; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>