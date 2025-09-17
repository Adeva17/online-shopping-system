<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php'; // Memastikan koneksi $pdo tersedia

// Cek jika bukan admin, tendang keluar
if (!isAdmin()) {
    redirect('login.php');
}

// --- LOGIKA UNTUK MENGAMBIL DATA DINAMIS DARI DATABASE ---

// 1. Query untuk menghitung total pesanan dari tabel 'orders'
$stmt_orders = $pdo->query("SELECT COUNT(*) FROM orders");
$total_orders = $stmt_orders->fetchColumn();

// 2. Query untuk menghitung total pelanggan dari tabel 'users'
$stmt_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
$total_customers = $stmt_customers->fetchColumn();

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-box-seam"></i> Pesanan Masuk</h5>
                
                <p class="card-text fs-2"><?php echo $total_orders; ?></p>
                
                <a href="manage_orders.php" class="text-white">Lihat detail &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Total Pelanggan</h5>
                
                <p class="card-text fs-2"><?php echo $total_customers; ?></p>

                <a href="manage_customers.php" class="text-white">Lihat detail &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>