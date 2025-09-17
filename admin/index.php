<?php
include 'includes/admin_header.php';
// Cek jika bukan admin, tendang keluar
if (!isAdmin()) {
    redirect('login.php');
}
?>
<h2>Dashboard Administrator</h2>
<p>Selamat datang di area administrasi. Silakan pilih menu di bawah untuk mengelola sistem.</p>

<ul>
    <li><a href="manage_customers.php">Kelola Pelanggan (Manage Customer Database)</a></li>
    <li><a href="manage_categories.php">Kelola Kategori (Add/Remove/Update item Category)</a></li>
    <li><a href="manage_orders.php">Kelola Pesanan (Shipping Order)</a></li>
    <li><a href="manage_shops.php">Persetujuan Toko (Approve/Reject shop Creation Request)</a></li>
    <li><a href="manage_guestbook.php">Kelola Buku Tamu (View/Delete Guest book entries)</a></li>
</ul>

<?php include 'includes/admin_footer.php'; ?>