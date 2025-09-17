<?php
include 'includes/header.php';
include 'includes/database.php';

// Mengambil data produk
$stmt_prod = $pdo->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC");
$products = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="text-center mb-5">
    <h2>Katalog Produk</h2>
    <p class="lead text-muted">Temukan alat kesehatan terbaik untuk kebutuhan Anda.</p>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    <?php foreach ($products as $product): ?>
    <div class="col">
        <div class="card h-100 shadow-sm product-card">
            <img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" class="card-img-top" alt="<?php echo sanitize($product['name']); ?>">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo sanitize($product['name']); ?></h5>
                <p class="card-text text-muted small flex-grow-1"><?php echo substr(sanitize($product['description']), 0, 50) . '...'; ?></p>
                <p class="card-text fs-5 fw-bold text-primary">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary mt-auto">Lihat Detail</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>