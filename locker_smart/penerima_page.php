<?php
session_start();
include "koneksi.php";

$pesan = "";
$berhasil = false;
$data_sewa = null;

if (isset($_POST['verifikasi_penerima'])) {
    $nomor_locker    = trim($_POST['nomor_locker']);
    $kode_verifikasi = trim($_POST['kode_verifikasi']);
    
    $clean_num = preg_replace('/[^0-9]/', '', $nomor_locker);
    $format_L  = 'L' . str_pad($clean_num, 2, '0', STR_PAD_LEFT); 
    $format_num = $clean_num; 

    $sql = "SELECT p.*, r.id_transaksi, r.lokasi, r.waktu_mulai, r.waktu_selesai, r.durasi 
            FROM penyewaan p 
            JOIN riwayat_transaksi r ON p.id_sewa = r.id_sewa 
            WHERE (p.nomor_locker = '$format_L' OR p.nomor_locker = '$format_num' OR p.nomor_locker = '$nomor_locker') 
            AND p.password_loker = '$kode_verifikasi'";
            
    $query = mysqli_query($conn, $sql);

    if (!$query) {
        $pesan = "Error SQL: " . mysqli_error($conn);
    } else {
        if (mysqli_num_rows($query) > 0) {
            $data_sewa = mysqli_fetch_assoc($query);
            $id_sewa = $data_sewa['id_sewa'];
            $found_locker = $data_sewa['nomor_locker'];

            // 1. Update status locker jadi 'kosong' & LED 'hijau'
            mysqli_query($conn, "UPDATE locker SET status = 'kosong', led_status = 'hijau' WHERE locker_id = '$found_locker'");

            // 2. Catat waktu diambil
            date_default_timezone_set('Asia/Makassar');
            $waktu_diambil = date('Y-m-d H:i:s');
            mysqli_query($conn, "UPDATE riwayat_transaksi SET waktu_diambil = '$waktu_diambil' WHERE id_sewa = '$id_sewa'");

            // Token untuk QR Code
            $token_qr = "LOKER-" . $found_locker . "-" . $data_sewa['id_transaksi'] . "-" . rand(100,999);

            $berhasil = true;
            $pesan = "Verifikasi Berhasil! Silakan scan QR Code di bawah untuk membuka loker " . $found_locker;
        } else {
            $pesan = "Nomor Unit Loker atau Kode Verifikasi Email salah! Silakan periksa kembali.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Paket - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <!-- Library untuk generate QR Code (QRCode.js) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            box-sizing: border-box;
            overflow-x: hidden;
        }
        .form-container {
            width: 100%;
            max-width: 450px;
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            box-sizing: border-box;
            border: 1px solid #edf2f7;
        }
        h2 {
            text-align: center;
            color: #8B0000;
            margin-bottom: 5px;
            font-weight: 700;
            font-size: 22px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .alert-box {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 13px;
        }
        input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus {
            border-color: #8B0000;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }
        .btn-action {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background-color: #8B0000;
            color: white;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-action:hover {
            background-color: #5e0000;
        }
        .qrcode-section {
            text-align: center;
            background: #f8fafc;
            padding: 15px;
            border-radius: 15px;
            border: 1px dashed #cbd5e0;
            margin-top: 10px;
        }
        #qrcode {
            display: flex;
            justify-content: center;
            margin: 10px 0;
        }
        #qrcode img {
            width: 130px !important;
            height: 130px !important;
        }
        .badge-loker {
            display: inline-block;
            background: #8B0000;
            color: white;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .btn-back {
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 12px;
            background-color: #4a5568;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            margin-top: 12px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background-color: #2d3748;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Ambil Paket Loker</h2>
    <div class="subtitle">Masukkan nomor unit loker dan kode verifikasi dari email Anda</div>

    <?php if ($pesan != ""): ?>
        <div class="alert-box <?= $berhasil ? 'alert-success' : 'alert-danger'; ?>">
            <?= $pesan; ?>
        </div>
    <?php endif; ?>

    <?php if (!$berhasil): ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nomor Unit Loker (Contoh: L01 atau 1)</label>
                <input type="text" name="nomor_locker" placeholder="Masukkan nomor loker" required>
            </div>

            <div class="form-group">
                <label>Kode Verifikasi (Diterima via Email)</label>
                <input type="password" name="kode_verifikasi" placeholder="Masukkan kode verifikasi rahasia" required>
            </div>

            <button type="submit" name="verifikasi_penerima" class="btn-action">VERIFIKASI & AMBIL PAKET</button>
        </form>
    <?php else: ?>
        <div class="qrcode-section">
            <div class="badge-loker">Loker Unit: <?= $data_sewa['nomor_locker']; ?></div>
            <p style="font-size: 12px; color: #4a5568; margin-bottom: 2px; font-weight: 600;">QR Code Akses Pengambilan:</p>
            
            <div id="qrcode"></div>

            <p style="font-size: 11px; color: #718096; margin-top: 2px;">Token: <strong><?= $token_qr; ?></strong></p>
        </div>

        <script>
            new QRCode(document.getElementById("qrcode"), {
                text: "<?= $token_qr; ?>",
                width: 130,
                height: 130,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        </script>

        <div style="text-align: center; margin-top: 12px;">
            <a href="index.php" class="btn-back">Selesai / Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>