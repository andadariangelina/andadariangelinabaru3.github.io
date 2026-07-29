<?php
session_start();
include "koneksi.php";

// 1. Ambil data pasca pembayaran dari form POST atau fallback SESSION untuk auto-refresh
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_transaksi = isset($_POST['id_transaksi']) ? intval($_POST['id_transaksi']) : 0;
    $metode_bayar = isset($_POST['metode_bayar']) ? $_POST['metode_bayar'] : '';
    
    $_SESSION['last_id_transaksi'] = $id_transaksi;
    $_SESSION['last_metode_bayar'] = $metode_bayar;
} else {
    $id_transaksi = isset($_SESSION['last_id_transaksi']) ? intval($_SESSION['last_id_transaksi']) : 0;
    $metode_bayar = isset($_SESSION['last_metode_bayar']) ? $_SESSION['last_metode_bayar'] : '';
}

if ($id_transaksi == 0) {
    echo "<script>alert('Transaksi tidak valid!'); window.location='form_sewa.php';</script>";
    exit();
}

// 2. Update status transaksi di database menjadi Lunas
$update = mysqli_query($conn, "UPDATE penyewaan SET 
    status_pembayaran = 'Lunas', 
    metode_pembayaran = '$metode_bayar' 
    WHERE id_sewa = '$id_transaksi'");

// 3. Ambil data sewa terbaru untuk diolah menjadi QR Code pembuka loker
$query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE id_sewa = '$id_transaksi'");
$data = mysqli_fetch_array($query);

if (!$data) {
    echo "<script>alert('Data sewa tidak ditemukan!'); window.location='form_sewa.php';</script>";
    exit();
}

$nomor_loker = $data['nomor_locker'];
// Base kode akses tanpa timestamp (timestamp akan ditambahkan via JS agar dinamis)
$kode_akses_base = "OPEN_LOCKER_" . $nomor_loker . "_" . $id_transaksi; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Sukses - Kode Akses Loker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .success-box {
            background-color: #ffffff;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            box-sizing: border-box;
            text-align: center;
        }
        .status-badge {
            background-color: #00AA13;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        .qr-area {
            background: #f7fafc;
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #edf2f7;
            margin: 20px 0;
        }
        .timer {
            font-size: 18px;
            font-weight: 600;
            color: #e53e3e;
            margin-top: 10px;
        }
        #qr-image {
            width: 200px;
            height: 200px;
            margin: 10px auto;
            display: block;
        }
    </style>
</head>
<body>

<div class="success-box">
    <div class="status-badge">✓ PEMBAYARAN BERHASIL</div>
    <h2>Terima Kasih!</h2>
    <p style="color: #718096; font-size: 14px;">Pembayaran menggunakan <strong><?= htmlspecialchars($metode_bayar); ?></strong> telah diterima.</p>
    
    <div class="qr-area">
        <p style="margin: 0 0 10px 0; font-weight: 600; color: #2d3748;">QR Code Akses Loker <?= htmlspecialchars($nomor_loker); ?></p>
        
        <!-- QR Code awal -->
        <img id="qr-image" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($kode_akses_base . '_' . time()); ?>" alt="QR Loker">
        
        <p style="font-size: 12px; color: #a0aec0; margin: 10px 0 0 0;">Arahkan QR ini ke kamera scanner loker Anda.</p>
        
        <div class="timer">QR Berubah Dalam: <span id="countdown">60</span>s</div>
    </div>

    <a href="index.php" style="text-decoration: none; color: #118EEA; font-size: 14px; font-weight: 600;">Kembali ke Beranda</a>
</div>

<script>
    var timeleft = 60;
    var countdownElement = document.getElementById("countdown");
    var qrImage = document.getElementById("qr-image");
    var baseData = "<?= urlencode($kode_akses_base); ?>";

    setInterval(function(){
        timeleft -= 1;
        if(timeleft < 0){
            timeleft = 60;
            // Update URL gambar secara paksa dengan timestamp dan angka acak agar browser tidak pakai cache
            var newTimestamp = Math.floor(Date.now() / 1000);
            qrImage.src = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" + baseData + "_" + newTimestamp + "&rand=" + Math.random();
        }
        countdownElement.innerHTML = timeleft;
    }, 1000);
</script>

</body>
</html>