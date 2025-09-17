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

<div class="product-detail">
    <img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo sanitize($product['name']); ?>">
    <div class="product-info">
        <h2><?php echo sanitize($product['name']); ?></h2>
        <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
        <p><strong>Stok:</strong> <?php echo $product['stock']; ?></p>
        <p><strong>Deskripsi:</strong><br><?php echo nl2br(sanitize($product['description'])); ?></p>
        
        <?php if ($product['stock'] > 0): ?>
            <form action="cart.php" method="post">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <label for="quantity">Jumlah:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                <button type="submit" name="add_to_cart">Tambah ke Keranjang</button>
            </form>
        <?php else: ?>
            <p class="out-of-stock">Stok Habis</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>