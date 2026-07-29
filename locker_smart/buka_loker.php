<?php
include "koneksi.php";

$pesan = "";
$berhasil = false;

if (isset($_POST['buka_loker'])) {
    $nomor_locker   = mysqli_real_escape_string($conn, $_POST['nomor_locker']);
    $password_loker = mysqli_real_escape_string($conn, $_POST['password_loker']);
    
    // Cek apakah password dan nomor loker cocok di database
    $query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE nomor_locker = '$nomor_locker' AND password_loker = '$password_loker'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $id_lokasi = $data['id_lokasi'];

        // Update status loker menjadi 'kosong'
        $kolom_update = ($nomor_locker == '01') ? "loker_besar" : "loker_kecil_1";
        mysqli_query($conn, "UPDATE status_locker SET $kolom_update = 'kosong' WHERE id_lokasi = '$id_lokasi'");

        $berhasil = true;
        $pesan = "Pintu Loker Unit " . $nomor_locker . " Berhasil Dibuka! Status loker kini kembali kosong.";
    } else {
        $pesan = "Nomor Loker atau Password Salah! Silakan periksa kembali.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Loker - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        .form-container { max-width: 400px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #8B0000; margin-bottom: 20px; }
        .alert-box { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 6px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Akses Buka Loker</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert-box <?= $berhasil ? 'alert-success' : 'alert-danger'; ?>">
            <?= $pesan; ?>
        </div>
    <?php endif; ?>

    <?php if (!$berhasil): ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nomor Unit Loker</label>
                <input type="text" name="nomor_locker" placeholder="Contoh: 01 atau 02" required>
            </div>

            <div class="form-group">
                <label>Password / Kode Akses Loker</label>
                <input type="password" name="password_loker" placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="buka_loker" class="btn-konfirmasi" style="margin-top: 15px; width: 100%; padding: 12px; border: none; border-radius: 8px; background-color: #8B0000; color: white; font-weight: bold; cursor: pointer;">BUKA PINTU LOKER</button>
        </form>
    <?php else: ?>
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="btn-konfirmasi" style="text-decoration: none; display: inline-block; padding: 10px 20px; background-color: #333; color: white; border-radius: 5px;">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>