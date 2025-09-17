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
<h2>Keranjang Belanja Anda</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Keranjang Anda kosong.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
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
                <td><?php echo $quantity; ?></td>
                <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                <td><a href="cart.php?remove=<?php echo $product['id']; ?>">Hapus</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <h3>Total Belanja: Rp <?php echo number_format($total, 0, ',', '.'); ?></h3>
    <a href="checkout.php" class="button">Lanjutkan ke Pembayaran</a>
<?php endif; ?>


<?php include 'includes/footer.php'; ?>