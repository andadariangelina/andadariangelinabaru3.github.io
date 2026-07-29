<?php
session_start();
// 1. Menggunakan file koneksi bawaan proyekmu
include "koneksi.php"; 

// 2. Ambil ID Transaksi dari URL (?id=...)
$id_transaksi = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Query disesuaikan ke tabel 'penyewaan' menggunakan variabel '$conn' asli milikmu
$query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE id_sewa = '$id_transaksi'");

if (!$query) {
    $query = mysqli_query($conn, "SELECT * FROM penyewaan WHERE id = '$id_transaksi'");
}

$data = mysqli_fetch_array($query);

// Jika data ditemukan di database, pasang variabelnya secara dinamis
if ($data) {
    $nama_pengirim   = $data['nama_user'];
    $kontak_pengirim = isset($data['kontak_pengirim']) ? $data['kontak_pengirim'] : '-'; 
    $nama_penerima   = isset($data['nama_penerima']) ? $data['nama_penerima'] : '-';
    $kontak_penerima = $data['email_user']; 
    
    $unit_loker      = $data['nomor_locker'];
    $total_harga     = $data['total_harga'];
    
    $angka_durasi    = isset($data['angka_durasi']) ? intval($data['angka_durasi']) : 1; 
    $satuan_durasi   = isset($data['satuan_durasi']) ? $data['satuan_durasi'] : 'Jam';
    
    $foto_barang     = !empty($data['foto_barang']) ? "uploads/" . $data['foto_barang'] : "uploads/default_barang.png"; 
} else {
    echo "<script>alert('Data transaksi tidak ditemukan di tabel penyewaan!'); window.location='form_sewa.php';</script>";
    exit();
}

// 4. Mengatur Estimasi Waktu Sewa secara Otomatis & Akurat
date_default_timezone_set('Asia/Makassar'); 
$jam_mulai = date('d M Y, H:i');

if ($satuan_durasi == 'Jam') {
    $jam_berakhir = date('d M Y, H:i', strtotime("+$angka_durasi hours"));
} elseif ($satuan_durasi == 'Hari') {
    $jam_berakhir = date('d M Y, H:i', strtotime("+$angka_durasi days"));
} elseif ($satuan_durasi == 'Minggu') {
    $jam_berakhir = date('d M Y, H:i', strtotime("+" . ($angka_durasi * 7) . " days"));
} else {
    $jam_berakhir = date('d M Y, H:i', strtotime("+$angka_durasi hours")); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alur Pembayaran - Smart Locker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .checkout-container {
            background-color: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            box-sizing: border-box;
        }

        .section-box {
            border-bottom: 1px solid #edf2f7;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 600;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .user-info p {
            margin: 2px 0;
            font-size: 14px;
            color: #2d3748;
        }
        .user-info .name {
            font-weight: 600;
        }

        .item-detail-wrapper {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .img-barang {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #f7fafc;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .img-barang:hover {
            transform: scale(1.05);
        }

        .item-text {
            flex: 1;
        }

        .item-text .title {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin: 0 0 5px 0;
        }

        .item-text .time-info {
            font-size: 12px;
            color: #718096;
            margin: 2px 0;
        }

        .time-badge {
            color: #8B0000;
            font-weight: 600;
        }

        .payment-method-title {
            font-size: 16px;
            font-weight: 600;
            color: #000;
            text-align: center;
            margin: 10px 0 20px 0;
        }

        .payment-option {
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .payment-option:hover {
            border-color: #8B0000;
            background-color: #fff5f5;
        }

        .payment-option input[type="radio"] {
            margin-right: 15px;
            accent-color: #8B0000;
            width: 18px;
            height: 18px;
        }

        .payment-option label {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            width: 100%;
        }

        /* --- STYLE PERBAIKAN: SUB-MENU VIRTUAL ACCOUNT BINGKAI HIJAU --- */
        .va-sub-menu {
            display: none; 
            margin-top: -5px;
            margin-bottom: 15px;
            padding-left: 15px;
            border-left: 3px solid #e2e8f0;
        }

        .sub-option {
            margin-bottom: 8px;
            position: relative;
        }

        /* Hilangkan lingkaran radio bawaan di dalam sub-menu bank */
        .sub-option input[type="radio"] {
            display: none;
        }

        /* Desain box label bank agar menyerupai tombol kotak custom */
        .sub-option label {
            display: block;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        /* EFEK FOTO 2: Ketika radio button aktif (:checked), ubah border kotaknya jadi HIJAU */
        .sub-option input[type="radio"]:checked + label {
            border: 2px solid #00AA13 !important; /* Warna hijau menyala Tokopedia */
            background-color: #f6fff6; /* Background agak kehijauan lembut */
            color: #00AA13;
        }

        .btn-lanjut {
            background-color: #8B0000;
            color: #ffffff;
            width: 100%;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 1px;
            border-radius: 25px;
            cursor: pointer;
            margin-top: 15px;
            transition: background 0.2s;
        }

        .btn-lanjut:hover {
            background-color: #660000;
        }

        /* Modal Pop-up CSS */
        .image-modal {
            display: none; 
            position: fixed; 
            z-index: 9999; 
            padding-top: 60px; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            border-radius: 10px;
            animation: zoomEffect 0.3s;
        }

        @keyframes zoomEffect {
            from {transform:scale(0)} 
            to {transform:scale(1)}
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <form action="proses_pembayaran.php" method="POST">
        <input type="hidden" name="id_transaksi" value="<?= $id_transaksi; ?>">
        
        <!-- 1. DATA PENGIRIM -->
        <div class="section-box user-info">
            <div class="section-title">Data Pengirim</div>
            <p class="name"><?= htmlspecialchars($nama_pengirim); ?></p>
            <p><?= htmlspecialchars($kontak_pengirim); ?></p>
        </div>

        <!-- 2. DATA PENERIMA -->
        <div class="section-box user-info">
            <div class="section-title">Data Penerima</div>
            <p class="name"><?= htmlspecialchars($nama_penerima); ?></p>
            <p><?= htmlspecialchars($kontak_penerima); ?></p>
        </div>

        <!-- 3. FOTO & DETAIL RENTAL LOKER -->
        <div class="section-box">
            <div class="section-title">Detail Loker & Barang (Klik gambar untuk memperbesar)</div>
            <div class="item-detail-wrapper">
                <img id="myImg" src="<?= htmlspecialchars($foto_barang); ?>" alt="Foto Barang" class="img-barang" onerror="this.src='https://placehold.co/100x100?text=Foto+Barang'">
                
                <div class="item-text">
                    <p class="title">Locker yang Anda sewa <?= htmlspecialchars($angka_durasi . ' ' . $satuan_durasi); ?> (Unit <?= htmlspecialchars($unit_loker); ?>)</p>
                    <p class="time-info">Mulai: <span class="time-badge"><?= $jam_mulai; ?> WITA</span></p>
                    <p class="time-info">Berakhir: <span class="time-badge"><?= $jam_berakhir; ?> WITA</span></p>
                    <p style="margin: 5px 0 0 0; font-size: 13px; font-weight: 600; color: #8B0000;">Total: Rp <?= number_format($total_harga, 0, ',', '.'); ?></p>
                </div>
            </div>
        </div>

        <!-- 4. PILIHAN METODE PEMBAYARAN -->
        <div class="payment-method-title">Metode Pembayaran</div>

        <div class="payment-option">
            <input type="radio" id="dana" name="metode_bayar" value="DANA" checked onclick="toggleVA(false)">
            <label for="dana">DANA</label>
        </div>

        <div class="payment-option">
            <input type="radio" id="gopay" name="metode_bayar" value="GOPAY" onclick="toggleVA(false)">
            <label for="gopay">GoPay</label>
        </div>

        <div class="payment-option">
            <input type="radio" id="ovo" name="metode_bayar" value="OVO" onclick="toggleVA(false)">
            <label for="ovo">OVO</label>
        </div>

        <!-- Opsi Utama VA -->
        <div class="payment-option">
            <input type="radio" id="va" name="metode_bayar" value="MANDIRI_VA" onclick="toggleVA(true)">
            <label for="va">Transfer Virtual Account</label>
        </div>

        <!-- TAMPILAN TERBARU: Sub-Pilihan Bank bergaya Kotak Aktif Hijau (Tanpa Bulatan Radio) -->
        <div id="vaSubMenu" class="va-sub-menu">
            <div class="sub-option">
                <input type="radio" id="va_mandiri" name="metode_bayar_sub" value="MANDIRI_VA" checked onclick="setVAValue('MANDIRI_VA')">
                <label for="va_mandiri">Bank Mandiri</label>
            </div>
            <div class="sub-option">
                <input type="radio" id="va_bca" name="metode_bayar_sub" value="BCA_VA" onclick="setVAValue('BCA_VA')">
                <label for="va_bca">Bank BCA</label>
            </div>
            <div class="sub-option">
                <input type="radio" id="va_bni" name="metode_bayar_sub" value="BNI_VA" onclick="setVAValue('BNI_VA')">
                <label for="va_bni">Bank BNI</label>
            </div>
        </div>

        <button type="submit" class="btn-lanjut">LANJUT</button>
    </form>
</div>

<!-- CONTAINER STRUCTURE POP-UP MODAL -->
<div id="myModal" class="image-modal">
  <span class="close-modal">&times;</span>
  <img class="modal-content" id="imgModal">
</div>

<!-- JAVASCRIPT -->
<script>
function toggleVA(show) {
    var subMenu = document.getElementById("vaSubMenu");
    if (show) {
        subMenu.style.display = "block";
        document.getElementById("va").value = document.querySelector('input[name="metode_bayar_sub"]:checked').value;
    } else {
        subMenu.style.display = "none";
        document.getElementById("va").value = "MANDIRI_VA"; 
    }
}

function setVAValue(val) {
    document.getElementById("va").value = val;
}

var modal = document.getElementById("myModal");
var img = document.getElementById("myImg");
var modalImg = document.getElementById("imgModal");
var span = document.getElementsByClassName("close-modal")[0];

img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
}
span.onclick = function() { modal.style.display = "none"; }
modal.onclick = function(event) { if (event.target == modal) { modal.style.display = "none"; } }
</script>

</body>
</html>