<?php
session_start();
include "koneksi.php";

// Ambil data dari form POST halaman pembayaran.php
$id_transaksi = isset($_POST['id_transaksi']) ? intval($_POST['id_transaksi']) : 0;
$metode_bayar = isset($_POST['metode_bayar']) ? $_POST['metode_bayar'] : '';

// Jika data kosong, kembalikan ke form awal
if ($id_transaksi == 0 || empty($metode_bayar)) {
    echo "<script>alert('Akses tidak sah!'); window.location='form_sewa.php';</script>";
    exit();
}

// Ambil detail transaksi dari database untuk menampilkan total harga yang harus dibayar
$query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE id_sewa = '$id_transaksi'");
if (!$query) {
    $query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE id = '$id_transaksi'");
}
$data = mysqli_fetch_array($query);

if (!$data) {
    echo "<script>alert('Data transaksi tidak ditemukan!'); window.location='form_sewa.php';</script>";
    exit();
}

$total_harga = $data['total_harga'];
$nomor_loker = $data['nomor_locker'];

// Setup visual berdasarkan metode pembayaran yang dipilih
$nama_metode = "";
$warna_tema = "";
$instruksi = "";
$qr_placeholder = "";
$is_va = false; // Flag penanda jika yang dipilih adalah Virtual Account

if ($metode_bayar == "DANA") {
    $nama_metode = "DANA";
    $warna_tema = "#118EEA"; 
    $instruksi = "Silakan pindai QRIS DANA di bawah ini atau transfer ke nomor akun DANA: <strong>0876-6587-558</strong>";
    $qr_placeholder = "uploads/qr_dana.jpeg"; // Memakai gambar lokal DANA kamu
} elseif ($metode_bayar == "GOPAY") {
    $nama_metode = "GoPay";
    $warna_tema = "#00AA13"; 
    $instruksi = "Silakan pindai QRIS GoPay di bawah ini menggunakan aplikasi Gojek Anda.";
    $qr_placeholder = "uploads/qr_gopay.jpeg"; // Memakai gambar lokal GoPay kamu
} elseif ($metode_bayar == "OVO") {
    $nama_metode = "OVO";
    $warna_tema = "#4C2A86"; 
    $instruksi = "Silakan pindai QRIS OVO di bawah ini atau transfer ke nomor OVO: <strong>0876-6587-558</strong>.";
    $qr_placeholder = "uploads/qr_ovo.jpeg"; // Memakai gambar lokal OVO kamu
} elseif ($metode_bayar == "MANDIRI_VA") {
    $nama_metode = "Virtual Account Mandiri";
    $warna_tema = "#8B0000"; 
    $instruksi = "Silakan transfer tepat sesuai nominal ke rekening Virtual Account Bank Mandiri: <br><strong style='font-size: 18px; color: #8B0000;'>8806-0876-6587-558</strong>";
    $is_va = true;
} elseif ($metode_bayar == "BCA_VA") {
    $nama_metode = "Virtual Account BCA";
    $warna_tema = "#8B0000"; 
    $instruksi = "Silakan transfer tepat sesuai nominal ke rekening Virtual Account Bank Bank BCA: <br><strong style='font-size: 18px; color: #8B0000;'>3901-0876-6587-558</strong>";
    $is_va = true;
} elseif ($metode_bayar == "BNI_VA") {
    $nama_metode = "Virtual Account BNI";
    $warna_tema = "#8B0000"; 
    $instruksi = "Silakan transfer tepat sesuai nominal ke rekening Virtual Account Bank BNI: <br><strong style='font-size: 18px; color: #8B0000;'>8277-0876-6587-558</strong>";
    $is_va = true;
} else {
    $nama_metode = "Virtual Account";
    $warna_tema = "#8B0000"; 
    $instruksi = "Silakan transfer tepat sesuai nominal ke rekening Virtual Account Bank Anda.";
    $is_va = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Pembayaran <?= $nama_metode; ?></title>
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
        .payment-box {
            background-color: #ffffff;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            box-sizing: border-box;
            text-align: center;
        }
        .header-status {
            color: #ffffff;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 20px;
            background-color: <?= $warna_tema; ?>;
        }
        .total-amount {
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
            margin: 10px 0;
        }
        .instructions {
            font-size: 14px;
            color: #4a5568;
            line-height: 1.6;
            margin: 20px 0;
            background: #f7fafc;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid <?= $warna_tema; ?>;
        }
        .qr-code {
            width: 220px;        
            height: auto;        
            margin: 15px auto;
            border: 2px dashed #e2e8f0;
            padding: 5px;
            border-radius: 10px;
            /* HANYA SEMBUNYI JIKA METHOD ADALAH VIRTUAL ACCOUNT */
            display: <?= ($is_va) ? 'none' : 'block'; ?>;
        }
        .btn-confirm {
            background-color: #00AA13;
            color: #ffffff;
            width: 100%;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 25px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.2s;
            letter-spacing: 0.5px;
        }
        .btn-confirm:hover {
            background-color: #00880f;
        }
        .btn-batal {
            display: inline-block;
            margin-top: 15px;
            color: #718096;
            font-size: 13px;
            text-decoration: none;
        }
        .btn-batal:hover {
            color: #2d3748;
        }
    </style>
</head>
<body>

<div class="payment-box">
    <div class="header-status">
        Gateway Simulasi: <?= $nama_metode; ?>
    </div>
    
    <p style="margin: 0; color: #718096; font-size: 14px;">Total Tagihan Loker <?= htmlspecialchars($nomor_loker); ?></p>
    <div class="total-amount">Rp <?= number_format($total_harga, 0, ',', '.'); ?></div>
    
    <hr style="border: 0; border-top: 1px solid #edf2f7; margin: 20px 0;">

    <div class="instructions">
        <?= $instruksi; ?>
    </div>

    <!-- QR Code akan otomatis tampil untuk DANA, GoPay, OVO dan disembunyikan untuk Mandiri, BCA, BNI -->
    <img src="<?= $qr_placeholder; ?>" alt="QR Code Pembayaran" class="qr-code" onerror="this.src='https://placehold.co/250x250?text=Scan+QRIS+Disini'">

    <!-- Form aksi untuk mengubah status transaksi menjadi Lunas di database -->
    <form action="selesai_pembayaran.php" method="POST">
        <input type="hidden" name="id_transaksi" value="<?= $id_transaksi; ?>">
        <input type="hidden" name="metode_bayar" value="<?= $metode_bayar; ?>">
        <button type="submit" class="btn-confirm">SAYA SUDAH BAYAR (SIMULASI)</button>
    </form>

    <a href="pembayaran.php?id=<?= $id_transaksi; ?>" class="btn-batal">← Ganti Metode Pembayaran</a>
</div>

</body>
</html>