<?php
session_start();
include "koneksi.php";

// Mencegah caching agar status locker selalu update
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$is_logged_in = isset($_SESSION['login']); 

// Jika yang login ternyata adalah ADMIN, alihkan otomatis ke dashboard khusus admin
if ($is_logged_in && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Locker - Aman & Terpercaya</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <!-- Library Animasi AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <nav>
        <a href="index.php" class="logo">📦 SMARTLOCKER</a>
        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#temukan">Temukan Locker</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="#tentang">Tentang</a> 
        </div>
            
        <?php if ($is_logged_in): ?>
            <div class="auth-btn">
                👤 PROFIL (<?php echo $_SESSION['login']; ?>) ▾
                <div class="dropdown">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php" style="font-weight: bold; color: #8B0000;">⚙️ Panel Admin</a>
                    <?php endif; ?>
                    <a href="riwayat.php">Riwayat Saya</a> 
                    <a href="edit_profil.php">Edit Profil</a>
                    <a href="edit_password.php">Edit Password</a>
                    <a href="logout.php" style="color: red !important;">Keluar</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" style="color: white; text-decoration: none; font-weight: bold; background: #8B0000; padding: 8px 15px; border-radius: 5px;">Login</a>
        <?php endif; ?>
    </nav>

    <section class="hero" id="beranda">
        <div class="hero-text">
            <h1>Barang Datang,<br>Hati Tenang!</h1>
            <p>Gak perlu lagi titip tetangga yang hobi nanya "Kapan Nikah?".<br>Simpan paketmu di Smart Locker kami!</p>
        </div>
    </section>

    <section class="features">
        <div class="feature-card" data-aos="fade-up">
            <h3>🛡️ Paket Aman</h3>
            <p>Sistem keamanan RFID dan pemantauan kamera 24/7.</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
            <h3>💰 Harga Terjangkau</h3>
            <p>Sewa harian atau mingguan dengan tarif bersahabat.</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
            <h3>⚡ Real-Time Scan</h3>
            <p>Status locker terupdate otomatis ke sistem kami.</p>
        </div>
    </section>

    <section id="temukan" data-aos="fade-up">
        <h2 style="text-align:center; color: var(--red); margin-bottom: 30px; font-size: 32px;">Temukan Locker</h2>
        <div id="map"></div>

        <h3 style="margin-bottom:20px;">Contoh Status Kotak:</h3>
        <div class="locker-grid">
            <div class="locker-box led-merah">
                Locker <br>
                <small>(BERISI)</small>
            </div>
            <div class="locker-box led-hijau">
                Locker <br>
                <small>(KOSONG)</small>
            </div>
        </div>

        <div id="tentang" style="margin-top: 80px; padding-top: 40px; border-top: 2px solid #eee;">
            <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
                <div style="flex: 1; min-width: 300px;">
                    <h2 style="color: var(--red); margin-bottom: 15px;">Tentang Smart Locker</h2>
                    <p style="line-height: 1.8; color: #555;">
                        Smart Locker adalah solusi penyimpanan paket modern yang dirancang untuk memberikan rasa aman dan kenyamanan bagi Anda. Dengan sistem autentikasi RFID and pemantauan kamera real-time, kami memastikan barang Anda tetap aman hingga Anda mengambilnya. Cocok untuk Anda yang memiliki mobilitas tinggi dan sering menerima paket saat tidak berada di rumah.
                    </p>
                </div>
                
                <div style="flex: 1; min-width: 300px;">
                    <h2 style="color: var(--red); margin-bottom: 15px;">Hubungi Kami</h2>
                    <p style="margin-bottom: 10px;">Punya kendala atau pertanyaan terkait locker? Silahkan hubungi admin melalui kontak di bawah ini:</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 20px;">📸</span> 
                            <a href="https://instagram.com/smartlocker.id" target="_blank" style="text-decoration: none; color: #333; font-weight: 600;">@smartlocker.id</a>
                        </li>
                        <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 20px;">📧</span> 
                            <a href="mailto:support@smartlocker.com" style="text-decoration: none; color: #333; font-weight: 600;">support@smartlocker.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Koordinat disesuaikan tepat di area bangunan Pasar Tanjung Benoa
        var map = L.map('map').setView([-8.75677, 115.21820], 19);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var points = [
            { id: 1, name: "Locker Pasar Tanjung Benoa", lat: -8.75677, lng: 115.21820 }
        ];

        points.forEach(function(p) {
            L.marker([p.lat, p.lng]).addTo(map)
                .bindPopup(`
                    <div style="text-align:center; padding: 5px;">
                        <strong style="color:#8B0000; font-size: 14px;">${p.name}</strong><br>
                        <p style="font-size: 12px; margin: 5px 0;">📍 Jl. Pasar Tanjung Benoa (Area Pasar)</p>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${p.lat},${p.lng}" 
                           target="_blank" 
                           style="display: block; background: #27ae60; color: white; padding: 6px; border-radius: 5px; text-decoration: none; font-size: 12px; margin-bottom: 10px;">
                           🗺️ Buka di Google Maps
                        </a>
                        <div style="margin: 10px 0; text-align: left;">
                            <label for="akses_role" style="font-size: 12px; font-weight: bold; color: #333; display: block; margin-bottom: 3px;">Pilih Akses Sebagai:</label>
                            <select id="akses_role" style="width: 100%; padding: 5px; border-radius: 5px; border: 1px solid #ccc; font-family: 'Poppins', sans-serif;">
                                <option value="Pengirim">Pengirim</option>
                                <option value="Penerima">Penerima</option>
                                <option value="Kurir">Kurir</option>
                            </select>
                        </div>
                        <a href="#" onclick="keDetailLoker(${p.id})" class="btn-cek-popup">LIHAT DETAIL LOKER</a>
                    </div>
                `);
        });

        function keDetailLoker(id) {
            var role = document.getElementById('akses_role').value;
            window.location.href = "detail_locker.php?id=" + id + "&akses=" + role;
        }
    </script>
    
    <!-- Script Library Animasi AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 800,
        once: true
      });
    </script>
</body>
</html>