<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) { redirect('login.php'); }

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM guestbook_entries WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    redirect('admin/manage_guestbook.php');
}

$entries = $pdo->query("SELECT * FROM guestbook_entries ORDER BY created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Buku Tamu</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?php echo sanitize($entry['name']); ?></td>
                        <td><?php echo sanitize($entry['email']); ?></td>
                        <td style="min-width: 300px;"><?php echo sanitize($entry['message']); ?></td>
                        <td><?php echo date('d M Y', strtotime($entry['created_at'])); ?></td>
                        <td class="text-center">
                            <a href="manage_guestbook.php?delete_id=<?php echo $entry['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pesan ini?');">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>