<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: monospace;
            margin: 20px;
            font-size: 12px;
        }
        .receipt {
            max-width: 300px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 10px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }
        .total {
            font-weight: bold;
        }
        @media print {
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <h2>STRUK PENJUALAN</h2>
        <div class="line"></div>
        <?php
        if (isset($_GET['id'])) {
            $sale_id = $_GET['id'];
            $result = $conn->query("SELECT s.*, h.brand, h.price, p.method_name FROM sales s JOIN helmets h ON s.helmet_id = h.id JOIN payment_methods p ON s.payment_method_id = p.id WHERE s.id = $sale_id");
            if ($result && $result->num_rows > 0) {
                $sale = $result->fetch_assoc();
                echo "<p>ID Penjualan: " . $sale['id'] . "</p>";
                echo "<p>Tanggal: " . date('d/m/Y H:i', strtotime($sale['sale_date'])) . "</p>";
                echo "<div class='line'></div>";
                echo "<p>Helm: " . htmlspecialchars($sale['brand']) . "</p>";
                echo "<p>Jumlah: " . $sale['quantity'] . "</p>";
                echo "<p>Harga Satuan: Rp " . number_format($sale['price'], 0, ',', '.') . "</p>";
                echo "<p class='total'>Total: Rp " . number_format($sale['total_price'], 0, ',', '.') . "</p>";
                echo "<p>Metode Bayar: " . htmlspecialchars($sale['method_name']) . "</p>";
                echo "<div class='line'></div>";
                echo "<p>Terima Kasih!</p>";
            } else {
                echo "<p>Data penjualan tidak ditemukan.</p>";
            }
        } else {
            echo "<p>ID penjualan tidak valid.</p>";
        }
        ?>
    </div>
</body>
</html>
