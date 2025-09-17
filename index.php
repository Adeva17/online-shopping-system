<?php
include 'includes/header.php';
include 'includes/database.php';

// Mengambil data kategori untuk ditampilkan
$stmt_cat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

// Mengambil data produk
$stmt_prod = $pdo->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC");
$products = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Katalog Produk</h2>
<p>Selamat datang di sistem belanja online kami. Silakan telusuri produk kami.</p>

<div class="product-container">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo sanitize($product['name']); ?>">
        <h3><?php echo sanitize($product['name']); ?></h3>
        <p>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
        <a href="product_detail.php?id=<?php echo $product['id']; ?>">Lihat Detail</a>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>