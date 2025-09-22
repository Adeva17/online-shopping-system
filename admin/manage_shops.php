<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) { redirect('login.php'); }

// --- LOGIKA UNTUK APPROVE / REJECT ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $vendor_id = $_GET['id'];
    $new_status = '';

    if ($action === 'approve') {
        $new_status = 'approved';
    } elseif ($action === 'reject') {
        $new_status = 'rejected';
    }

    if ($new_status) {
        $stmt = $pdo->prepare("UPDATE vendors SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $vendor_id]);
        // Redirect untuk membersihkan URL dari parameter action
        header("Location: manage_shops.php");
        exit();
    }
}

// Mengambil semua data vendor dan menggabungkannya dengan data user
$sql = "SELECT v.id, v.shop_name, v.status, v.created_at, u.username, u.email 
        FROM vendors v 
        JOIN users u ON v.user_id = u.id 
        ORDER BY v.created_at DESC";
$vendors = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Persetujuan Toko/Vendor</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-sm align-middle">
                <thead>
                    <tr>
                        <th>Nama Toko</th>
                        <th>Pemilik (Username)</th>
                        <th>Email Pemilik</th>
                        <th>Tanggal Permintaan</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vendors)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada permintaan toko baru.</td></tr>
                    <?php else: ?>
                        <?php foreach ($vendors as $vendor): ?>
                        <tr>
                            <td><?php echo sanitize($vendor['shop_name']); ?></td>
                            <td><?php echo sanitize($vendor['username']); ?></td>
                            <td><?php echo sanitize($vendor['email']); ?></td>
                            <td><?php echo date('d M Y', strtotime($vendor['created_at'])); ?></td>
                            <td class="text-center">
                                <?php
                                $status_class = '';
                                if ($vendor['status'] == 'approved') $status_class = 'bg-success';
                                elseif ($vendor['status'] == 'rejected') $status_class = 'bg-danger';
                                else $status_class = 'bg-warning';
                                ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($vendor['status']); ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($vendor['status'] == 'pending'): ?>
                                    <a href="?action=approve&id=<?php echo $vendor['id']; ?>" class="btn btn-success btn-sm">Approve</a>
                                    <a href="?action=reject&id=<?php echo $vendor['id']; ?>" class="btn btn-danger btn-sm">Reject</a>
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

<?php include 'includes/admin_footer.php'; ?>