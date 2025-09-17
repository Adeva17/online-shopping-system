<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) {
    redirect('login.php');
}

// Logika untuk hapus customer
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
    $stmt->execute([$id_to_delete]);
    echo "<p class='success'>Pelanggan berhasil dihapus.</p>";
}

$customers = $pdo->query("SELECT id, username, email, created_at FROM users WHERE role = 'customer' ORDER BY created_at DESC")->fetchAll();
?>

<h2>Kelola Database Pelanggan</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Tanggal Registrasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?php echo $customer['id']; ?></td>
            <td><?php echo sanitize($customer['username']); ?></td>
            <td><?php echo sanitize($customer['email']); ?></td>
            <td><?php echo $customer['created_at']; ?></td>
            <td>
                <a href="manage_customers.php?delete_id=<?php echo $customer['id']; ?>" onclick="return confirm('Anda yakin ingin menghapus pelanggan ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>