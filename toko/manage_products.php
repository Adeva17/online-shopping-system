<?php
// Menggunakan header & footer khusus untuk area toko
include __DIR__ . '/includes/toko_header.php';

// Keamanan: Pastikan hanya vendor yang sudah disetujui yang bisa mengakses halaman ini
if (!isVendor()) {
    redirect('index.php');
}

// Mengambil ID vendor dari user yang sedang login untuk semua query
$stmt_vendor = $pdo->prepare("SELECT id FROM vendors WHERE user_id = ? AND status = 'approved'");
$stmt_vendor->execute([$_SESSION['user_id']]);
$vendor = $stmt_vendor->fetch();
$vendor_id = $vendor['id'] ?? 0;

// Mengambil data Kategori untuk dropdown di form
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- BAGIAN LOGIKA AKSI (CREATE, UPDATE, DELETE) ---

// Aksi: HAPUS PRODUK
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $product_id_to_delete = $_GET['id'];
    // Keamanan: Pastikan vendor hanya bisa menghapus produk miliknya sendiri
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND vendor_id = ?");
    $stmt->execute([$product_id_to_delete, $vendor_id]);
    $_SESSION['success_message'] = "Produk berhasil dihapus!";
    header("Location: manage_products.php");
    exit();
}

// Aksi: TAMBAH PRODUK BARU (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
    $category_id = filter_var($_POST['category_id'], FILTER_SANITIZE_NUMBER_INT);
    $image_filename = null;

    // Logika upload gambar
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === 0) {
        $target_dir = __DIR__ . "/../assets/images/";
        $image_filename = time() . '_' . basename($_FILES["image_url"]["name"]);
        $target_file = $target_dir . $image_filename;
        move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file);
    }
    
    $sql = "INSERT INTO products (name, description, price, stock, category_id, vendor_id, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $price, $stock, $category_id, $vendor_id, $image_filename]);

    $_SESSION['success_message'] = "Produk '" . $name . "' berhasil ditambahkan!";
    header("Location: manage_products.php");
    exit();
}

// Aksi: PERBARUI PRODUK (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
    $category_id = filter_var($_POST['category_id'], FILTER_SANITIZE_NUMBER_INT);

    // Query UPDATE, pastikan vendor hanya bisa update produk miliknya
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ? WHERE id = ? AND vendor_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $price, $stock, $category_id, $product_id, $vendor_id]);
    
    $_SESSION['success_message'] = "Produk '" . $name . "' berhasil diperbarui!";
    header("Location: manage_products.php");
    exit();
}

// --- BAGIAN MENAMPILKAN DATA ---
$stmt_prods = $pdo->prepare("SELECT * FROM products WHERE vendor_id = ? ORDER BY id DESC");
$stmt_prods->execute([$vendor_id]);
$products = $stmt_prods->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Manajemen Produk Toko Anda</h1>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
    <i class="bi bi-plus-circle"></i> Tambah Produk Baru
</button>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th style="width: 10%;">Gambar</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="5" class="text-center">Anda belum menambahkan produk apapun.</td></tr>
                    <?php else: ?>
                        <?php foreach($products as $product): ?>
                        <tr>
                            <td><img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;"></td>
                            <td><?php echo sanitize($product['name']); ?></td>
                            <td>Rp <?php echo number_format($product['price']); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm edit-btn" data-bs-toggle="modal" data-bs-target="#editProductModal"
                                        data-id="<?php echo $product['id']; ?>"
                                        data-name="<?php echo sanitize($product['name']); ?>"
                                        data-description="<?php echo sanitize($product['description']); ?>"
                                        data-price="<?php echo $product['price']; ?>"
                                        data-stock="<?php echo $product['stock']; ?>"
                                        data-categoryid="<?php echo $product['category_id']; ?>">
                                    Edit
                                </button>
                                <a href="manage_products.php?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus produk ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Tambah Produk Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form action="manage_products.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3"><label for="name" class="form-label">Nama Produk</label><input type="text" class="form-control" name="name" required></div>
                    <div class="mb-3"><label for="description" class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="3" required></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="price" class="form-label">Harga (Rp)</label><input type="number" class="form-control" name="price" step="100" required></div>
                        <div class="col-md-6 mb-3"><label for="stock" class="form-label">Stok</label><input type="number" class="form-control" name="stock" required></div>
                    </div>
                    <div class="mb-3"><label for="category_id" class="form-label">Kategori</label><select class="form-select" name="category_id" required><option value="">-- Pilih Kategori --</option><?php foreach ($categories as $category): ?><option value="<?php echo $category['id']; ?>"><?php echo sanitize($category['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="mb-3"><label for="image_url" class="form-label">Foto Produk</label><input class="form-control" type="file" name="image_url"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_product" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form action="manage_products.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="edit-product-id" name="product_id">
                    <div class="mb-3"><label for="edit-name" class="form-label">Nama Produk</label><input type="text" class="form-control" id="edit-name" name="name" required></div>
                    <div class="mb-3"><label for="edit-description" class="form-label">Deskripsi</label><textarea class="form-control" id="edit-description" name="description" rows="3" required></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="edit-price" class="form-label">Harga (Rp)</label><input type="number" class="form-control" id="edit-price" name="price" step="100" required></div>
                        <div class="col-md-6 mb-3"><label for="edit-stock" class="form-label">Stok</label><input type="number" class="form-control" id="edit-stock" name="stock" required></div>
                    </div>
                    <div class="mb-3"><label for="edit-category" class="form-label">Kategori</label><select class="form-select" id="edit-category" name="category_id" required><option value="">-- Pilih Kategori --</option><?php foreach ($categories as $category): ?><option value="<?php echo $category['id']; ?>"><?php echo sanitize($category['name']); ?></option><?php endforeach; ?></select></div>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_product" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var editProductModal = document.getElementById('editProductModal');
    if(editProductModal) {
        editProductModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var description = button.getAttribute('data-description');
            var price = button.getAttribute('data-price');
            var stock = button.getAttribute('data-stock');
            var categoryid = button.getAttribute('data-categoryid');
            
            editProductModal.querySelector('#edit-product-id').value = id;
            editProductModal.querySelector('#edit-name').value = name;
            editProductModal.querySelector('#edit-description').value = description;
            editProductModal.querySelector('#edit-price').value = price;
            editProductModal.querySelector('#edit-stock').value = stock;
            editProductModal.querySelector('#edit-category').value = categoryid;
        });
    }
});
</script>

<?php include __DIR__ . '/includes/toko_footer.php'; ?>