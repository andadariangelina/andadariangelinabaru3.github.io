<?php
include "koneksi.php";

$pesan = "";

if (isset($_POST['register'])) {
    // Mengambil data dari form input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // Secara otomatis, akun baru yang mendaftar di sini role-nya adalah 'user'
    $role     = 'user';

    // 1. Validasi: Cek apakah username sudah pernah digunakan atau belum
    $cek_username = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_username) > 0) {
        $pesan = "<div class='alert error'>❌ Username sudah terdaftar! Silakan gunakan username lain.</div>";
    } else {
        // 2. Simpan data lengkap ke database (Menggunakan password teks biasa sesuai sistem loginmu)
        $query_simpan = "INSERT INTO users (username, password, role, nama, no_hp, email, alamat) 
                         VALUES ('$username', '$password', '$role', '$nama', '$no_hp', '$email', '$alamat')";
        
        if (mysqli_query($conn, $query_simpan)) {
            $pesan = "<div class='alert success'>✅ Registrasi Berhasil! Silakan <a href='login.php'>Login di sini</a>.</div>";
        } else {
            $pesan = "<div class='alert error'>❌ Gagal mendaftar: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .reg-container {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            margin: 20px;
            border-top: 5px solid #8B0000;
        }
        h2 {
            text-align: center;
            color: #8B0000;
            margin-bottom: 5px;
        }
        p.subtitle {
            text-align: center;
            color: #666;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
            height: 80px;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: #8B0000;
            outline: none;
        }
        .btn-reg {
            width: 100%;
            padding: 12px;
            background-color: #8B0000;
            color: #FFD700;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }
        .btn-reg:hover {
            background-color: #a00000;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        .login-link a {
            color: #8B0000;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        /* Style Notifikasi */
        .alert {
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
            text-align: center;
        }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .success a { color: #155724; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>

<div class="reg-container">
    <h2>Daftar Akun Baru</h2>
    <p class="subtitle">Silakan isi data diri Anda untuk menggunakan layanan Smart Locker</p>
    
    <?= $pesan; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Contoh: Angelina Andadari" required>
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp" placeholder="Contoh: 081325xxxxxx" required>
        </div>

        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" placeholder="Contoh: angel@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Alamat Rumah Lengkap</label>
            <textarea name="alamat" placeholder="Tulis alamat lengkap Anda..." required></textarea>
        </div>

        <div class="form-group" style="border-top: 1px dashed #ccc; padding-top: 15px; margin-top: 20px;">
            <label>Username (Untuk Login)</label>
            <input type="text" name="username" placeholder="Buat username unik" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Buat password akun" required>
        </div>

        <button type="submit" name="register" class="btn-reg">📝 Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="login.php">Login Masuk</a>
    </div>
</div>

</body>
</html>