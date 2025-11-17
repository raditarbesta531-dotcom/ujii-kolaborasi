<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - Aplikasi Penjualan Helm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Penjualan Helm</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
            <div class="welcome-user">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="helmets.php">Kelola Helm</a></li>
                    <li><a href="payment_methods.php">Metode Pembayaran</a></li>
                    <li><a href="reports.php">Laporan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section>
            <h2>Riwayat Penjualan</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Helm</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Metode Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT s.*, h.brand, p.method_name FROM sales s JOIN helmets h ON s.helmet_id = h.id JOIN payment_methods p ON s.payment_method_id = p.id ORDER BY s.id DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['brand']) . "</td>";
                        echo "<td>" . $row['quantity'] . "</td>";
                        echo "<td>Rp " . number_format($row['total_price'], 0, ',', '.') . "</td>";
                        echo "<td>" . htmlspecialchars($row['method_name']) . "</td>";
                        echo "<td>" . $row['sale_date'] . "</td>";
                        echo "<td><a href='receipt.php?id=" . $row['id'] . "' target='_blank'>Cetak</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Jual Helm</h2>
            <form method="post">
                <label for="helmet">Pilih Helm:</label>
                <select id="helmet" name="helmet_id" required>
                    <option value="">-- Pilih Helm --</option>
                    <?php
                    $result = $conn->query("SELECT * FROM helmets WHERE stock > 0 ORDER BY brand");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "' data-price='" . $row['price'] . "' data-stock='" . $row['stock'] . "'>" . htmlspecialchars($row['brand']) . " (Stok: " . $row['stock'] . ", Harga: Rp " . number_format($row['price'], 0, ',', '.') . ")</option>";
                    }
                    ?>
                </select>
                <label for="quantity">Jumlah:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
                <label for="payment_method">Metode Pembayaran:</label>
                <select id="payment_method" name="payment_method_id" required>
                    <option value="">-- Pilih Metode --</option>
                    <?php
                    $result = $conn->query("SELECT * FROM payment_methods ORDER BY method_name");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['method_name']) . "</option>";
                    }
                    ?>
                </select>
                <p>Total: <span id="total">Rp 0</span></p>
                <button type="submit" name="sell">Jual</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Aplikasi Penjualan Helm</p>
    </footer>

    <script>
        const helmetSelect = document.getElementById('helmet');
        const quantityInput = document.getElementById('quantity');
        const totalSpan = document.getElementById('total');

        function updateTotal() {
            const selectedOption = helmetSelect.options[helmetSelect.selectedIndex];
            const price = selectedOption.getAttribute('data-price') || 0;
            const quantity = quantityInput.value || 0;
            const total = price * quantity;
            totalSpan.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        helmetSelect.addEventListener('change', updateTotal);
        quantityInput.addEventListener('input', updateTotal);
    </script>

    <?php
    if (isset($_POST['sell'])) {
        $helmet_id = $_POST['helmet_id'];
        $quantity = $_POST['quantity'];
        $payment_method_id = $_POST['payment_method_id'];

        // Get helmet price and current stock
        $result = $conn->query("SELECT price, stock FROM helmets WHERE id = $helmet_id");
        $helmet = $result->fetch_assoc();
        $price = $helmet['price'];
        $current_stock = $helmet['stock'];

        if ($quantity > $current_stock) {
            echo "<script>alert('Stok tidak cukup!');</script>";
        } else {
            $total_price = $price * $quantity;

            // Insert sale
            $conn->query("INSERT INTO sales (helmet_id, quantity, total_price, payment_method_id) VALUES ($helmet_id, $quantity, $total_price, $payment_method_id)");

            // Update stock
            $new_stock = $current_stock - $quantity;
            $conn->query("UPDATE helmets SET stock = $new_stock WHERE id = $helmet_id");

            echo "<script>alert('Penjualan berhasil!'); window.location.href='sales.php';</script>";
            exit;
        }
    }
    ?>
</body>
</html>
