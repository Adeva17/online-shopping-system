<?php
include 'includes/header.php';
include 'includes/database.php';

// --- LOGIKA BARU: Mengambil data kategori untuk sidebar ---
$stmt_cat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

// --- LOGIKA BARU: Filter produk berdasarkan kategori yang dipilih ---
$sql_products = "SELECT * FROM products WHERE stock > 0";
$params = [];
$category_name = "Semua Produk"; // Judul default

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category_id = filter_var($_GET['category'], FILTER_VALIDATE_INT);
    if ($category_id) {
        $sql_products .= " AND category_id = ?";
        $params[] = $category_id;
        
        // Ambil nama kategori untuk ditampilkan sebagai judul
        $stmt_cat_name = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt_cat_name->execute([$category_id]);
        $category_info = $stmt_cat_name->fetch();
        if ($category_info) {
            $category_name = $category_info['name'];
        }
    }
}
$sql_products .= " ORDER BY name ASC";

// Mengambil data produk sesuai kondisi (semua atau terfilter)
$stmt_prod = $pdo->prepare($sql_products);
$stmt_prod->execute($params);
$products = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h2 class="mb-0"><?php echo sanitize($category_name); ?></h2>
            <span class="text-muted"><?php echo count($products); ?> Produk ditemukan</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="alert alert-warning">Tidak ada produk yang ditemukan dalam kategori ini.</div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm product-card">
                        <img src="<?php echo BASE_URL . 'assets/images/' . ($product['image_url'] ?? 'default.jpg'); ?>" class="card-img-top" alt="<?php echo sanitize($product['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title flex-grow-1"><?php echo sanitize($product['name']); ?></h5>
                            <p class="card-text fs-5 fw-bold text-primary">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between">
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                            
                            <form action="cart.php" method="post" class="d-inline">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" name="add_to_cart" class="btn btn-sm btn-primary">Buy</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Product Category</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="<?php echo BASE_URL; ?>index.php" class="list-group-item list-group-item-action <?php if(!isset($_GET['category'])) echo 'active'; ?>">
                    Semua Kategori
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="?category=<?php echo $category['id']; ?>" 
                       class="list-group-item list-group-item-action <?php if(isset($_GET['category']) && $_GET['category'] == $category['id']) echo 'active'; ?>">
                        <?php echo sanitize($category['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>