<?php
session_start();
include "koneksi.php";

// Menangkap data dari form secara lengkap
$id_lokasi        = isset($_POST['id_lokasi']) ? $_POST['id_lokasi'] : '';
$unit             = isset($_POST['nomor_unit']) ? $_POST['nomor_unit'] : ''; 
$nama_pengirim    = isset($_POST['nama_pengirim']) ? $_POST['nama_pengirim'] : '';
$kontak_pengirim  = isset($_POST['kontak_pengirim']) ? $_POST['kontak_pengirim'] : ''; // Tambahan kontak pengirim
$nama_penerima    = isset($_POST['nama_penerima']) ? $_POST['nama_penerima'] : '';   // Tambahan nama penerima
$kontak_penerima  = isset($_POST['kontak_penerima']) ? $_POST['kontak_penerima'] : '';

$durasi           = isset($_POST['angka_durasi']) ? (int)$_POST['angka_durasi'] : 0;
$satuan           = isset($_POST['satuan_durasi']) ? $_POST['satuan_durasi'] : 'Jam';
$text_durasi      = $durasi . " " . $satuan;

$nama_daerah = "Lokasi " . $id_lokasi; 

$harga_per_jam = ($unit == '01') ? 10000 : 5000;
$total_biaya = 0;

if($satuan == "Jam") {
    $total_biaya = $durasi * $harga_per_jam;
} else if($satuan == "Hari") {
    $total_biaya = $durasi * 24 * $harga_per_jam;
} else if($satuan == "Minggu") {
    $total_biaya = $durasi * 168 * $harga_per_jam;
}

$_SESSION['total_bayar'] = $total_biaya;
$password_loker = isset($_POST['password_loker']) ? $_POST['password_loker'] : '';

// --- PROSES UPLOAD FOTO BARANG ---
$foto_nama_baru = "default_barang.png"; // Default jika gagal upload
if (isset($_FILES['foto_barang']) && $_FILES['foto_barang']['error'] == 0) {
    $nama_file = $_FILES['foto_barang']['name'];
    $tmp_file  = $_FILES['foto_barang']['tmp_name'];
    
    // Pastikan folder 'uploads' sudah dibuat di htdocs/locker_smart/uploads
    $folder_tujuan = "uploads/";
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0777, true);
    }
    
    // Beri nama unik agar tidak bentrok
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $foto_nama_baru = time() . "_" . rand(100, 999) . "." . $ekstensi;
    
    move_uploaded_file($tmp_file, $folder_tujuan . $foto_nama_baru);
}
// ---------------------------------

// 1. Simpan ke tabel penyewaan (Pastikan kolom-kolom ini ada di struktur database penyewaan kamu!)
// Jika kolom nama_penerima, kontak_pengirim, dll belum ada di phpMyAdmin, kamu bisa sesuaikan urutannya.
$query_simpan = "INSERT INTO penyewaan (id_lokasi, nomor_locker, nama_user, kontak_pengirim, nama_penerima, email_user, total_harga, password_loker, foto_barang, angka_durasi, satuan_durasi) 
                 VALUES ('$id_lokasi', '$unit', '$nama_pengirim', '$kontak_pengirim', '$nama_penerima', '$kontak_penerima', '$total_biaya', '$password_loker', '$foto_nama_baru', '$durasi', '$satuan')";
mysqli_query($conn, $query_simpan);

$id_terakhir = mysqli_insert_id($conn);
$_SESSION['id_sewa_tergithub'] = $id_terakhir;

// 2. Perhitungan Waktu
date_default_timezone_set('Asia/Makassar'); 
$waktu_mulai = date('Y-m-d H:i:s');

$batas_waktu = date('Y-m-d H:i:s');
if ($satuan == 'Jam') {
    $batas_waktu = date('Y-m-d H:i:s', strtotime("+$durasi hours"));
} else if ($satuan == 'Hari') {
    $batas_waktu = date('Y-m-d H:i:s', strtotime("+$durasi days"));
} else if ($satuan == 'Minggu') {
    $batas_waktu = date('Y-m-d H:i:s', strtotime("+" . ($durasi * 7) . " days"));
}

// 3. Simpan ke tabel riwayat transaksi log
$query_log = "INSERT INTO riwayat_transaksi (id_sewa, penyewa, no_loker, pengirim, penerima, durasi, lokasi, waktu_mulai, waktu_selesai, waktu) 
              VALUES ('$id_terakhir', '$nama_pengirim', 'L$unit', '$nama_pengirim', '$nama_penerima', '$text_durasi', '$nama_daerah', '$waktu_mulai', '$batas_waktu', '$waktu_mulai')";
mysqli_query($conn, $query_log);

// 4. Update status locker utama
$locker_id = 'L' . $unit;
mysqli_query($conn, "UPDATE locker SET status = 'berisi', led_status = 'merah' WHERE locker_id = '$locker_id'");

// Notifikasi Email
$to = $kontak_penerima;
$subject = "Kode Akses Pengambilan Barang - Smart Locker";
$message = "Halo, Anda memiliki paket/barang yang dititipkan pada Smart Locker.\n\n"
         . "Detail Loker:\n"
         . "Nomor Unit Loker : L" . $unit . "\n"
         . "Password/Kode Akses : " . $password_loker . "\n"
         . "Batas Waktu Pengambilan : " . $batas_waktu . "\n\n"
         . "Silakan ambil barang sebelum batas waktu tersebut.";
$headers = "From: no-reply@smartlocker.com";

@mail($to, $subject, $message, $headers);

echo "<script>
    alert('Data Berhasil Disimpan!');
    window.location='pembayaran.php?id=$id_terakhir';
</script>";
?>