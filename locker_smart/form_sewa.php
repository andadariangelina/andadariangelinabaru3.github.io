<?php
// Menangkap data dari URL yang dikirim oleh detail_locker.php
$id_lokasi = isset($_GET['id']) ? $_GET['id'] : '';
$unit = isset($_GET['unit']) ? $_GET['unit'] : '';

if (empty($id_lokasi) || empty($unit)) {
    header("Location: pembayaran.php?id=" . $id_terakhir);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengiriman - Smart Locker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        .form-container h2 { text-align: center; }
        .unit-info { text-align: center; margin-bottom: 20px; }
        
        /* Menggunakan class visual-disabled agar tombol bisa diklik untuk memicu getar */
        .btn-konfirmasi.visual-disabled {
            background-color: #cccccc !important;
            color: #666666 !important;
            cursor: not-allowed;
            opacity: 0.7;
            border: none;
        }
        
        /* Styling untuk wrapper password dan ikon mata */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            width: 100%;
            padding-right: 40px; /* Beri jarak untuk ikon mata */
            box-sizing: border-box;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            cursor: pointer;
            color: #666;
            user-select: none;
            font-size: 1.2em;
        }

        /* Styling untuk Kotak Syarat & Ketentuan */
        .terms-box {
            width: 100%;
            height: 150px;
            padding: 12px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow-y: scroll;
            font-size: 11px;
            color: #4a5568;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        .terms-group {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
            font-weight: 600;
            color: #2d3748;
        }
        .terms-group input {
            width: auto;
            margin-right: 10px;
        }

        /* Tanda bintang merah untuk penanda wajib diisi */
        .required-star {
            color: red;
            margin-left: 3px;
            font-weight: bold;
        }

        /* Efek Animasi Goyang (Shake) */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        .shake-input {
            animation: shake 0.4s ease-in-out;
            border: 2px solid red !important;
            background-color: #fff5f5;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Lengkapi Data Pengiriman</h2>
    <p class="unit-info">Anda memilih: <span style="color: #8B0000;">Unit <?= htmlspecialchars($unit); ?></span></p>

    <form id="rentalForm" action="proses_sewa.php" method="POST" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="id_lokasi" value="<?= htmlspecialchars($id_lokasi); ?>">
        <input type="hidden" name="nomor_unit" value="<?= htmlspecialchars($unit); ?>">
        <input type="hidden" id="unit_loker" value="<?= htmlspecialchars($unit); ?>">

        <div class="section-title">1. DATA PENGIRIM</div>
        <label>Nama Pengirim<span class="required-star">*</span></label>
        <input type="text" name="nama_pengirim" placeholder="Nama lengkap pengirim" required>
        
        <label>No. Telp / Email Pengirim<span class="required-star">*</span></label>
        <input type="text" name="kontak_pengirim" placeholder="Contoh: 0812xxx atau email@domain.com" required>

        <div class="section-title">2. DATA PENERIMA</div>
        <label>Nama Penerima<span class="required-star">*</span></label>
        <input type="text" name="nama_penerima" placeholder="Nama lengkap penerima" required>
        
        <label>No. Telp / Email Penerima (Untuk Notifikasi)<span class="required-star">*</span></label>
        <input type="text" name="kontak_penerima" placeholder="Wajib diisi untuk kirim kode loker" required>

        <div class="section-title">3. DATA PAKET / BARANG</div>
        <div class="grid-input">
            <div>
                <label>Nama / Jenis Barang<span class="required-star">*</span></label>
                <input type="text" name="jenis_barang" placeholder="Misal: Elektronik, Dokumen" required>
            </div>
            <div>
                <label>Durasi Penyimpanan<span class="required-star">*</span></label>
                <div class="input-combined">
                    <input type="number" id="angka_durasi" name="angka_durasi" placeholder="0" min="1" required>
                    <select name="satuan_durasi" id="satuan_durasi" required>
                        <option value="Jam">Jam</option>
                        <option value="Hari">Hari</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
                <div style="margin-top: 10px; font-weight: 600; color: #8B0000; font-size: 0.9em;">
                    Estimasi Biaya: Rp <span id="total_biaya">0</span>
                </div>
            </div>
        </div>

        <!-- Bagian Deskripsi Barang diubah menjadi Wajib Diisi -->
        <label>Deskripsi Barang<span class="required-star">*</span></label>
        <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Tambahkan keterangan detail barang..." required></textarea>

        <label>Foto Barang (Format: JPG/PNG)<span class="required-star">*</span></label>
        <input type="file" name="foto_barang" id="foto_barang" accept="image/*" required>

        <label>Buat Password / Kode Akses Loker<span class="required-star">*</span></label>
        <div class="password-wrapper">
            <input type="password" name="password_loker" id="password_loker" placeholder="Contoh: kunci123" maxlength="12" required>
            <span class="toggle-password" onclick="togglePassword('password_loker', this)">👁️</span>
        </div>

        <label>Ulangi Password / Kode Akses Loker<span class="required-star">*</span></label>
        <div class="password-wrapper">
            <input type="password" id="konfirmasi_password" placeholder="Ketik ulang password" maxlength="12" required>
            <span class="toggle-password" onclick="togglePassword('konfirmasi_password', this)">👁️</span>
        </div>
        <small id="error_password" style="color: red; display: block; margin-bottom: 15px; font-weight: bold;">Password tidak sama!</small>
        <small style="display: block; margin-bottom: 20px; color: #666;">*Berikan password ini ke penerima/kurir untuk mengambil barang nantinya.</small>

        <label>Syarat & Ketentuan Penggunaan</label>
        <div class="terms-box">
            <strong>Pasal 1 Ketentuan Umum dan Fungsi IoT</strong><br>
            - Layanan Smart Locker adalah fasilitas penyimpanan sementara paket yang terintegrasi dengan website berbasis Internet of Things (IoT) untuk memfasilitasi pengiriman dan pengambilan barang.<br>
            - Akses membuka dan mengunci loker dilakukan secara otomatis melalui sistem website (menggunakan kode OTP/QR Code) yang dikirimkan secara privat kepada pihak yang berwenang.<br><br>

            <strong>Pasal 2 Hak dan Kewajiban Pengirim</strong><br>
            - Wajib mengisi data diri, data penerima, dan deskripsi barang secara akurat dan jujur pada website sebelum menggunakan loker.<br>
            - Dilarang keras memasukkan barang yang bertentangan dengan hukum Indonesia, termasuk namun tidak terbatas pada: narkotika, senjata api/tajam, bahan mudah meledak/terbakar, hewan, makanan yang cepat membusuk, atau barang hasil kejahatan.<br>
            - Bertanggung jawab penuh atas kerusakan loker atau paket milik orang lain yang disebabkan oleh kelalaian pengirim (misal: barang cair yang bocor).<br><br>

            <strong>Pasal 3 Hak dan Kewajiban Kurir</strong><br>
            - Wajib menjaga kerahasiaan kode akses loker yang diberikan oleh sistem dan dilarang membagikannya kepada pihak ketiga.<br>
            - Wajib memastikan loker telah tertutup dan terkunci sempurna setelah meletakkan atau mengambil paket.<br>
            - Berhak menolak melakukan pengiriman jika menemukan indikasi bahwa barang yang dimasukkan melanggar Pasal 2.<br><br>

            <strong>Pasal 4 Hak dan Kewajiban Penerima</strong><br>
            - Berhak mendapatkan notifikasi real-time dan kode akses (OTP/QR) setelah kurir memasukkan barang ke dalam loker.<br>
            - Wajib mengambil barang dalam batas waktu maksimal yang ditentukan oleh sistem (misal: 2x24 jam) demi asas keadilan pengguna lain yang membutuhkan loker.<br>
            - Jika melebihi batas waktu, Penyedia Layanan berhak memindahkan barang atau mengenakan denda kompensasi yang diatur kemudian.<br><br>

            <strong>Pasal 5 Tanggung Jawab Penyedia Layanan Ganti Rugi</strong><br>
            - Perlindungan Data Pribadi: Penyedia Layanan wajib melindungi data seluruh pihak sesuai dengan UU PDP dan dilarang menyebarkannya tanpa izin.<br>
            - Kegagalan Sistem IoT: Jika terjadi kegagalan sistem (mati listrik, bug website, loker macet) yang menyebabkan paket rusak atau terlambat diambil, Penyedia Layanan wajib memberikan kompensasi atau ganti rugi yang proporsional kepada pihak yang dirugikan, sepanjang bukan karena keadaan memaksa (Force Majeure).<br>
            - Batasan Ganti Rugi: Jika paket hilang/rusak di dalam loker akibat kegagalan sistem IoT, ganti rugi diberikan maksimal senilai harga barang yang dideklarasikan (atau kelipatan biaya layanan) sesuai dengan UU Perlindungan Konsumen.<br><br>

            <strong>Pasal 6 Hukum yang Berlaku dan Penyelesaian Sengketa</strong><br>
            - Syarat dan Ketentuan ini tunduk pada hukum yang berlaku di Republik Indonesia.<br>
            - Jika terjadi perselisihan antara para pihak, penyelesaian akan diutamakan melalui musyawarah mufakat demi mencapai keadilan bersama sebelum menempuh jalur hukum.
        </div>
        
        <div class="terms-group">
            <input type="checkbox" name="setuju_syarat" id="setuju_syarat" required>
            <label for="setuju_syarat">Saya telah membaca, memahami, dan menyetujui Syarat & Ketentuan yang berlaku.<span class="required-star">*</span></label>
        </div>

        <button type="submit" id="btnKonfirmasi" class="btn-konfirmasi visual-disabled">KONFIRMASI SEWA & KIRIM NOTIFIKASI</button>
    </form>
</div>

<script>
    const form = document.getElementById('rentalForm');
    const btnKonfirmasi = document.getElementById('btnKonfirmasi');
    // requiredInputs sekarang otomatis ikut mendeteksi textarea deskripsi karena memakai selector tag textarea[required]
    const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    const inputDurasi = document.getElementById('angka_durasi');
    const selectSatuan = document.getElementById('satuan_durasi');
    const displayHarga = document.getElementById('total_biaya');
    const unitLoker = document.getElementById('unit_loker').value;
    
    const pass1 = document.getElementById('password_loker');
    const pass2 = document.getElementById('konfirmasi_password');
    const errorMsg = document.getElementById('error_password');
    const chkSyarat = document.getElementById('setuju_syarat');

    function togglePassword(fieldId, icon) {
        const field = document.getElementById(fieldId);
        if (field.type === 'password') {
            field.type = 'text';
            icon.textContent = '👁';
        } else {
            field.type = 'password';
            icon.textContent = '⊘';
        }
    }

    function hitungHarga() {
        let durasi = parseInt(inputDurasi.value) || 0;
        let satuan = selectSatuan.value;
        let hargaPerJam = (unitLoker === '01') ? 10000 : 5000;
        
        let total = 0;
        if(satuan === "Jam") {
            total = durasi * hargaPerJam;
        } else if(satuan === "Hari") {
            total = durasi * 24 * hargaPerJam;
        } else if(satuan === "Minggu") {
            total = durasi * 168 * hargaPerJam;
        }
        
        displayHarga.innerText = total.toLocaleString('id-ID');
    }

    function validateForm() {
        let allFilled = true;
        
        requiredInputs.forEach(input => {
            if (input.type === 'file' && input.files.length === 0) allFilled = false;
            else if (input.value.trim() === "") allFilled = false;
        });

        if (!chkSyarat.checked) {
            allFilled = false;
        }

        if (pass1.value !== pass2.value && pass2.value !== "") {
            errorMsg.style.display = 'block';
            allFilled = false;
        } else {
            errorMsg.style.display = 'none';
        }

        if (pass1.value === "" || pass1.value !== pass2.value) {
            allFilled = false;
        }

        if (allFilled) {
            btnKonfirmasi.classList.remove('visual-disabled');
        } else {
            btnKonfirmasi.classList.add('visual-disabled');
        }

        hitungHarga();
        return allFilled;
    }

    requiredInputs.forEach(input => {
        input.addEventListener('input', validateForm);
        input.addEventListener('change', validateForm);
    });
    
    pass1.addEventListener('input', validateForm);
    pass2.addEventListener('input', validateForm);
    chkSyarat.addEventListener('change', validateForm);

    inputDurasi.addEventListener('input', hitungHarga);
    selectSatuan.addEventListener('change', hitungHarga);

    // Proses klik submit dan pendeteksian getar
    form.addEventListener('submit', function(e) {
        let isFormValid = validateForm(); 
        let firstInvalidInput = null;

        if (pass1.value !== pass2.value) {
            if (!firstInvalidInput) firstInvalidInput = pass2;
        }

        requiredInputs.forEach(input => {
            if (input.type === 'checkbox' && !input.checked) {
                if (!firstInvalidInput) firstInvalidInput = input;
            } else if (input.value.trim() === "") {
                if (!firstInvalidInput) firstInvalidInput = input;
            }
        });

        if (!isFormValid || firstInvalidInput) {
            e.preventDefault(); 
            
            if (firstInvalidInput) {
                firstInvalidInput.focus();
                firstInvalidInput.classList.add('shake-input');
                
                setTimeout(() => {
                    firstInvalidInput.classList.remove('shake-input');
                }, 400);
            }
        }
    });
    
    // Jalankan validasi sekali di awal biar tombol langsung abu-abu saat halaman dimuat
    validateForm();
</script>

</body>
</html>