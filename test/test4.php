<?php
echo "<form method='get' action=''>";
echo "Nama: <input type='text' name='nama'><br>";
echo "Umur: <input type='text' name='umur'><br><br>";
echo "<input type='submit' value='Kirim'>";
echo "</form>";
$nama= $_GET['nama'];
$umur= $_GET['umur'];
echo "<h1> Halo, $nama! </h1>";
echo "<h1> Umur Anda, $umur! </h1>";
if ($umur >= 18)
echo "Anda sudah dewasa";
else
    echo "Anda masih bocil";
?>