<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
</head>
<body class="body-riwayat">

    <div class="full-page-container">
        <!-- Navigasi tetap di pojok kiri atas -->
        <div class="top-nav">
            <a href="index.php">← Kembali ke Beranda</a>
        </div>

        <div class="center-content">
            <h1 class="history-title-center">Riwayat Saya</h1>
            <hr class="header-line-center">

            <!-- Search Bar Center -->
            <div class="search-section-center">
                <div class="search-bar">
                    <input type="text" placeholder="Cari berdasarkan nama...">
                    <button class="btn-search">🔍</button>
                </div>
            </div>

            <!-- Tampilan Kosong Center -->
            <div class="empty-state-full">
                <div class="empty-illustration">
                    <svg width="180" height="180" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="100" cy="100" r="70" fill="#f2f2f2"/>
                        <rect x="70" y="50" width="60" height="85" rx="5" fill="#FFD700" fill-opacity="0.2" stroke="#eec131" stroke-width="2"/>
                        <rect x="80" y="45" width="40" height="15" rx="3" fill="#eec131"/>
                        <line x1="85" y1="75" x2="115" y2="75" stroke="#ccc" stroke-width="3" stroke-linecap="round"/>
                        <line x1="85" y1="90" x2="115" y2="90" stroke="#ccc" stroke-width="3" stroke-linecap="round"/>
                        <line x1="85" y1="105" x2="105" y2="105" stroke="#ccc" stroke-width="3" stroke-linecap="round"/>
                        <path d="M125 150L155 120L165 130L135 160L125 150Z" fill="#80cbc4"/>
                        <path d="M120 155L125 150L135 160L130 165L120 155Z" fill="#4f9a94"/>
                    </svg>
                </div>
                <p class="empty-text">Belum ada riwayat</p>
            </div>
        </div>
    </div>

</body>
</html>