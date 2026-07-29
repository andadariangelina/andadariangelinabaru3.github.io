<?php
include "koneksi.php";

// Mengambil ID lokasi dari URL 
$id_lokasi = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 1;

// Mengambil peran akses dari URL (default ke 'pengirim' jika kosong)
$akses_role = isset($_GET['akses']) ? strtolower($_GET['akses']) : 'pengirim';

// MENGUBAH QUERY agar membaca dari tabel 'status_locker' sesuai struktur database Anda
$query = mysqli_query($conn, "SELECT loker_besar, loker_kecil_1, loker_kecil_2 FROM status_locker WHERE id_lokasi = '$id_lokasi'");
$data = mysqli_fetch_assoc($query);

// Mengonversi status dari database ke variabel tampilan
// Kita gunakan strtolower agar pengecekan 'kosong' tidak case-sensitive
$status_01 = isset($data['loker_besar']) ? strtolower($data['loker_besar']) : 'kosong';
$status_02 = isset($data['loker_kecil_1']) ? strtolower($data['loker_kecil_1']) : 'kosong';
$status_03 = isset($data['loker_kecil_2']) ? strtolower($data['loker_kecil_2']) : 'kosong';

// Perhitungan statistik otomatis berdasarkan status loker saat ini
$total_terisi = 0;
$total_kosong = 0;

$status_list = [$status_01, $status_02, $status_03];
foreach ($status_list as $s) {
    // Menghitung sebagai terisi jika statusnya 'berisi' atau '1'
    if ($s == 'berisi' || $s == '1') {
        $total_terisi++;
    } else {
        $total_kosong++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Unit Locker - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
</head>
<body>

<div class="container">
    <h2 class="header-title">Silahkan Pilih Unit Locker</h2>

    <div class="stat-container">
        <div class="stat-card">
            <div class="stat-icon-circle bg-red-soft">
                <img src="https://cdn-icons-png.flaticon.com/512/2889/2889676.png" alt="Locked" width="30">
            </div>
            <div class="stat-info">
                <span class="stat-label">Locker Terpakai</span>
                <span class="stat-value"><?= $total_terisi ?></span>
                <span class="stat-desc">Locker sedang digunakan</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-circle bg-green-soft">
                <img src="https://cdn-icons-png.flaticon.com/512/2889/2889610.png" alt="Unlocked" width="30">
            </div>
            <div class="stat-info">
                <span class="stat-label">Locker Kosong</span>
                <span class="stat-value"><?= $total_kosong ?></span>
                <span class="stat-desc">Locker siap digunakan</span>
            </div>
        </div>
    </div>

    <div class="locker-wrapper">
        <?php 
            $link_01 = ($status_01 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=01" : "#";
        ?>
        <a href="<?= $link_01 ?>" class="locker-card unit-besar <?= $status_01 ?>">
            <h1>01</h1>
            <div class="status-badge">
                <span class="dot <?= ($status_01 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                <?= ucfirst($status_01) ?>
            </div>
            <div class="label-unit">UNIT BESAR</div>
        </a>

        <div class="unit-kecil-container">
            <?php 
                $link_02 = ($status_02 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=02" : "#";
            ?>
            <a href="<?= $link_02 ?>" class="locker-card unit-kecil <?= $status_02 ?>">
                <h1>02</h1>
                <div class="status-badge">
                    <span class="dot <?= ($status_02 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                    <?= ucfirst($status_02) ?>
                </div>
                <div class="label-unit">UNIT KECIL</div>
            </a>

            <?php 
                $link_03 = ($status_03 == 'kosong') ? "form_sewa.php?id=$id_lokasi&unit=03" : "#";
            ?>
            <a href="<?= $link_03 ?>" class="locker-card unit-kecil <?= $status_03 ?>">
                <h1>03</h1>
                <div class="status-badge">
                    <span class="dot <?= ($status_03 == 'kosong') ? 'dot-green' : 'dot-red' ?>"></span>
                    <?= ucfirst($status_03) ?>
                </div>
                <div class="label-unit">UNIT KECIL</div>
            </a>
        </div>
    </div>
</div>

<script>
// Menjalankan pengecekan halaman saat pertama kali dimuat jika akses bukan Pengirim
window.onload = function() {
    var currentRole = '<?= $akses_role ?>';
    if (currentRole === 'penerima') {
        window.location.href = 'penerima_page.php';
    } else if (currentRole === 'kurir') {
        window.location.href = 'kurir_page.php';
    }
};
</script>

</body>
</html>