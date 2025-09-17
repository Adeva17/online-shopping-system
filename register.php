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
        $date_of_birth = sanitize($_POST['date_of_birth']);
        $gender = sanitize($_POST['gender']);
        $address = sanitize($_POST['address']);
        $city = sanitize($_POST['city']);
        $contact_no = sanitize($_POST['contact_no']);
        $paypal_id = sanitize($_POST['paypal_id']);

        try {
            // Siapkan query INSERT dengan semua kolom baru
            $sql = "INSERT INTO users (username, email, password, date_of_birth, gender, address, city, contact_no, paypal_id, role) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'customer')";
            
            $stmt = $pdo->prepare($sql);
            
            // Eksekusi query dengan semua variabel baru
            $stmt->execute([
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
            
            $success_message = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";

        } catch (PDOException $e) {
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
                                <option value="Lainnya">Lainnya</option> </select>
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
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>