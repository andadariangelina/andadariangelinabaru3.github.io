<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['login'] = $data['username']; 
        $_SESSION['id_user'] = $data['id']; 
        $_SESSION['role'] = $data['role']; 

        if ($_SESSION['role'] == 'admin') {
            header("location:admin_dashboard.php");
        } else {
            header("location:index.php");
        }
        exit;
    } else {
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Smart Locker</title>
    <style>
        body { font-family: sans-serif; background: linear-gradient(135deg, #8B0000, #FFD700); height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); width: 300px; }
        h2 { color: #8B0000; text-align: center; margin-top: 0; }
        input { width: 100%; padding: 10px 40px 10px 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #8B0000; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #a00000; }
        .register-link { text-align: center; margin-top: 20px; font-size: 13px; color: #666; }
        .register-link a { color: #8B0000; text-decoration: none; font-weight: bold; }
        .register-link a:hover { text-decoration: underline; }

        /* Style Ikon */
        .password-wrapper { position: relative; width: 100%; }
        .toggle-password {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            cursor: pointer; user-select: none; font-size: 18px; line-height: 0;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            
            <div class="password-wrapper">
                <input type="password" name="password" id="passwordField" placeholder="Password" required>
                <!-- Ikon awal: Monyet menutup mata (password tersembunyi) -->
                <span class="toggle-password" id="eyeIcon" onclick="togglePassword()">🙈</span>
            </div>

            <button type="submit" name="login">Login</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById("passwordField");
            var icon = document.getElementById("eyeIcon");
            
            if (input.type === "password") {
                input.type = "text";
                icon.innerHTML = "👁️"; // Password terlihat, munculkan mata
            } else {
                input.type = "password";
                icon.innerHTML = "🙈"; // Password tersembunyi, munculkan monyet
            }
        }
    </script>
</body>
</html>