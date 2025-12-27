<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Biaya Pembelian</title>

</head>
<body align="center"> 
    <h2>Total Biaya Pembelian</h2>
    <form id="purchaseForm" method="post" action="">  
        <label for="quantity">Jumlah Barang:</label>
        <input type="number" id="quantity" name="quantity" min="1" required>  
        <br>
        <br>

        <label for="unitPrice">Harga Satuan Barang </label>
        <input type="number" id="unitPrice" name="unitPrice" min="0" step="0.01" required>  

        <br>
        <br>
        <button type="submit">Hitung Total</button>  
    </form>
    <div id="result">
        <?php
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;  
            $unitPrice = isset($_POST['unitPrice']) ? (float)$_POST['unitPrice'] : 0.0;  

            
            if ($quantity <= 0 || $unitPrice < 0 || !is_numeric($quantity) || !is_numeric($unitPrice)) {
                echo "<p>Masukkan nilai yang valid untuk jumlah dan harga.</p>"; 
            } else {
                $discount = 0;  
                $totalBeforeDiscount = $quantity * $unitPrice;  

                
                if ($quantity < 5 && $unitPrice < 5000) {
                    $discount = 0;
                } 
                
                elseif ($quantity > 10 && $unitPrice > 10000) {
                    $discount = 0.10;
                } 
                
                else {
                    $discount = 0.05;
                }

                $discountAmount = $totalBeforeDiscount * $discount;  
                $totalAfterDiscount = $totalBeforeDiscount - $discountAmount; 

    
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
