<?php
include 'includes/admin_header.php';
// Cek jika bukan admin, tendang keluar
if (!isAdmin()) {
    redirect('login.php');
}
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-box-seam"></i> Pesanan Masuk</h5>
                <p class="card-text fs-2">15</p>
                <a href="manage_orders.php" class="text-white">Lihat detail &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Total Pelanggan</h5>
                <p class="card-text fs-2">120</p>
                <a href="manage_customers.php" class="text-white">Lihat detail &rarr;</a>
            </div>
        </div>
    </div>
</div>


<?php include 'includes/admin_footer.php'; ?>