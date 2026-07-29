<?php
session_start();
include "koneksi.php";

// Proteksi Halaman Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Menangkap ID Lokasi dari tombol wilayah yang diklik
$id_lokasi = isset($_GET['id_lokasi']) ? intval($_GET['id_lokasi']) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Hardware - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        nav { background-color: #8B0000; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        nav .logo { color: #FFD700; font-weight: 700; font-size: 22px; text-decoration: none; }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        .btn-kembali { display: inline-block; color: #8B0000; text-decoration: none; font-weight: bold; margin-bottom: 20px; font-size: 15px; }
        .btn-kembali:hover { text-decoration: underline; }
        
        /* Grid Wilayah */
        .grid-wilayah { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-top: 25px; }
        .card-wilayah { background: white; padding: 20px 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border-left: 5px solid #8B0000; text-decoration: none; color: #333; transition: 0.2s; display: flex; justify-content: space-between; align-items: center; }
        .card-wilayah:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(139,0,0,0.1); }
        .card-wilayah span { font-weight: 600; font-size: 15px; }
        .id-badge { font-size: 11px; background: #eee; padding: 3px 8px; border-radius: 4px; color: #555; font-weight: bold; }

        /* Grid Loker Hardware */
        .grid-loker-monitor {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        .card-box { 
            background: white; border-radius: 12px; padding: 25px; text-align: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #28a745; 
        }
        .status-badge { display: inline-block; padding: 5px 15px; background: #28a745; color: white; border-radius: 15px; font-size: 12px; font-weight: bold; margin: 10px 0; }
        
        @media (max-width: 768px) {
            .grid-loker-monitor { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="admin_dashboard.php" class="logo">🔒 PANEL KENDALI ADMIN</a>
    </nav>

    <div class="container">

        <?php if ($id_lokasi === null): ?>
            <a href="admin_dashboard.php" class="btn-kembali">← Kembali ke Dashboard</a>
            <h2 style="color: #111; margin-bottom: 5px; font-size: 24px;">Status Fisik Hardware Unit Loker</h2>
            <p style="color: #666; font-size: 14px; margin: 0;">Silakan pilih wilayah operasional di bawah ini untuk memantau sinkronisasi sensor hardware loker.</p>
            
            <div class="grid-wilayah">
                <?php
                // HANYA MENAMPILKAN TANJUNG BENOA (ID 7)
                $wilayah_list = [
                    ['id' => 7, 'nama' => 'Locker Tanjung Benoa']
                ];
                foreach ($wilayah_list as $w): ?>
                    <a href="admin_loker.php?id_lokasi=<?= $w['id']; ?>" class="card-wilayah">
                        <span><?= $w['nama']; ?></span>
                        <div class="id-badge">ID: <?= $w['id']; ?></div>
                    </a>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <a href="admin_loker.php" class="btn-kembali">← Kembali ke Pilihan Wilayah</a>
            <h2 style="color: #111; margin-bottom: 5px; font-size: 24px;">Status Fisik Hardware Unit Loker</h2>
            <p style="color: #666; font-size: 14px; margin: 0 0 10px 0;">Data di bawah menyinkronkan status keterisian kotak secara otomatis.</p>
            <hr style="width: 60px; height: 4px; background: #8B0000; border: none; margin: 15px 0 20px 0;">

            <div class="grid-loker-monitor">
                <div class="card-box">
                    <h1 style="font-size: 80px; margin: 0; color: #333;">01</h1>
                    <div class="status-badge">KOSONG</div>
                    <p style="font-size: 13px; color: #666; margin: 10px 0 0 0;">📷 QR: -</p>
                </div>

                <div class="card-box">
                    <h3 style="margin: 0; font-size: 18px; color: #333;">Kotak 02</h3>
                    <div class="status-badge">KOSONG</div>
                    <p style="font-size: 13px; color: #666; margin: 10px 0 0 0;">📷 QR: -</p>
                </div>

                <div class="card-box">
                    <h3 style="margin: 0; font-size: 18px; color: #333;">Kotak 03</h3>
                    <div class="status-badge">KOSONG</div>
                    <p style="font-size: 13px; color: #666; margin: 10px 0 0 0;">📷 QR: -</p>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>