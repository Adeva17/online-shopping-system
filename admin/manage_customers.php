<?php
include 'includes/admin_header.php';
include __DIR__ . '/../includes/database.php';

if (!isAdmin()) { redirect('login.php'); }

if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
    $stmt->execute([$id_to_delete]);
    // Opsional: tambahkan pesan sukses setelah hapus
}

// LANGKAH 1: Perbarui Query untuk mengambil semua kolom (*)
$customers = $pdo->query("SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Pelanggan</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Tanggal Registrasi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?php echo $customer['id']; ?></td>
                        <td><?php echo sanitize($customer['username']); ?></td>
                        <td><?php echo sanitize($customer['email']); ?></td>
                        <td><?php echo date('d M Y', strtotime($customer['created_at'])); ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-info btn-sm view-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#customerDetailModal"
                                    data-username="<?php echo sanitize($customer['username']); ?>"
                                    data-email="<?php echo sanitize($customer['email']); ?>"
                                    data-dob="<?php echo sanitize($customer['date_of_birth']); ?>"
                                    data-gender="<?php echo sanitize($customer['gender']); ?>"
                                    data-address="<?php echo sanitize($customer['address']); ?>"
                                    data-city="<?php echo sanitize($customer['city']); ?>"
                                    data-contact="<?php echo sanitize($customer['contact_no']); ?>"
                                    data-paypal="<?php echo sanitize($customer['paypal_id']); ?>"
                                    data-joined="<?php echo date('d F Y', strtotime($customer['created_at'])); ?>">
                                <i class="bi bi-eye"></i> View
                            </button>

                            <a href="manage_customers.php?delete_id=<?php echo $customer['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pelanggan ini?');">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="customerDetailModal" tabindex="-1" aria-labelledby="customerDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerDetailModalLabel">Detail Pelanggan: <span id="modal-username-title"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <span id="modal-email"></span></p>
                        <p><strong>No. Kontak:</strong> <span id="modal-contact"></span></p>
                        <p><strong>Tanggal Lahir:</strong> <span id="modal-dob"></span></p>
                        <p><strong>Gender:</strong> <span id="modal-gender"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Paypal ID:</strong> <span id="modal-paypal"></span></p>
                        <p><strong>Kota:</strong> <span id="modal-city"></span></p>
                        <p><strong>Tanggal Bergabung:</strong> <span id="modal-joined"></span></p>
                        <p><strong>Alamat:</strong></p>
                        <p id="modal-address" style="white-space: pre-wrap;"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var customerDetailModal = document.getElementById('customerDetailModal');
    customerDetailModal.addEventListener('show.bs.modal', function (event) {
        // Tombol yang di-klik
        var button = event.relatedTarget;

        // Ekstrak data dari atribut data-*
        var username = button.getAttribute('data-username');
        var email = button.getAttribute('data-email');
        var dob = button.getAttribute('data-dob');
        var gender = button.getAttribute('data-gender');
        var address = button.getAttribute('data-address');
        var city = button.getAttribute('data-city');
        var contact = button.getAttribute('data-contact');
        var paypal = button.getAttribute('data-paypal');
        var joined = button.getAttribute('data-joined');

        // Update konten modal
        var modalTitle = customerDetailModal.querySelector('#modal-username-title');
        var modalEmail = customerDetailModal.querySelector('#modal-email');
        var modalDob = customerDetailModal.querySelector('#modal-dob');
        var modalGender = customerDetailModal.querySelector('#modal-gender');
        var modalAddress = customerDetailModal.querySelector('#modal-address');
        var modalCity = customerDetailModal.querySelector('#modal-city');
        var modalContact = customerDetailModal.querySelector('#modal-contact');
        var modalPaypal = customerDetailModal.querySelector('#modal-paypal');
        var modalJoined = customerDetailModal.querySelector('#modal-joined');

        modalTitle.textContent = username;
        modalEmail.textContent = email || '-';
        modalDob.textContent = dob || '-';
        modalGender.textContent = gender ? (gender.charAt(0).toUpperCase() + gender.slice(1)) : '-';
        modalAddress.textContent = address || '-';
        modalCity.textContent = city || '-';
        modalContact.textContent = contact || '-';
        modalPaypal.textContent = paypal || '-';
        modalJoined.textContent = joined || '-';
    });
});
</script>

<?php include 'includes/admin_footer.php'; ?>