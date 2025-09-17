<?php
include 'includes/database.php';
include 'includes/functions.php';

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];
$shipping_address = sanitize($_POST['shipping_address']);
$payment_method = sanitize($_POST['payment_method']);

try {
    $pdo->beginTransaction();

    // Hitung total belanja
    $total = 0;
    $product_ids = array_keys($_SESSION['cart']);
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN (" . implode(',', $product_ids) . ")");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $total += $products[$product_id] * $quantity;
    }

    // 1. Masukkan ke tabel orders
    $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, shipping_address) VALUES (?, ?, ?, ?)");
    $stmt_order->execute([$user_id, $total, $payment_method, $shipping_address]);
    $order_id = $pdo->lastInsertId();

    // 2. Masukkan ke tabel order_items
    $stmt_items = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt_items->execute([$order_id, $product_id, $quantity, $products[$product_id]]);
    }

    $pdo->commit();

    // Kosongkan keranjang
    unset($_SESSION['cart']);

    // TODO: Implement PDF Generation (SRS 2.3)
    // Di sini Anda perlu menggunakan library seperti FPDF atau TCPDF
    // untuk membuat laporan PDF dan mengirimkannya via email.
    // Contoh: generate_pdf_report($order_id); send_email_report($user_id, $order_id);

    echo "<h1>Pesanan Berhasil!</h1>";
    echo "<p>Terima kasih telah berbelanja. Pesanan Anda dengan ID #{$order_id} sedang diproses.</p>";
    echo "<a href='index.php'>Kembali ke Home</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error: Gagal memproses pesanan. " . $e->getMessage());
}
?>