<?php
include 'includes/header.php';
include 'includes/database.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<p>Produk tidak ditemukan.</p>";
    include 'includes/footer.php';
    exit();
}
?>

<div class="card shadow-sm p-4">
    <div class="row g-5">
        <div class="col-md-6">
            <img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" class="img-fluid rounded" alt="<?php echo sanitize($product['name']); ?>">
        </div>
        <div class="col-md-6">
            <h2><?php echo sanitize($product['name']); ?></h2>
            <p class="fs-4 fw-bold text-primary mb-3">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
            
            <p class="text-muted"><strong>Stok:</strong> <?php echo $product['stock']; ?></p>
            
            <h5 class="mt-4">Deskripsi Produk</h5>
            <p><?php echo nl2br(sanitize($product['description'])); ?></p>
            
            <?php if ($product['stock'] > 0): ?>
                <form action="cart.php" method="post" class="mt-4">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="input-group" style="max-width: 200px;">
                        <label for="quantity" class="input-group-text">Jumlah:</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-primary mt-3 px-4">
                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-warning mt-4">Stok produk habis.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>