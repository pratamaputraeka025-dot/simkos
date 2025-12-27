<?php // Definisi function untuk menghitung luas bujur sangkar
function hitungLuasBujurSangkar($sisi)
{
    return $sisi * $sisi;
}
// Definisi procedure untuk menampilkan hasil function tampilkanHasil($hasil)
function tampilkanHasil($hasil)
{
    echo "<h3> Hasil Perhitungan </h3>";
    echo "Luas Bujur sangkar dengan sisi {$hasil['sisi']} adalah: {$hasil['luas']}";
}

// Proses data form yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sisi = $_POST['sisi'];

    // Validasi input
    if (is_numeric($sisi) && $sisi > 0) {
        $luas = hitungLuasBujurSangkar($sisi);
        tampilkanHasil(['sisi' => $sisi, 'luas' => $luas]);
    } else {
        echo "Input tidak valid. Masukan angka positif untuk sisi.";
    }
} else {
    echo "Silahkan isi form terlebih dahulu.";
}
?>