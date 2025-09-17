<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) {
    redirect('login.php');
}

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM guestbook_entries WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    redirect('admin/manage_guestbook.php');
}

$entries = $pdo->query("SELECT * FROM guestbook_entries ORDER BY created_at DESC")->fetchAll();
?>

<h2>Kelola Buku Tamu</h2>
<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($entries as $entry): ?>
        <tr>
            <td><?php echo sanitize($entry['name']); ?></td>
            <td><?php echo sanitize($entry['email']); ?></td>
            <td><?php echo sanitize($entry['message']); ?></td>
            <td><?php echo $entry['created_at']; ?></td>
            <td>
                <a href="manage_guestbook.php?delete_id=<?php echo $entry['id']; ?>" onclick="return confirm('Yakin hapus pesan ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>