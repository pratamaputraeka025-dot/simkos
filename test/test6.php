<?php
// Fungsi untuk menghitung tunjangan anak
function hitungTunjangan($gapok, $jumlah_anak) {
    if ($jumlah_anak > 3) {
        return 0.01 * $gapok; // 1% dari gapok
    } elseif ($jumlah_anak < 3) {
        return 0.02 * $gapok; // 2% dari gapok
    } else {
        // Untuk anak = 3, asumsikan 2%
        return 0.02 * $gapok;
    }
}

// Fungsi untuk menghitung total
function hitungTotal($gapok, $tunjangan_anak) {
    return $gapok + $tunjangan_anak;
}

// Proses form jika disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $gapok = (float) $_POST['gapok'];
    $jumlah_anak = (int) $_POST['jumlah_anak'];
    
    $tunjangan = hitungTunjangan($gapok, $jumlah_anak);
    $total = hitungTotal($gapok, $tunjangan);
    
    // Tampilkan hasil
    echo "<h2>Hasil Perhitungan</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Nama</th><th>Gapok</th><th>Jumlah Anak</th><th>Tunjangan Anak</th><th>Total</th></tr>";
    echo "<tr>";
    echo "<td>" . htmlspecialchars($nama) . "</td>";
    echo "<td>" . number_format($gapok, 0, ',', '.') . "</td>";
    echo "<td>" . $jumlah_anak . "</td>";
    echo "<td>" . number_format($tunjangan, 0, ',', '.') . "</td>";
    echo "<td>" . number_format($total, 0, ',', '.') . "</td>";
    echo "</tr>";
    echo "</table>";
    echo "<br><a href=''>Hitung Lagi</a>";
} else {
    // Tampilkan form
    ?>
    <h2>Menghitung Gaji</h2>
    <form method="post" action="">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required><br><br>
        
        <label for="gapok">Gapok:</label>
        <input type="number" id="gapok" name="gapok" required><br><br>
        
        <label for="jumlah_anak">Jumlah Anak:</label>
        <input type="number" id="jumlah_anak" name="jumlah_anak" required><br><br>
        
        <input type="submit" value="Hitung">
    </form>
    <?php
}
?>