<!DOCTYPE html> <!-- Deklarasi dokumen HTML5 -->
<html lang="id"> <!-- Elemen root HTML dengan bahasa Indonesia -->
<head>
    <meta charset="UTF-8"> <!-- Mengatur encoding karakter ke UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Membuat halaman responsif di perangkat mobile -->
    <title>Kalkulator Cicilan Kredit Pinjaman</title> <!-- Judul halaman di tab browser -->
    <style> <!-- CSS inline untuk styling -->
        body { font-family: Arial, sans-serif; margin: 20px; } <!-- Styling body: font dan margin -->
        form { max-width: 400px; margin: auto; } <!-- Styling form: lebar maksimal dan pusat -->
        label { display: block; margin-top: 10px; } <!-- Styling label: blok dan margin atas -->
        input { width: 100%; padding: 8px; margin-top: 5px; } <!-- Styling input: lebar penuh, padding, margin -->
        button { margin-top: 20px; padding: 10px; width: 100%; background-color: #4CAF50; color: white; border: none; cursor: pointer; } <!-- Styling button: margin, padding, warna hijau -->
        button:hover { background-color: #45a049; } <!-- Styling hover button: warna hijau gelap -->
        .result { margin-top: 20px; padding: 10px; background-color: #f0f0f0; border: 1px solid #ccc; } <!-- Styling div hasil: margin, padding, background abu -->
    </style>
</head>
<body>
    <h1>Kalkulator Cicilan Kredit Pinjaman</h1> <!-- Judul utama halaman -->
    <form method="GET" action=""> <!-- Formulir dengan method GET, action kosong (ke file sendiri) -->
        <label for="pokok">Jumlah Pinjaman (Pokok) (Rp):</label> <!-- Label untuk input pokok -->
        <input type="number" id="pokok" name="pokok" placeholder="Contoh: 10000000" required> <!-- Input angka untuk pokok, required -->

        <label for="bunga">Suku Bunga Tahunan (%):</label> <!-- Label untuk input bunga -->
        <input type="number" id="bunga" name="bunga" step="0.01" placeholder="Contoh: 10" required> <!-- Input angka untuk bunga, step desimal, required -->

        <label for="tenor">Tenor Pinjaman (Bulan):</label> <!-- Label untuk input tenor -->
        <input type="number" id="tenor" name="tenor" placeholder="Contoh: 12" required> <!-- Input angka untuk tenor, required -->

        <button type="submit" name="submit">Hitung Cicilan</button> <!-- Tombol submit dengan name 'submit' -->
    </form>

    <?php // Tag pembuka PHP
    if (isset($_GET['submit'])) { // Cek apakah tombol submit diklik (parameter 'submit' ada di GET)
        // Ambil nilai dari form
        $pokok = (float) $_GET['pokok']; // Ambil dan ubah 'pokok' ke float
        $bunga_tahunan = (float) $_GET['bunga']; // Ambil dan ubah 'bunga' ke float
        $tenor_bulan = (int) $_GET['tenor']; // Ambil dan ubah 'tenor' ke integer

        // Validasi input
        if ($pokok <= 0 || $bunga_tahunan < 0 || $tenor_bulan <= 0) { // Jika input tidak valid (pokok <=0, bunga <0, tenor <=0)
            echo "<div class='result'>Error: Masukkan nilai yang valid (pokok > 0, bunga >= 0, tenor > 0).</div>"; // Tampilkan pesan error
        } else { // Jika valid, lanjut perhitungan
            // Hitung Suku Bunga Bulanan
            $bunga_bulanan = $bunga_tahunan / 100 / 12; // Bunga bulanan = (bunga tahunan / 100) / 12

            // Hitung Bunga per Bulan
            $bunga_per_bulan = $pokok * $bunga_bulanan; // Bunga per bulan = pokok * bunga bulanan (metode flat)

            // Hitung Cicilan Pokok per Bulan
            $cicilan_pokok_per_bulan = $pokok / $tenor_bulan; // Cicilan pokok per bulan = pokok / tenor bulan

            // Hitung Total Cicilan per Bulan
            $total_cicilan_per_bulan = $cicilan_pokok_per_bulan + $bunga_per_bulan; // Total cicilan = cicilan pokok + bunga per bulan

            // Hitung Total Pembayaran
            $total_pembayaran = $total_cicilan_per_bulan * $tenor_bulan; // Total pembayaran = cicilan per bulan * tenor bulan

            // Tampilkan hasil
            echo "<div class='result'>"; // Buka div hasil
            echo "<h2>Hasil Perhitungan</h2>"; // Judul hasil
            echo "<p>Jumlah Pinjaman (Pokok): Rp " . number_format($pokok, 0, ',', '.') . "</p>"; // Tampilkan pokok dengan format Rupiah
            echo "<p>Suku Bunga Tahunan: " . $bunga_tahunan . "%</p>"; // Tampilkan bunga tahunan
            echo "<p>Tenor Pinjaman: " . $tenor_bulan . " bulan</p>"; // Tampilkan tenor
            echo "<p>Bunga per Bulan: Rp " . number_format($bunga_per_bulan, 0, ',', '.') . "</p>"; // Tampilkan bunga per bulan
            echo "<p>Cicilan Pokok per Bulan: Rp " . number_format($cicilan_pokok_per_bulan, 0, ',', '.') . "</p>"; // Tampilkan cicilan pokok
            echo "<p><strong>Total Cicilan per Bulan: Rp " . number_format($total_cicilan_per_bulan, 0, ',', '.') . "</strong></p>"; // Tampilkan total cicilan (tebal)
            echo "<p>Total Pembayaran Selama Tenor: Rp " . number_format($total_pembayaran, 0, ',', '.') . "</p>"; // Tampilkan total pembayaran
            echo "</div>"; // Tutup div hasil
        }
    }
    ?> <!-- Tag penutup PHP -->
</body>
</html>
