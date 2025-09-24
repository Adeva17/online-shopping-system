<?php
include 'includes/header.php';
include 'includes/database.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi retype password
    if ($_POST['password'] !== $_POST['retype_password']) {
        $error_message = "Password dan Retype Password tidak cocok!";
    } else {
        // Ambil dan sanitasi semua data dari form
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $date_of_birth = !empty($_POST['date_of_birth']) ? sanitize($_POST['date_of_birth']) : null;
        $gender = isset($_POST['gender']) ? sanitize($_POST['gender']) : null;
        $address = sanitize($_POST['address']);
        $city = sanitize($_POST['city']);
        $contact_no = sanitize($_POST['contact_no']);
        $paypal_id = sanitize($_POST['paypal_id']);
        
        $is_vendor = isset($_POST['is_vendor']);

        // Gunakan transaksi untuk memastikan data user dan vendor konsisten
        $pdo->beginTransaction();
        try {
            // 1. Siapkan dan simpan data ke tabel 'users'
            $sql = "INSERT INTO users 
                        (username, email, password, date_of_birth, gender, address, city, contact_no, paypal_id, role) 
                    VALUES 
                        (?, ?, ?, ?, ?, ?, ?, ?, ?, 'customer')";
            
            $stmt_user = $pdo->prepare($sql);
            
            $stmt_user->execute([
                $username, 
                $email, 
                $password, 
                $date_of_birth, 
                $gender, 
                $address, 
                $city, 
                $contact_no, 
                $paypal_id
            ]);
            
            $user_id = $pdo->lastInsertId();

            // 2. Jika dia mendaftar sebagai vendor, simpan juga ke tabel 'vendors'
            if ($is_vendor && $user_id) {
                $shop_name = sanitize($_POST['shop_name']);
                $shop_description = sanitize($_POST['shop_description']);
                $stmt_vendor = $pdo->prepare("INSERT INTO vendors (user_id, shop_name, shop_description) VALUES (?, ?, ?)");
                $stmt_vendor->execute([$user_id, $shop_name, $shop_description]);
            }

            // Jika semua berhasil, konfirmasi transaksi
            $pdo->commit();

            // Siapkan pesan sukses
            $success_message = "Registrasi berhasil! Silakan <a href='login.php' class='alert-link'>login</a>.";
            if ($is_vendor) {
                $success_message .= " Permintaan pembukaan toko Anda akan segera kami tinjau.";
            }

        } catch (PDOException $e) {
            // Jika ada error, batalkan semua
            $pdo->rollBack();
            if ($e->errorInfo[1] == 1062) {
                $error_message = "Error: Email atau Username sudah terdaftar.";
            } else {
                $error_message = "Error: Gagal mendaftar. Silakan coba lagi. " . $e->getMessage();
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Form Registrasi</h2>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <form action="register.php" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username:</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">E-mail:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="retype_password" class="form-label">Retype-Password:</label>
                            <input type="password" class="form-control" id="retype_password" name="retype_password" required>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of birth:</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">Gender:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                <label class="form-check-label" for="male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                <label class="form-check-label" for="female">Female</label>
                            </div>
                        </div>
                    </div>
                     <div class="mb-3">
                        <label for="address" class="form-label">Address:</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City:</label>
                            <select class="form-select" id="city" name="city">
                                <option value="">-- Pilih Kota --</option>
                                <option value="Jakarta">Jakarta</option>
                                <option value="Surabaya">Surabaya</option>
                                <option value="Bandung">Bandung</option>
                                <option value="Ahmedabad">Ahmedabad</option>
                            </select>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="contact_no" class="form-label">Contact no:</label>
                            <input type="text" class="form-control" id="contact_no" name="contact_no">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="paypal_id" class="form-label">Pay-pal id:</label>
                        <input type="text" class="form-control" id="paypal_id" name="paypal_id">
                    </div>

                    <hr>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_vendor" value="1" id="is_vendor_checkbox">
                        <label class="form-check-label fw-bold" for="is_vendor_checkbox">
                            Saya ingin mendaftar sebagai Vendor/Toko
                        </label>
                    </div>

                    <div id="vendor_fields" style="display: none;">
                        <div class="mb-3">
                            <label for="shop_name" class="form-label">Nama Toko:</label>
                            <input type="text" class="form-control" id="shop_name" name="shop_name">
                        </div>
                        <div class="mb-3">
                            <label for="shop_description" class="form-label">Deskripsi Singkat Toko:</label>
                            <textarea class="form-control" id="shop_description" name="shop_description" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('is_vendor_checkbox').addEventListener('change', function() {
    var vendorFields = document.getElementById('vendor_fields');
    var shopNameInput = document.getElementById('shop_name');
    if (this.checked) {
        vendorFields.style.display = 'block';
        shopNameInput.required = true;
    } else {
        vendorFields.style.display = 'none';
        shopNameInput.required = false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>