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
    <form id="purchaseForm">
        <label for="quantity">Jumlah Barang:</label>
        <input type="number" id="quantity" min="1" required>

        <label for="unitPrice">Harga Satuan Barang (Rp):</label>
        <input type="number" id="unitPrice" min="0" step="0.01" required>

        <button type="button" onclick="calculateTotal()">Hitung Total</button>
    </form>
    <div id="result"></div>

    <script>
        function calculateTotal() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const unitPrice = parseFloat(document.getElementById('unitPrice').value);
            const resultDiv = document.getElementById('result');

            if (isNaN(quantity) || isNaN(unitPrice) || quantity <= 0 || unitPrice < 0) {
                resultDiv.innerHTML = "Masukkan nilai yang valid untuk jumlah dan harga.";
                return;
            }

            let discount = 0;
            const totalBeforeDiscount = quantity * unitPrice;

            // Logika diskon berdasarkan ketentuan
            if (quantity < 5 && unitPrice < 5000) {
                discount = 0;
            } else if (quantity > 10 && unitPrice > 10000) {
                discount = 0.10; // 10%
            } else {
                discount = 0.05; // 5%
            }

            const discountAmount = totalBeforeDiscount * discount;
            const totalAfterDiscount = totalBeforeDiscount - discountAmount;

            resultDiv.innerHTML = `
                <p>Total harga sebelum diskon: Rp ${totalBeforeDiscount.toLocaleString('id-ID')}</p>
                <p>Diskon: ${discount * 100}% (Rp ${discountAmount.toLocaleString('id-ID')})</p>
                <p>Total harga setelah diskon: Rp ${totalAfterDiscount.toLocaleString('id-ID')}</p>
            `;
        }
    </script>
</body>
</html>
