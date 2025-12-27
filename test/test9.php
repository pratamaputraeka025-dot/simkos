<html>
<head></head>
<body align="center">
<?php
echo "<h3> Warung Sate Madura </h3>";
echo"<h1> Taiye </h1>";
echo"<h2> Pemesanan </h2>";
echo"< form method= 'get' action=''>";
echo "Pemesan: <input type='text' name= 'nama'><br>";
echo "Sate Ayam: <input type='text' name='sayam'> porsi<br>";
echo "Sate Kambing: <input type='text' name='sabing'> porsi<br>";
echo "Lontong: input type='text' name= 'lontong'> bungkus<br>";
echo "Nasi: <input type='text' name='nasi'>porsi<br><br>";
echo "<input type='submit' value 'Pesan'>";
echo "</form>";
$nama=$_GET ['nama'];
$sayam=$_GET['sayam'];
$sabing=$_GET['sabing'];
$lontong=$_GET['lontong'];
$nasi=$_GET['nasi'];
echo "Halo, $nama! , Struk Penbayaran Anda:<br>";
$totsayam=15000*$sayam;
$totsabing=25000*$sabing;
$totnasi=5000*$nasi;
$totlontong=2000*$lontong;
$total=$totsayam+$totsabing+$totnasi+$totlontong;
echo "Sate Ayam: $sayam porsi total harga $totsayam<br>"; 
echo "Sate Kambing: $sabing porsi total harga $totsabing<br>"; 
echo "lontong: $lontong bungkus total harga $totlontong<br>";
echo "Nasi: $nasi porsi total harga $totnasi <br><br>"; 
echo "Total Harga Bayar = $total <br>"; 
echo"TERIMA KASIH";
?> </body></html>
