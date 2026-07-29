<?php
session_start();
include "koneksi.php";

if (isset($_POST['daftar'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Jangan di-escape dulu karena akan di-hash
    $konfirmasi = $_POST['konfirmasi'];
    // Tambahan untuk otentikasi dua tahap (Saran Pak Suar)
    $pin_keamanan = mysqli_real_escape_string($conn, $_POST['pin_keamanan']); 

    // 1. Cek kecocokan password
    if ($password !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } 
    // 2. Validasi kekuatan password di sisi Server (Penting!)
    else if (strlen($password) < 6 || !preg_match("/[A-Z]/", $password) || !preg_match("/[!@#$%^&*]/", $password)) {
        echo "<script>alert('Password harus memenuhi syarat (Min 6 karakter, Huruf Besar, & Simbol)!');</script>";
    }
    else {
        $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            echo "<script>alert('Username sudah terdaftar!');</script>";
        } else {
            // 3. Gunakan Password Hashing (Standar Keamanan SOTA)
            $password_secure = password_hash($password, PASSWORD_DEFAULT);
            
            // Masukkan data ke database (pastikan tabel users punya kolom 'pin' dan 'password')
            $query = "INSERT INTO users (username, password, pin) VALUES ('$username', '$password_secure', '$pin_keamanan')";
            $input = mysqli_query($conn, $query);

            if ($input) {
                $_SESSION['login'] = $username;
                echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php';</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        :root { --maroon: #8B0000; --gold: #FFD700; --gray: #bbb; --green: #27ae60; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, var(--maroon) 60%, var(--gold)); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .register-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 380px; border-top: 6px solid var(--maroon); }
        h2 { color: var(--maroon); text-align: center; margin-bottom: 30px; font-weight: 700; letter-spacing: 2px; }
        label { font-size: 13px; font-weight: 600; color: #333; }
        
        .input-group { position: relative; margin-bottom: 15px; }
        input { width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; }
        
        .eye-icon { position: absolute; right: 12px; top: 42px; cursor: pointer; color: #666; font-size: 18px; }

        .requirements { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 15px 0; font-size: 11px; color: var(--gray); }
        .req-item { display: flex; align-items: center; gap: 5px; transition: 0.3s; }
        .req-item.valid { color: var(--green); font-weight: bold; }

        .btn-daftar { background: var(--maroon); color: var(--gold); border: none; width: 100%; padding: 14px; border-radius: 30px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-daftar:hover { background: #a00000; transform: scale(1.02); }
        .login-link { text-align: center; margin-top: 20px; font-size: 13px; }
        .login-link a { color: var(--maroon); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>DAFTAR</h2>
    <form method="POST">
        <label>Email atau No Handphone</label>
        <input type="text" name="username" placeholder="Contoh: angelina05" required>
        
        <div class="input-group">
            <label>Password</label>
            <input type="password" id="pass_daftar" name="password" placeholder="Minimal 6 karakter" required>
            <span class="eye-icon" onclick="togglePass('pass_daftar', this)">👁️</span>
        </div>
        
        <div class="requirements">
            <div class="req-item" id="req-len">✓ Min 6 karakter</div>
            <div class="req-item" id="req-case">✓ Huruf Besar & Kecil</div>
            <div class="req-item" id="req-num">✓ Angka</div>
            <div class="req-item" id="req-sym">✓ Simbol (&, *, ^)</div>
        </div>

        <div class="input-group">
            <label>Konfirmasi Password</label>
            <input type="password" id="conf_daftar" name="konfirmasi" placeholder="Ulangi password" required>
            <span class="eye-icon" onclick="togglePass('conf_daftar', this)">👁️</span>
        </div>
        
        <button type="submit" name="daftar" class="btn-daftar">Daftar Sekarang</button>
        <div class="login-link">Sudah punya akun? <a href="login.php">Masuk</a></div>
    </form>
</div>

<script>
    function togglePass(id, el) {
        const input = document.getElementById(id);
        if (input.type === "password") {
            input.type = "text";
            el.textContent = "🙈";
        } else {
            input.type = "password";
            el.textContent = "👁️";
        }
    }

    const pass = document.getElementById('pass_daftar');
    pass.addEventListener('input', function() {
        const val = pass.value;
        val.length >= 6 ? document.getElementById('req-len').classList.add('valid') : document.getElementById('req-len').classList.remove('valid');
        (/[a-z]/.test(val) && /[A-Z]/.test(val)) ? document.getElementById('req-case').classList.add('valid') : document.getElementById('req-case').classList.remove('valid');
        /\d/.test(val) ? document.getElementById('req-num').classList.add('valid') : document.getElementById('req-num').classList.remove('valid');
        /[!@#$%^&*]/.test(val) ? document.getElementById('req-sym').classList.add('valid') : document.getElementById('req-sym').classList.remove('valid');
    });
</script>
</body>
</html>