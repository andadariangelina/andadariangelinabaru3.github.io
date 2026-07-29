<?php
$id_sewa = isset($_GET['id']) ? $_GET['id'] : '0';

// Paksa browser untuk tidak menyimpan cache di sisi server
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Real-Time Loker</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <style>
        body { font-family: 'Poppins', sans-serif; text-align: center; padding: 40px; background-color: #f4f4f4; }
        .qr-card { background: white; padding: 30px; border-radius: 20px; display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .qr-image { margin: 20px 0; border: 10px solid #f9f9f9; border-radius: 10px; width: 250px; height: 250px; }
        #timer { color: #d9534f; font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>

    <div class="qr-card">
        <h2 style="color: #28a745;">Akses Loker Aktif</h2>
        <p id="timer">Update dalam: <span id="countdown">60</span>s</p>
        
        <img id="qr-code-img" class="qr-image" src="" alt="Generating QR Code...">
        
        <p style="font-size: 14px; color: #666;">Scan pada kamera loker. Kode berubah tiap menit.</p>
    </div>

    <script>
        const idSewa = "<?php echo $id_sewa; ?>";
        const qrImg = document.getElementById('qr-code-img');
        const countdownElement = document.getElementById('countdown');
        let timeLeft = 60;

        function updateQR() {
            // Membuat token waktu (Jam dan Menit)
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const tokenWaktu = hours + minutes;

            // Data yang akan masuk ke QR
            const isiBarcode = "LOKER-" + idSewa + "-" + tokenWaktu;

            // Cache Buster (menggunakan milidetik agar URL selalu unik bagi browser)
            const cacheBuster = now.getTime();

            // Ganti Source Gambar 
            qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(isiBarcode)}&v=${cacheBuster}`;
            
            console.log("QR Updated: " + isiBarcode);
        }

        // Jalankan fungsi update pertama kali
        updateQR();

        // Timer mundur
        setInterval(function() {
            timeLeft--;
            countdownElement.innerText = timeLeft;

            if (timeLeft <= 0) {
                timeLeft = 60; // Reset timer
                updateQR();    // Update gambar QR tanpa reload halaman
            }
        }, 1000);
    </script>
</body>
</html>