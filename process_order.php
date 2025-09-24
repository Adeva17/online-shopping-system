<?php
// Memuat semua file konfigurasi dan library yang dibutuhkan di awal
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';
require_once __DIR__ . '/vendor/autoload.php'; // Memuat semua library dari Composer

// Deklarasikan class PHPMailer yang akan digunakan di file ini
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Keamanan: Pastikan user login, request adalah POST, dan keranjang tidak kosong
if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    redirect('index.php');
}

// Inisialisasi variabel untuk hasil proses
$order_id = null;
$error_message = null;
$pdf_path = null;
$user = null;

try {
    // --- BAGIAN 1: PROSES PESANAN & DATABASE ---
    $pdo->beginTransaction();

    $user_id = $_SESSION['user_id'];
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Ambil data produk dari DB untuk validasi harga dan stok server-side
    $total = 0;
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt_products = $pdo->prepare("SELECT id, price, stock, name FROM products WHERE id IN ($placeholders)");
    $stmt_products->execute($product_ids);
    $products_from_db = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
    
    $products = [];
    foreach($products_from_db as $p) {
        $products[$p['id']] = $p;
    }

    // Pengecekan Stok sebelum melakukan proses apapun
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (!isset($products[$product_id]) || $products[$product_id]['stock'] < $quantity) {
            throw new Exception("Mohon maaf, stok untuk produk '" . ($products[$product_id]['name'] ?? 'N/A') . "' tidak mencukupi.");
        }
        $total += $products[$product_id]['price'] * $quantity;
    }

    // 1. Simpan data pesanan utama ke tabel 'orders'
    $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt_order->execute([$user_id, $total, $payment_method, $shipping_address]);
    $order_id = $pdo->lastInsertId();

    // 2. Simpan setiap item di keranjang ke 'order_items' dan kurangi stok
    $stmt_items = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt_items->execute([$order_id, $product_id, $quantity, $products[$product_id]['price']]);
        $stmt_stock->execute([$quantity, $product_id]);
    }
    
    $pdo->commit();
    unset($_SESSION['cart']);

    // --- BAGIAN 2: BUAT FILE PDF ---
    if ($order_id) {
        $stmt_user_info = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt_user_info->execute([$user_id]);
        $user = $stmt_user_info->fetch(PDO::FETCH_ASSOC);

        $stmt_order_info = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt_order_info->execute([$order_id]);
        $order = $stmt_order_info->fetch(PDO::FETCH_ASSOC);

        $stmt_items_info = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt_items_info->execute([$order_id]);
        $order_items = $stmt_items_info->fetchAll(PDO::FETCH_ASSOC);

        ob_start();
        include 'templates/transaction_report.php';
        $html = ob_get_clean();

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);

        $pdf_filename = 'invoice-' . $order_id . '-' . time() . '.pdf';
        $pdf_path = 'invoices/' . $pdf_filename;
        $mpdf->Output($pdf_path, 'F');
    }
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $error_message = $e->getMessage();
}

// --- BAGIAN 3: KIRIM EMAIL ---
if (!$error_message && $order_id && isset($user)) {
    $mail = new PHPMailer(true);
    try {
        // Konfigurasi Server (SMTP Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tifaweb27@gmail.com';     // GANTI DENGAN EMAIL ANDA
        $mail->Password   = 'ecov cvbz dwgv hmgn';     // GANTI DENGAN 16 KARAKTER APP PASSWORD ANDA
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Penerima & Pengirim
        $mail->setFrom('email.anda@gmail.com', 'Toko Alat Kesehatan');
        $mail->addAddress($user['email'], $user['username']);

        // Lampiran
        $mail->addAttachment($pdf_path);

        // Konten Email
        $mail->isHTML(true);
        $mail->Subject = 'Laporan Transaksi untuk Pesanan #' . $order_id;
        $mail->Body    = 'Halo ' . sanitize($user['username']) . ',<br><br>Terima kasih telah berbelanja. Terlampir adalah laporan transaksi untuk pesanan Anda.';

        $mail->send();

    } catch (Exception $e) {
        // Jika HANYA email yang gagal, jangan tampilkan error fatal ke user, cukup catat di log server.
        error_log("Email tidak dapat dikirim untuk order #" . $order_id . ". Mailer Error: {$mail->ErrorInfo}");
    }
}

// --- BAGIAN 4: TAMPILKAN HALAMAN HASIL PADA PENGGUNA ---
include 'includes/header.php';
?>

<?php if ($error_message): ?>
    
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <i class="bi bi-x-circle-fill text-danger" style="font-size: 5rem;"></i>
                <h1 class="display-4 mt-3">Pesanan Gagal</h1>
                <p class="lead">Mohon maaf, terjadi kesalahan.</p>
                <div class="alert alert-danger mt-3"><strong>Pesan:</strong> <?php echo $error_message; ?></div>
                <a href="cart.php" class="btn btn-warning mt-3">Kembali ke Keranjang</a>
            </div>
        </div>
    </div>

<?php else: ?>

    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                <h1 class="display-4 mt-3">Pesanan Berhasil!</h1>
                <p class="lead">Terima kasih. Pesanan Anda dengan ID <strong>#<?php echo $order_id; ?></strong> sedang kami proses.</p>
                <p>Laporan transaksi telah dikirimkan ke email Anda.</p>
                <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Utama</a>
                <a href="my_account.php" class="btn btn-outline-secondary mt-3">Lihat Riwayat Pesanan</a>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php
include 'includes/footer.php';
?>