<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
$user_login = $_SESSION['login'];

if (isset($_POST['simpan'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    $query = mysqli_query($conn, "SELECT password FROM users WHERE username = '$user_login'");
    $data = mysqli_fetch_assoc($query);

    if (!password_verify($pass_lama, $data['password'])) {
        echo "<script>alert('Password saat ini salah!');</script>";
    } 
    elseif (strlen($pass_baru) < 6 || !preg_match("/[A-Z]/", $pass_baru) || !preg_match("/[!@#$%^&*]/", $pass_baru)) {
        echo "<script>alert('Password baru tidak memenuhi syarat keamanan!');</script>";
    }
    elseif ($pass_baru !== $konfirmasi) {
        echo "<script>alert('Konfirmasi tidak cocok!');</script>";
    } 
    else {
        $hash_baru = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash_baru' WHERE username = '$user_login'");
        echo "<script>alert('Berhasil diganti!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Password - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <style>
        :root { --maroon: #8B0000; --gold: #FFD700; --green: #27ae60; }
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { width: 400px; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-top: 6px solid var(--maroon); }
        h2 { color: var(--maroon); text-align: center; margin-bottom: 30px; }
        
        .form-group { position: relative; margin-bottom: 20px; }
        input { width: 100%; border: none; border-bottom: 2px solid var(--maroon); padding: 10px 30px 10px 0; outline: none; box-sizing: border-box; background: transparent; }
        
        .eye-icon { position: absolute; right: 5px; top: 10px; cursor: pointer; color: #666; font-size: 20px; user-select: none; }

        .requirements { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 20px 0; font-size: 11px; color: #bbb; }
        .req-item.valid { color: var(--green); font-weight: bold; }

        .confirm-box { background-color: #fff9e6; padding: 10px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid var(--gold); position: relative; }
        
        .button-group { display: flex; gap: 15px; }
        button { flex: 1; padding: 12px; border-radius: 25px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-batal { background: white; border: 2px solid var(--maroon); color: var(--maroon); }
        .btn-simpan { background: var(--maroon); border: none; color: var(--gold); }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Password</h2>
    <form method="POST">
        <div class="form-group">
            <input type="password" id="p_lama" name="pass_lama" placeholder="Password Saat Ini" required>
            <span class="eye-icon" onclick="togglePass('p_lama', this)">👁</span>
        </div>

        <div class="form-group">
            <input type="password" id="p_baru" name="pass_baru" placeholder="Password Baru" required>
            <span class="eye-icon" onclick="togglePass('p_baru', this)">👁</span>
        </div>

        <div class="requirements">
            <div class="req-item" id="r-len">✓ Min 6 karakter</div>
            <div class="req-item" id="r-case">✓ Huruf Besar & Kecil</div>
            <div class="req-item" id="r-num">✓ Angka</div>
            <div class="req-item" id="r-sym">✓ Simbol (&, *, ^)</div>
        </div>

        <div class="confirm-box">
            <input type="password" id="p_conf" name="konfirmasi" placeholder="Tulis Ulang Password Baru" required>
            <span class="eye-icon" onclick="togglePass('p_conf', this)">👁</span>
        </div>

        <div class="button-group">
            <button type="button" onclick="window.location='index.php'" class="btn-batal">Batal</button>
            <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>

<script>
    function togglePass(id, el) {
        const input = document.getElementById(id);
        if (input.type === "password") { 
            input.type = "text"; 
            el.textContent = "⊘"; // Simbol "Prohibited/Hidden" yang lebih tegas
        } else { 
            input.type = "password"; 
            el.textContent = "👁"; // Mata terbuka
        }
    }

    const pb = document.getElementById('p_baru');
    pb.addEventListener('input', function() {
        const v = pb.value;
        v.length >= 6 ? document.getElementById('r-len').classList.add('valid') : document.getElementById('r-len').classList.remove('valid');
        (/[a-z]/.test(v) && /[A-Z]/.test(v)) ? document.getElementById('r-case').classList.add('valid') : document.getElementById('r-case').classList.remove('valid');
        /\d/.test(v) ? document.getElementById('r-num').classList.add('valid') : document.getElementById('r-num').classList.remove('valid');
        /[!@#$%^&*]/.test(v) ? document.getElementById('r-sym').classList.add('valid') : document.getElementById('r-sym').classList.remove('valid');
    });
</script>
</body>
</html>