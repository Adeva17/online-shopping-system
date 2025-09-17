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

<h2>Kelola Kategori Produk</h2>

<h3><?php echo $category_to_edit ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?></h3>
<form action="manage_categories.php" method="post">
    <input type="hidden" name="id" value="<?php echo $category_to_edit['id'] ?? ''; ?>">
    <label for="name">Nama Kategori:</label>
    <input type="text" id="name" name="name" value="<?php echo sanitize($category_to_edit['name'] ?? ''); ?>" required>
    <br>
    <label for="description">Deskripsi:</label>
    <textarea id="description" name="description"><?php echo sanitize($category_to_edit['description'] ?? ''); ?></textarea>
    <br>
    <button type="submit"><?php echo $category_to_edit ? 'Update Kategori' : 'Simpan Kategori'; ?></button>
</form>

<hr>
<h3>Daftar Kategori yang Ada</h3>
<table>
    <thead>
        <tr>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?php echo sanitize($category['name']); ?></td>
            <td><?php echo sanitize($category['description']); ?></td>
            <td>
                <a href="manage_categories.php?edit_id=<?php echo $category['id']; ?>">Edit</a> |
                <a href="manage_categories.php?delete_id=<?php echo $category['id']; ?>" onclick="return confirm('Yakin hapus?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>