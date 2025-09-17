<?php
include 'includes/header.php';
if (!isLoggedIn()) {
    redirect('login.php');
}
if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}
?>

<h2>Checkout</h2>
<p>Silakan lengkapi detail pengiriman dan pilih metode pembayaran.</p>

<form action="process_order.php" method="post">
    <label for="shipping_address">Alamat Pengiriman Lengkap:</label>
    <textarea id="shipping_address" name="shipping_address" rows="4" required></textarea>
    <br>
    
    <label>Metode Pembayaran:</label>
    <div>
        <input type="radio" id="prepaid" name="payment_method" value="Debit/Credit Card" required>
        <label for="prepaid">Pra-bayar (Debit/Credit Card)</label>
    </div>
    <div>
        <input type="radio" id="cod" name="payment_method" value="COD" required>
        <label for="cod">Bayar di Tempat (COD)</label>
    </div>
    <br>

    <button type="submit">Buat Pesanan</button>
</form>

<?php include 'includes/footer.php'; ?>