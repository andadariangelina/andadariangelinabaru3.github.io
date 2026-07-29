<?php
session_start();
include "koneksi.php";

// 1. Proteksi Halaman: Jika bukan admin, dilarang keras masuk!
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 2. Mencegah caching agar data monitoring selalu segar
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// 3. Sistem Pengecekan Aman (Lengkap): Menghitung data transaksi masuk
$belum_bayar = 0;
$cek_tabel = mysqli_query($conn, "SHOW TABLES LIKE 'penyewaan'");
if (mysqli_num_rows($cek_tabel) > 0) {
    $cek_kolom = mysqli_query($conn, "SHOW COLUMNS FROM penyewaan LIKE 'status_pembayaran'");
    if (mysqli_num_rows($cek_kolom) > 0) {
        $query_pembayaran = mysqli_query($conn, "SELECT COUNT(*) as total FROM penyewaan WHERE status_pembayaran = 'Belum Bayar'");
        $data_bayar = mysqli_fetch_assoc($query_pembayaran);
        $belum_bayar = $data_bayar['total'] ?? 0;
    } else {
        $cek_kolom_alt = mysqli_query($conn, "SHOW COLUMNS FROM penyewaan LIKE 'status'");
        if (mysqli_num_rows($cek_kolom_alt) > 0) {
            $query_pembayaran = mysqli_query($conn, "SELECT COUNT(*) as total FROM penyewaan WHERE status = 'Belum Bayar' OR status = 'pending'");
            $data_bayar = mysqli_fetch_assoc($query_pembayaran);
            $belum_bayar = $data_bayar['total'] ?? 0;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        
        nav { background-color: #8B0000; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        nav .logo { color: #FFD700; font-weight: 700; font-size: 22px; text-decoration: none; }
        nav .admin-info { color: white; font-weight: 600; font-size: 14px; }

        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
        .welcome-text { color: #333; margin-bottom: 5px; }
        .welcome-text span { color: #8B0000; }
        hr { width: 50px; height: 4px; background: #8B0000; border: none; margin: 15px 0 35px 0; }

        .admin-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #8B0000; transition: 0.3s; position: relative; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card h3 { margin-top: 0; color: #333; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        .card p { color: #666; font-size: 14px; line-height: 1.6; min-height: 45px; }
        .card .btn-link { display: inline-block; margin-top: 15px; color: #8B0000; text-decoration: none; font-weight: bold; font-size: 14px; }
        .card .btn-link:hover { color: #a00000; text-decoration: underline; }
        
        .badge-notif { background: #ffc107; color: #333; font-size: 11px; padding: 2px 8px; border-radius: 10px; font-weight: bold; margin-left: 5px; }

        .btn-logout { display: inline-block; margin-top: 40px; padding: 10px 25px; background-color: #fff; color: #8B0000; border: 2px solid #8B0000; border-radius: 25px; font-weight: bold; text-decoration: none; cursor: pointer; transition: 0.2s; }
        .btn-logout:hover { background-color: #8B0000; color: #FFD700; }
    </style>
</head>
<body>

    <nav>
        <a href="admin_dashboard.php" class="logo">🔒 PANEL KENDALI ADMIN</a>
        <div class="admin-info">
            Status: <span style="color: #FFD700;">Super Admin</span>
        </div>
    </nav>

    <div class="container">
        <h2 class="welcome-text">Selamat Bertugas, <span><?= htmlspecialchars($_SESSION['login']); ?></span>! 👋</h2>
        <p style="color: #777; margin: 0;">Silakan pilih menu di bawah ini untuk memantau status IoT dan data penyewaan.</p>
        <hr>

        <div class="admin-grid">
            <div class="card">
                <h3>🎛️ Monitoring Unit Loker</h3>
                <p>Pantau status ketersediaan kotak loker (Kosong/Terisi) dan data sensor RFID secara real-time.</p>
                <a href="admin_loker.php" class="btn-link">Buka Monitor Loker →</a>
            </div>

            <div class="card">
                <h3>📊 Semua Riwayat Transaksi 
                    <?php if ($belum_bayar > 0): ?>
                        <span class="badge-notif"><?= $belum_bayar; ?> Baru</span>
                    <?php endif; ?>
                </h3>
                <p>Melihat, memvalidasi pembayaran, dan mengontrol log penyewaan milik akun user.</p>
                <a href="admin_transaksi.php" class="btn-link">Lihat Semua Transaksi →</a>
            </div>
        </div>

        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-top: 30px; border-top: 5px solid #8B0000;">
            <h3 style="margin-top: 0; color: #333; font-size: 18px;">📈 Tren Penggunaan Loker (Mingguan)</h3>
            <canvas id="grafikLoker" style="max-height: 300px; width: 100%;"></canvas>
        </div>

        <a href="logout.php" class="btn-logout">🚪 Keluar Dari Sistem</a>
    </div>

    <script>
        var ctx = document.getElementById('grafikLoker').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Jumlah Transaksi Sewa',
                    data: [12, 19, 8, 15, 22, 30, 25],
                    borderColor: '#8B0000',
                    backgroundColor: 'rgba(139, 0, 0, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    </script>
</body>
</html>