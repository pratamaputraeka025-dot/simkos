<?php
echo "<div align='center'>";
echo "<h1>Warung Sate Madura</h1>";
echo "<h2>Cak Min</h2><br>";
echo "<h3>Pesanan</h3>";

echo "<form method='get' action=''>";
echo "Pemesan: <input type='text' name='pemesan'><br>";
echo "Sate Ayam: <input type='text' name='sate_ayam'> porsi<br>";
echo "Sate Kambing: <input type='text' name='sate_kambing'> porsi<br>";
echo "Lontong: <input type='text' name='lontong'> bungkus<br>";
echo "Nasi: <input type='text' name='nasi'> porsi<br><br>";
echo "Uang Tunai: <input type='text' name='uang'> rupiah<br><br>";
echo "<input type='submit' value='Pesan'>";
echo "</form>";

if (isset($_GET['sate_ayam'])) {
    $pemesan = $_GET['pemesan'];
    $sate_ayam = $_GET['sate_ayam']; 
    $sate_kambing = $_GET['sate_kambing'];
    $lontong = $_GET['lontong'];
    $nasi = $_GET['nasi'];
    $uang = $_GET['uang'];
	
    $harga_ayam = 20000;
    $harga_kambing = 35000;
    $harga_lontong = 5000;
    $harga_nasi = 7000;

    $total_ayam = $sate_ayam * $harga_ayam;
    $total_kambing = $sate_kambing * $harga_kambing;
    $total_lontong = $lontong * $harga_lontong;
    $total_nasi = $nasi * $harga_nasi;

    $total_bayar = $total_ayam + $total_kambing + $total_lontong + $total_nasi;
    $kembalian = $uang - $total;

    echo "<hr>";
    echo "<h3>Halo $pemesan ,<br>Struk Pembayaran Anda:</h3>";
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