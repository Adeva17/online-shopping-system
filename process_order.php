<?php
// FILE INI MELAKUKAN TIGA HAL SECARA BERURUTAN:
// 1. Menyimpan data pesanan ke database.
// 2. Jika berhasil, membuat file PDF laporan.
// 3. Menampilkan halaman hasil (sukses atau gagal) kepada pengguna.

// Memuat semua file yang dibutuhkan di awal
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/vendor/autoload.php'; // Memuat library mPDF dari Composer

// Validasi awal: pastikan user login, request adalah POST, dan keranjang tidak kosong
if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    redirect('index.php');
}

// Inisialisasi variabel untuk hasil proses
$order_id = null;
$error_message = null;

try {
    // --- BAGIAN 1: SIMPAN PESANAN KE DATABASE ---

    $pdo->beginTransaction();

    $user_id = $_SESSION['user_id'];
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Hitung total dari server
    $total = 0;
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt_products = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt_products->execute($product_ids);
    $products = $stmt_products->fetchAll(PDO::FETCH_KEY_PAIR);

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($products[$product_id])) { 
            $total += $products[$product_id] * $quantity; 
        }
    }
    
    // Simpan ke tabel 'orders'
    $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt_order->execute([$user_id, $total, $payment_method, $shipping_address]);
    $order_id = $pdo->lastInsertId();

    // Simpan ke tabel 'order_items'
    $stmt_items = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($products[$product_id])) { 
            $stmt_items->execute([$order_id, $product_id, $quantity, $products[$product_id]]); 
        }
    }
    
    $pdo->commit();
    unset($_SESSION['cart']);

    // --- BAGIAN 2: BUAT FILE PDF ---
    if ($order_id) {
        // Ambil semua data yang dibutuhkan untuk laporan
        $stmt_user_info = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt_user_info->execute([$user_id]);
        $user = $stmt_user_info->fetch(PDO::FETCH_ASSOC);

        $stmt_order_info = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt_order_info->execute([$order_id]);
        $order = $stmt_order_info->fetch(PDO::FETCH_ASSOC);

        $stmt_items_info = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt_items_info->execute([$order_id]);
        $order_items = $stmt_items_info->fetchAll(PDO::FETCH_ASSOC);

        // Render template HTML laporan menjadi string
        ob_start();
        include 'templates/transaction_report.php';
        $html = ob_get_clean();

        // Buat objek mPDF dan tulis HTML ke dalamnya
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);

        // Simpan PDF ke folder 'invoices'
        $pdf_filename = 'invoice-' . $order_id . '-' . time() . '.pdf';
        $mpdf->Output('invoices/' . $pdf_filename, 'F');
    }
    
} catch (Exception $e) {
    $pdo->rollBack();
    $error_message = "Gagal memproses pesanan: " . $e->getMessage();
}

// --- BAGIAN 3: TAMPILKAN HALAMAN HASIL ---
include 'includes/header.php';
?>

<?php if ($error_message): ?>
    
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <i class="bi bi-x-circle-fill text-danger" style="font-size: 5rem;"></i>
                <h1 class="display-4 mt-3">Pesanan Gagal</h1>
                <p class="lead">Mohon maaf, terjadi kesalahan saat kami mencoba memproses pesanan Anda.</p>
                <div class="alert alert-danger mt-3">
                    <strong>Detail Error:</strong> <?php echo $error_message; ?>
                </div>
                <a href="checkout.php" class="btn btn-warning mt-3">Coba Lagi</a>
            </div>
        </div>
    </div>

<?php else: ?>

    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                <h1 class="display-4 mt-3">Pesanan Berhasil!</h1>
                <p class="lead">Terima kasih telah berbelanja. Pesanan Anda dengan ID <strong>#<?php echo $order_id; ?></strong> sedang kami proses.</p>
                
                <p>Laporan transaksi dalam format PDF telah dibuat dan akan segera kami kirimkan ke email Anda.</p>
                
                <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Utama</a>
                <a href="my_account.php" class="btn btn-outline-secondary mt-3">Lihat Riwayat Pesanan</a>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php
include 'includes/footer.php';
?>