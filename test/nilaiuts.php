<?php
// Ambil data dari form, dan validasi sederhana
if (!isset($_POST['nilai_tugas'])) {
    echo "<p>Harap isi form terlebih dahulu.</p>";
    exit;
}

$nilai_tugas = isset($_POST['nilai_tugas']) ? floatval($_POST['nilai_tugas']) : 0;
$nilai_kuis = isset($_POST['nilai_kuis']) ? floatval($_POST['nilai_kuis']) : 0;
$nilai_uts = isset($_POST['nilai_uts']) ? floatval($_POST['nilai_uts']) : 0;
$nilai_uas = isset($_POST['nilai_uas']) ? floatval($_POST['nilai_uas']) : 0;

// Validasi nilai (opsional, tapi direkomendasikan)
$errors = [];
if ($nilai_tugas < 0 || $nilai_tugas > 100) $errors[] = "Nilai Tugas harus antara 0-100.";
if ($nilai_kuis < 0 || $nilai_kuis > 100) $errors[] = "Nilai Kuis harus antara 0-100.";
if ($nilai_uts < 0 || $nilai_uts > 100) $errors[] = "Nilai UTS harus antara 0-100.";
if ($nilai_uas < 0 || $nilai_uas > 100) $errors[] = "Nilai UAS harus antara 0-100.";

if (!empty($errors)) {
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    exit;
}

// Hitung nilai akhir dengan bobot: Tugas 20%, Kuis 25%, UTS 25%, UAS 30%
$total_nilai = ($nilai_tugas * 0.2) + ($nilai_kuis * 0.25) + ($nilai_uts * 0.25) + ($nilai_uas * 0.3);

// Menentukan huruf mutu berdasarkan nilai
if ($total_nilai >= 85) {
    $huruf_mutu = "A";
} elseif ($total_nilai >= 75) {
    $huruf_mutu = "B";
} elseif ($total_nilai >= 65) {
    $huruf_mutu = "C";
} elseif ($total_nilai >= 50) {
    $huruf_mutu = "D";
} else {
    $huruf_mutu = "E";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Output HTML dan PHP</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 50%;
        }
        table, th, td {
            border: 1px solid black;
        }
        th {
            text-align: center;
        }
        td {
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<table>
    <caption><h3>Output HTML dan PHP</h3></caption>
    <tr>
        <td style="text-align:left;">Nilai Tugas Anda :</td>
        <td><?php echo number_format($nilai_tugas, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align:left;">Nilai Kuis Anda :</td>
        <td><?php echo number_format($nilai_kuis, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align:left;">Nilai UTS Anda :</td>
        <td><?php echo number_format($nilai_uts, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align:left;">Nilai UAS Anda :</td>
        <td><?php echo number_format($nilai_uas, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align:left;">Total Nilai :</td>
        <td><?php echo number_format($total_nilai, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align:left;">Huruf Mutu :</td>
        <td><?php echo $huruf_mutu; ?></td>
    </tr>
</table>

<p style="text-align: center;"><a href="uts.html">Kembali ke Form Input</a></p>

</body>
</html>