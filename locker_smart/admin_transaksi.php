<?php
session_start();
include "koneksi.php";

// Proteksi Halaman Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$data_transaksi = [];

// Kueri gabungan antara riwayat_transaksi dan penyewaan agar data lama dan baru saling melengkapi
$query = mysqli_query($conn, "SELECT r.*, p.jenis_barang, p.deskripsi_barang, p.foto_barang 
                              FROM riwayat_transaksi r 
                              LEFT JOIN penyewaan p ON r.id_sewa = p.id_sewa 
                              ORDER BY r.id_transaksi DESC");

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $data_transaksi[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Riwayat Transaksi - Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        nav { background-color: #8B0000; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { color: #FFD700; font-weight: 700; font-size: 20px; text-decoration: none; }
        .container { max-width: 1250px; margin: 40px auto; padding: 0 20px; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #8B0000; text-decoration: none; font-weight: bold; }
        
        .table-wrapper { overflow-x: auto; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 1100px; }
        th, td { padding: 12px 10px; text-align: left; font-size: 12px; border-bottom: 1px solid #eee; }
        th { background-color: #8B0000; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .no-data { text-align: center; color: #999; padding: 30px; background: white; border-radius: 8px; }
        small { color: #666; display: block; font-size: 10px; }
    </style>
</head>
<body>

    <nav>
        <a href="admin_dashboard.php" class="logo">📊 REKAP LOG TRANSAKSI</a>
    </nav>

    <div class="container">
        <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        <h2>Semua Riwayat Transaksi Pengguna</h2>
        <p style="color: #666;">Berikut adalah data rekap log penyewaan loker oleh para user sesuai database.</p>

        <?php if (empty($data_transaksi)): ?>
            <div class="no-data">
                📭 Belum ada data transaksi penyewaan di database kamu saat ini.
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Penyewa</th>
                            <th>No Loker</th>
                            <th>Daerah / Lokasi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Detail Barang</th>
                            <th>Durasi Sewa</th>
                            <th>Jadwal Sewa (Mulai s/d Selesai)</th>
                            <th>Waktu Diambil</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_transaksi as $tx): ?>
                            <tr>
                                <td><?= $tx['id_transaksi']; ?></td>
                                <td><?= htmlspecialchars($tx['penyewa'] ?? '-'); ?></td>
                                <td>Loker <?= htmlspecialchars(str_replace('L', '', $tx['no_loker']) ?? '-'); ?></td>
                                <td><?= htmlspecialchars($tx['lokasi'] ?? '-'); ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($tx['pengirim'] ?? '-'); ?></strong>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($tx['penerima'] ?? '-'); ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($tx['jenis_barang'] ?? '-'); ?>
                                    <small><?= htmlspecialchars($tx['deskripsi_barang'] ?? '-'); ?></small>
                                </td>
                                <td><?= htmlspecialchars($tx['durasi'] ?? '-'); ?></td>
                                <td>
                                    <?php if (!empty($tx['waktu_mulai']) && !empty($tx['waktu_selesai'])): ?>
                                        <?= date('d M Y H:i', strtotime($tx['waktu_mulai'])); ?> <br>s/d<br> <?= date('d M Y H:i', strtotime($tx['waktu_selesai'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($tx['waktu_diambil'])): ?>
                                        <span style="color: #2f855a; font-weight: 600;"><?= date('d M Y H:i', strtotime($tx['waktu_diambil'])); ?></span>
                                    <?php else: ?>
                                        <span style="color: #c53030; font-weight: 600;">Belum Diambil</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($tx['foto_barang'])): ?>
                                        <a href="uploads/<?= $tx['foto_barang']; ?>" target="_blank" style="color:#8B0000; font-weight:bold;">Lihat</a>
                                    <?php else: ?> - <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>