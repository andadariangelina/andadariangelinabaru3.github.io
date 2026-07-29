<?php
include "koneksi.php";

$pesan = "";
$berhasil = false;

if (isset($_POST['buka_loker'])) {
    $nomor_locker   = mysqli_real_escape_string($conn, $_POST['nomor_locker']);
    $password_loker = mysqli_real_escape_string($conn, $_POST['password_loker']);
    $plat_kendaraan = mysqli_real_escape_string($conn, $_POST['plat_kendaraan']);
    
    // Cek apakah nomor loker dan password cocok di tabel penyewaan
    $query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE nomor_locker = '$nomor_locker' AND password_loker = '$password_loker'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $id_sewa = $data['id_sewa'];

        // Proses Upload Foto Bukti
        $foto = $_FILES['foto_bukti']['name'];
        $tmp = $_FILES['foto_bukti']['tmp_name'];
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
        $foto_baru = date('dmYHis') . '_' . $nomor_locker . '.' . $ext;
        
        // Folder penyimpanan foto bukti dengan absolute path agar tidak error
        $path = __DIR__ . "/bukti_kurir/" . $foto_baru;
        
        if (move_uploaded_file($tmp, $path)) {
            // Simpan log/riwayat kurir ke database
            mysqli_query($conn, "INSERT INTO log_kurir (id_sewa, plat_nomor, foto_bukti, waktu_ambil) 
                                 VALUES ('$id_sewa', '$plat_kendaraan', '$foto_baru', NOW())");
        }

        // Format nomor loker disesuaikan dengan 'locker_id' di database (misal: '01' menjadi 'L01')
        $locker_id = (strpos(strtoupper($nomor_locker), 'L') === false) ? 'L' . $nomor_locker : $nomor_locker;

        // Update status loker pada tabel 'locker' menjadi 'kosong' dan led menjadi 'hijau' hanya untuk loker terkait
        mysqli_query($conn, "UPDATE locker SET status = 'kosong', led_status = 'hijau' WHERE locker_id = '$locker_id'");

        $berhasil = true;
        $pesan = "Verifikasi Berhasil! Pintu Loker Unit " . $nomor_locker . " Terbuka. Status loker kini kembali kosong.";
    } else {
        $pesan = "Nomor Unit Loker atau Password Salah! Silakan periksa kembali.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Kurir - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 30px 20px;
        }
        .form-container {
            max-width: 450px;
            margin: 0 auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            color: #8B0000;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .alert-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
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
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border 0.3s;
        }
        input:focus {
            border-color: #8B0000;
        }
        .kurir-section {
            border-left: 4px solid #8B0000;
            padding-left: 15px;
            margin-bottom: 20px;
            background-color: #fcf8f8;
            padding: 15px;
            border-radius: 0 8px 8px 0;
        }
        .btn-buka {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #8B0000;
            color: white;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-buka:hover {
            background-color: #5e0000;
        }
        .btn-back {
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 12px;
            background-color: #4a5568;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 15px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background-color: #2d3748;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Akses Kurir (Gojek/Grab)</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert-box <?= $berhasil ? 'alert-success' : 'alert-danger'; ?>">
            <?= $pesan; ?>
        </div>
    <?php endif; ?>

    <?php if (!$berhasil): ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nomor Unit Loker</label>
                <input type="text" name="nomor_locker" placeholder="Contoh: 01, 02, atau 03" required>
            </div>

            <div class="form-group">
                <label>Password / Kode Akses Loker</label>
                <input type="password" name="password_loker" placeholder="Masukkan password dari pengirim" required>
            </div>

            <div class="kurir-section">
                <p style="margin: 0 0 15px 0; font-weight:700; color:#8B0000; font-size: 13px;">Verifikasi Keamanan Kurir</p>
                <div class="form-group">
                    <label>Nomor Kendaraan / Plat Nomor</label>
                    <input type="text" name="plat_kendaraan" placeholder="Contoh: B 1234 XYZ" required>
                </div>
                <div class="form-group">
                    <label>Foto Depan Loker Bersama Barang</label>
                    <input type="file" name="foto_bukti" accept="image/*" required>
                    <small style="color: #666; font-size: 11px;">Pastikan wajah/atribut driver dan loker terlihat jelas.</small>
                </div>
            </div>

            <button type="submit" name="buka_loker" class="btn-buka">BUKA PINTU LOKER</button>
        </form>
    <?php else: ?>
        <div style="text-align: center; margin-top: 10px;">
            <p style="color: #4a5568; font-size: 13px;">Silakan ambil barang untuk dikirimkan.</p>
            <a href="javascript:window.history.go(-2);" class="btn-back">Kembali ke Halaman Loker</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>