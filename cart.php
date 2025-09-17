<?php
include 'includes/header.php';
include 'includes/database.php';

// Logika untuk menambah, menghapus, atau mengupdate item dari keranjang
// Untuk sementara, kita simpan keranjang di session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah item ke keranjang
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    // Jika produk sudah ada, tambahkan quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    redirect('cart.php');
}

// Hapus item dari keranjang
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    redirect('cart.php');
}

?>
<h2><i class="bi bi-cart3"></i> Keranjang Belanja Anda</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info mt-4">Keranjang Anda masih kosong. Yuk, mulai belanja!</div>
<?php else: ?>
    <div class="table-responsive mt-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $total = 0;
                    $product_ids = array_keys($_SESSION['cart']);
                    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN (" . implode(',', $product_ids) . ")");
                    $stmt->execute();
                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($products as $product) {
                        $quantity = $_SESSION['cart'][$product['id']];
                        $subtotal = $product['price'] * $quantity;
                        $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo sanitize($product['name']); ?></td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?php echo $quantity; ?></td>
                    <td class="text-end">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    <td class="text-center">
                        <a href="cart.php?remove=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end border-0"><h4>Total:</h4></td>
                    <td class="text-end border-0"><h4>Rp <?php echo number_format($total, 0, ',', '.'); ?></h4></td>
                    <td class="border-0"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="d-flex justify-content-end mt-4">
        <a href="checkout.php" class="btn btn-success btn-lg">
            Lanjutkan ke Pembayaran <i class="bi bi-arrow-right"></i>
        </a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>