<?php
session_start(); // Wajib ada untuk mengambil data total_bayar
// Mengambil total biaya dari session, jika tidak ada maka 0
$total_bayar = isset($_SESSION['total_bayar']) ? $_SESSION['total_bayar'] : 0;

$id_sewa = isset($_POST['id_sewa']) ? $_POST['id_sewa'] : '';
$bank = isset($_POST['bank']) ? $_POST['bank'] : 'BCA';

$no_rek = ($bank == "BCA") ? "1234-567-890" : (($bank == "MANDIRI") ? "900-00-12345" : "0021-01-000123");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Bank</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f4f4; padding: 20px; text-align: center; }
        .box { background: white; padding: 30px; border-radius: 20px; max-width: 400px; margin: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .rek { font-size: 24px; font-weight: bold; color: #8B0000; margin: 10px 0; display: block; }
        .nominal { font-size: 20px; font-weight: 600; color: #2c3e50; margin: 15px 0; }
        .btn-konfirmasi { display: block; background: #28a745; color: white; text-decoration: none; padding: 15px; border-radius: 25px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Transfer ke <?= htmlspecialchars($bank); ?></h3>
        
        <p>Total yang harus dibayar:</p>
        <div class="nominal">Rp <?= number_format($total_bayar, 0, ',', '.'); ?></div>
        
        <p>Silakan transfer tepat ke nomor rekening:</p>
        <span class="rek"><?= htmlspecialchars($no_rek); ?></span>
        
        <p style="font-size: 13px; color: #666;">Simpan bukti transfer Anda jika diperlukan.</p>
        
        <a href="barcode_view.php?id=<?= htmlspecialchars($id_sewa); ?>" class="btn-konfirmasi">SAYA SUDAH BAYAR</a>
    </div>
</body>
</html>