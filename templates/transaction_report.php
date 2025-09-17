<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi #<?php echo $order['id']; ?></title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .container { width: 100%; margin: 0 auto; }
        .header, .footer { text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 0; font-size: 14px; }
        .details { margin-top: 30px; margin-bottom: 30px; }
        .details table { width: 100%; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th, .items-table td { border: 1px solid #ccc; padding: 8px; }
        .items-table th { background-color: #f2f2f2; text-align: left;}
        .text-right { text-align: right; }
        .total-section { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Toko Alat Kesehatan</h1>
            <p>Laporan Belanja Anda</p>
        </div>
        <hr>
        <div class="details">
            <table>
                <tr>
                    <td style="width: 50%; vertical-align: top;">
                        <strong>User ID:</strong> <?php echo sanitize($user['id']); ?><br>
                        <strong>Nama:</strong> <?php echo sanitize($user['username']); ?><br>
                        <strong>Alamat:</strong> <?php echo nl2br(sanitize($order['shipping_address'])); ?><br>
                        <strong>No HP:</strong> <?php echo sanitize($user['contact_no'] ?? '-'); ?>
                    </td>
                    <td style="width: 50%; vertical-align: top;">
                        <strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($order['created_at'])); ?><br>
                        <strong>ID Paypal:</strong> <?php echo sanitize($user['paypal_id'] ?? '-'); ?><br>
                        <strong>Nama Bank:</strong> - <br>
                        <strong>Cara Bayar:</strong> <?php echo sanitize($order['payment_method']); ?>
                    </td>
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th>Nama Produk</th>
                    <th style="width: 10%;" class="text-right">Jumlah</th>
                    <th style="width: 25%;" class="text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor = 1;
                $subtotal = 0;
                foreach ($order_items as $item): 
                    $total_harga_item = $item['price'] * $item['quantity'];
                    $subtotal += $total_harga_item;
                ?>
                <tr>
                    <td><?php echo $nomor++; ?></td>
                    <td><?php echo sanitize($item['name']); ?></td>
                    <td class="text-right"><?php echo $item['quantity']; ?></td>
                    <td class="text-right">Rp. <?php echo number_format($total_harga_item, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section text-right">
            <h3>Total belanja: Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></h3>
            </div>

        <div class="footer" style="margin-top: 50px;">
            <p>Terima kasih telah berbelanja!</p>
            <br><br><br>
            <p><strong>(TANDATANGAN TOKO)</strong></p>
        </div>
    </div>
</body>
</html>