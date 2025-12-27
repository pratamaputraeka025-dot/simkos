<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Biaya Pembelian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        #result {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Form Hitung Biaya Pembelian</h2>
    <form id="purchaseForm" method="post" action="">  <!-- Form menggunakan POST untuk kirim data ke server -->
        <label for="quantity">Jumlah Barang:</label>
        <input type="number" id="quantity" name="quantity" min="1" required>  <!-- Tambah name="quantity" untuk PHP -->

        <label for="unitPrice">Harga Satuan Barang (Rp):</label>
        <input type="number" id="unitPrice" name="unitPrice" min="0" step="0.01" required>  <!-- Tambah name="unitPrice" untuk PHP -->

        <button type="submit">Hitung Total</button>  <!-- Ubah ke submit untuk kirim form -->
    </form>
    <div id="result">
        <?php
        // PHP: Cek jika form sudah dikirim (via POST)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Ambil data dari form
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;  // Ambil jumlah sebagai integer
            $unitPrice = isset($_POST['unitPrice']) ? (float)$_POST['unitPrice'] : 0.0;  // Ambil harga sebagai float

            // Validasi input: cek jika nilai tidak valid atau negatif
            if ($quantity <= 0 || $unitPrice < 0 || !is_numeric($quantity) || !is_numeric($unitPrice)) {
                echo "<p>Masukkan nilai yang valid untuk jumlah dan harga.</p>";  // Pesan error jika input salah
            } else {
                $discount = 0;  // Inisialisasi diskon 0%
                $totalBeforeDiscount = $quantity * $unitPrice;  // Hitung total sebelum diskon

                // Logika diskon berdasarkan ketentuan:
                // 1. Jika jumlah < 5 dan harga < 5000, diskon 0%
                if ($quantity < 5 && $unitPrice < 5000) {
                    $discount = 0;
                } 
                // 2. Jika jumlah > 10 dan harga > 10000, diskon 10%
                elseif ($quantity > 10 && $unitPrice > 10000) {
                    $discount = 0.10;
                } 
                // 3. Jika tidak memenuhi kondisi di atas, diskon 5%
                else {
                    $discount = 0.05;
                }

                $discountAmount = $totalBeforeDiscount * $discount;  // Hitung jumlah diskon
                $totalAfterDiscount = $totalBeforeDiscount - $discountAmount;  // Hitung total setelah diskon

                // Tampilkan hasil dalam format Rupiah (ID)
                echo "
                    <p>Total harga sebelum diskon: Rp " . number_format($totalBeforeDiscount, 0, ',', '.') . "</p>
                    <p>Diskon: " . ($discount * 100) . "% (Rp " . number_format($discountAmount, 0, ',', '.') . ")</p>
                    <p>Total harga setelah diskon: Rp " . number_format($totalAfterDiscount, 0, ',', '.') . "</p>
                ";
            }
        }
        ?>
    </div>
</body>
</html>
