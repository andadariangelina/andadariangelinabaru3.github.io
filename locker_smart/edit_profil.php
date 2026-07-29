<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_login = $_SESSION['login']; 

// Ambil data berdasarkan username yang login
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user_login'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Proses update ke kolom-kolom yang baru saja kamu buat
    $update = mysqli_query($conn, "UPDATE users SET 
                nama = '$nama', 
                no_hp = '$no_hp', 
                email = '$email', 
                alamat = '$alamat' 
                WHERE username = '$user_login'");

    if ($update) {
        echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='edit_profil.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; background: white; margin: 30px auto; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-top: 5px solid #8B0000; }
        h2 { color: #8B0000; text-align: center; margin-bottom: 25px; }
        label { font-weight: 600; display: block; margin: 10px 0 5px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn-update { background: #8B0000; color: #FFD700; border: none; width: 100%; padding: 12px; margin-top: 20px; border-radius: 25px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>👤 Edit Profil</h2>
    <form method="POST">
        <label>Username (Tetap)</label>
        <input type="text" value="<?= $data['username']; ?>" disabled style="background: #eee;">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?? ''; ?>" required>

        <label>No. Handphone</label>
        <input type="text" name="no_hp" value="<?= $data['no_hp'] ?? ''; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $data['email'] ?? ''; ?>" required>

        <label>Alamat</label>
        <textarea name="alamat"><?= $data['alamat'] ?? ''; ?></textarea>

        <button type="submit" name="update" class="btn-update">Simpan Perubahan</button>
        <p style="text-align:center;"><a href="index.php" style="color: #666; text-decoration: none; font-size: 13px;">Kembali ke Beranda</a></p>
    </form>
</div>

</body>
</html>