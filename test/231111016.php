<!-- 
NIM   : 231111016
NAMA  : Eka Pratama Putra
-->

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cicilan Kredit Pinjaman</title>
</head>
<body align="center">
    <h1>Cicilan Kredit Pinjaman</h1>
    <form method="GET" action="">
        <label for="pokok">Jumlah Pinjaman (Pokok) (Rp):</label>
        <input type="number" id="pokok" name="pokok" placeholder=" " required>
        <br><br>

        <label for="bunga">Suku Bunga Tahunan (%):</label>
        <input type="number" id="bunga" name="bunga" step="0.01" placeholder=" " required>
        <br><br>

        <label for="tenor">Tenor Pinjaman (Bulan):</label>
        <input type="number" id="tenor" name="tenor" placeholder=" " required>
        <br><br>

        <button type="submit" name="submit">Hitung Cicilan</button>
        <hr>
    </form>

    <?php
    if (isset($_GET['submit'])) {
     
        $pokok = (float) $_GET['pokok'];
        $bunga_tahunan = (float) $_GET['bunga'];
        $tenor_bulan = (int) $_GET['tenor'];

    
        if ($pokok <= 0 || $bunga_tahunan < 0 || $tenor_bulan <= 0) {
            echo "<div class='result'>Error: Masukkan nilai yang valid (pokok > 0, bunga >= 0, tenor > 0).</div>";
        } else {
  
            $bunga_bulanan = $bunga_tahunan / 100 / 12;
            $bunga_per_bulan = $pokok * $bunga_bulanan;
            $cicilan_pokok_per_bulan = $pokok / $tenor_bulan;
            $total_cicilan_per_bulan = $cicilan_pokok_per_bulan + $bunga_per_bulan;
            $total_pembayaran = $total_cicilan_per_bulan * $tenor_bulan;

  
            echo "<div class='hresult'>";
            echo "<h2>Rincian Cicilan</h2>";
            echo "<p>Jumlah Pinjaman (Pokok): Rp " . number_format($pokok, 0, ',', '.') . "</p>";
            echo "<p>Suku Bunga Tahunan: " . $bunga_tahunan . "%</p>";
            echo "<p>Tenor Pinjaman: " . $tenor_bulan . " bulan</p>"; 
            echo "<hr>";
            echo "<h2>Hasil Perhitungan Cicilan</h2>";
            echo "<p>Bunga per Bulan: Rp " . number_format($bunga_per_bulan, 0, ',', '.') . "</p>";
            echo "<p>Cicilan Pokok per Bulan: Rp " . number_format($cicilan_pokok_per_bulan, 0, ',', '.') . "</p>";
            echo "<p><strong>Total Cicilan per Bulan: Rp " . number_format($total_cicilan_per_bulan, 0, ',', '.') . "</strong></p>";
            echo "<p>Total Pembayaran Selama Tenor: Rp " . number_format($total_pembayaran, 0, ',', '.') . "</p>";
            echo "</div>";
        }
    }
    ?>
</body>
</html>
