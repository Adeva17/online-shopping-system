<?php
// FILE INI MEMILIKI DUA BAGIAN:
// 1. LOGIKA PHP: Untuk memvalidasi dan menyimpan pesanan ke database.
// 2. TAMPILAN HTML: Untuk menampilkan halaman "Berhasil" atau "Gagal" setelah logika selesai.

// Mulai sesi dan muat file-file yang dibutuhkan untuk logika
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// --- BAGIAN 1: LOGIKA PHP ---

// Validasi awal: pastikan user login, request adalah POST, dan keranjang tidak kosong
if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    redirect('index.php');
}

// Inisialisasi variabel untuk tampilan
$order_id = null;
$error_message = null;

try {
    // Ambil data dari form checkout
    $user_id = $_SESSION['user_id'];
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);

    // Mulai transaksi database untuk memastikan semua query berhasil atau tidak sama sekali
    $pdo->beginTransaction();

    // Hitung total belanja dari server, bukan dari form (lebih aman)
    $total = 0;
    $product_ids = array_keys($_SESSION['cart']);
    
    // Siapkan placeholder untuk query IN (...) agar aman dari SQL Injection
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Fetch menjadi array [id => price]

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($products[$product_id])) {
            $total += $products[$product_id] * $quantity;
        }
    }

    // 1. Simpan data pesanan utama ke tabel 'orders'
    $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt_order->execute([$user_id, $total, $payment_method, $shipping_address]);
    $order_id = $pdo->lastInsertId(); // Dapatkan ID pesanan yang baru saja dibuat

    // 2. Simpan setiap item di keranjang ke tabel 'order_items'
    $stmt_items = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($products[$product_id])) {
            $stmt_items->execute([$order_id, $product_id, $quantity, $products[$product_id]]);
        }
    }

    // Jika semua query berhasil, konfirmasi transaksi
    $pdo->commit();

    // Hapus keranjang belanja dari sesi setelah pesanan berhasil
    unset($_SESSION['cart']);

    // TODO: Implementasi logika pengiriman email dan pembuatan PDF bisa diletakkan di sini.

} catch (Exception $e) {
    // Jika terjadi error di salah satu query, batalkan semua transaksi
    $pdo->rollBack();
    // Simpan pesan error untuk ditampilkan ke pengguna
    $error_message = "Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi. Error: " . $e->getMessage();
}

// --- BAGIAN 2: TAMPILAN HTML ---

// Sekarang kita muat header untuk mulai menampilkan halaman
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
                <p>Laporan transaksi akan segera dikirimkan ke email Anda.</p>
                <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Utama</a>
                <a href="my_account.php" class="btn btn-outline-secondary mt-3">Lihat Riwayat Pesanan</a>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php
// Terakhir, kita muat footer untuk menutup halaman
include 'includes/footer.php';
?>