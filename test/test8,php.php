<?php
echo "<div align='center'>";
echo "<h1>Warung Sate Madura Taiye</h1>";
echo "<h2>Form Pemesanan</h2>";

echo "<form method='get' action=''>";
echo "<table border='0' cellpadding='' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr><td>Sate Ayam:</td><td><input type='number' name='sate_ayam' min='0' style='width: 100px;'> porsi</td></tr>";
echo "<tr><td>Sate Kambing:</td><td><input type='number' name='sate_kambing' min='0' style='width: 100px;'> porsi</td></tr>";
echo "<tr><td>Lontong:</td><td><input type='number' name='lontong' min='0' style='width: 100px;'> bungkus</td></tr>";
echo "<tr><td>Nasi:</td><td><input type='number' name='nasi' min='0' style='width: 100px;'> porsi</td></tr>";
echo "<tr><td><input type='submit' value='Pesan' style='padding: 5px 10px;'></td></tr>";
echo "</table>";
echo "</form>";

if (isset($_GET['sate_ayam'])) {
    $sate_ayam = $_GET['sate_ayam'];
    $sate_kambing = $_GET['sate_kambing'];
    $lontong = $_GET['lontong'];
    $nasi = $_GET['nasi'];
	
    $harga_ayam = 15000;
    $harga_kambing = 25000;
    $harga_lontong = 2000;
    $harga_nasi = 5000;

    $total_ayam = $sate_ayam * $harga_ayam;
    $total_kambing = $sate_kambing * $harga_kambing;
    $total_lontong = $lontong * $harga_lontong;
    $total_nasi = $nasi * $harga_nasi;

    $total_bayar = $total_ayam + $total_kambing + $total_lontong + $total_nasi;

    echo "<hr>";
    echo "<h3>Hasil<br>Struk Pembayaran</h3>";
    echo "Sate Ayam: $sate_ayam porsi x Rp" . number_format($harga_ayam, 0, ',', '.') . " = Rp" . number_format($total_ayam, 0, ',', '.') . "<br>";
    echo "Sate Kambing: $sate_kambing porsi x Rp" . number_format($harga_kambing, 0, ',', '.') . " = Rp" . number_format($total_kambing, 0, ',', '.') . "<br>";
    echo "Lontong: $lontong bungkus x Rp" . number_format($harga_lontong, 0, ',', '.') . " = Rp" . number_format($total_lontong, 0, ',', '.') . "<br>";
    echo "Nasi: $nasi porsi x Rp" . number_format($harga_nasi, 0, ',', '.') . " = Rp" . number_format($total_nasi, 0, ',', '.') . "<br>";
    echo "<hr>";
    echo "<b>Total Bayar = Rp" . number_format($total_bayar, 0, ',', '.') . "</b><br><br>";
    echo "Terima Kasih";
}
echo "</div>";
?>