<?php
include 'includes/header.php';
if (!isLoggedIn()) {
    redirect('login.php'); // Hanya customer yang bisa memberi feedback
}

// Logika untuk menyimpan feedback akan ditambahkan di sini
// Biasanya feedback terkait dengan produk atau pesanan tertentu.
// Untuk saat ini, kita buat form sederhana.
?>

<h2>Berikan Feedback</h2>
<p>Kami sangat menghargai masukan Anda untuk meningkatkan layanan kami.</p>

<form action="feedback.php" method="post">
    <label for="subject">Subjek:</label>
    <input type="text" id="subject" name="subject" required>
    <br>
    <label for="message">Pesan Feedback:</label>
    <textarea id="message" name="message" rows="6" required></textarea>
    <br>
    <button type="submit">Kirim Feedback</button>
</form>

<?php include 'includes/footer.php'; ?>