<?php
include 'includes/header.php';
if (!isLoggedIn()) {
    redirect('login.php');
}
if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Checkout</h2>
                <p class="text-center text-muted">Lengkapi detail pengiriman dan pilih metode pembayaran.</p>
                
                <form action="process_order.php" method="post">
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Alamat Pengiriman Lengkap</label>
                        <textarea class="form-control" id="shipping_address" name="shipping_address" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Metode Pembayaran</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="prepaid" name="payment_method" value="Debit/Credit Card" required>
                            <label class="form-check-label" for="prepaid">Pra-bayar (Debit/Credit Card)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="cod" name="payment_method" value="COD" required>
                            <label class="form-check-label" for="cod">Bayar di Tempat (COD)</label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>