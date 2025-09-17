<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) {
    redirect('login.php');
}

// Logika untuk menambah/update kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $description, $_POST['id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
    }
    redirect('admin/manage_categories.php');
}

// Logika hapus kategori
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    redirect('admin/manage_categories.php');
}

// Ambil data untuk form edit
$category_to_edit = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $category_to_edit = $stmt->fetch();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Kategori</h1>
</div>

<div class="card mb-4">
    <div class="card-header"><?php echo $category_to_edit ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?></div>
    <div class="card-body">
        <form action="manage_categories.php" method="post">
            <input type="hidden" name="id" value="<?php echo $category_to_edit['id'] ?? ''; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo sanitize($category_to_edit['name'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description"><?php echo sanitize($category_to_edit['description'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $category_to_edit ? 'Update' : 'Simpan'; ?></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar Kategori yang Ada</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo sanitize($category['name']); ?></td>
                        <td><?php echo sanitize($category['description']); ?></td>
                        <td>
                            <a href="manage_categories.php?edit_id=<?php echo $category['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="manage_categories.php?delete_id=<?php echo $category['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>