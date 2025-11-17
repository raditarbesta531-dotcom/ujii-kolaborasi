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
    <title>Laporan - Aplikasi Penjualan Helm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Laporan Penjualan</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
            <div class="welcome-user">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="helmets.php">Kelola Helm</a></li>
                    <li><a href="sales.php">Penjualan</a></li>
                    <li><a href="payment_methods.php">Metode Pembayaran</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section>
            <h2>Ringkasan Penjualan</h2>
            <p>Total Penjualan: 
                <?php
                $result = $conn->query("SELECT COUNT(*) as total FROM sales");
                echo $result->fetch_assoc()['total'];
                ?>
            </p>
            <p>Total Pendapatan: Rp 
                <?php
                $result = $conn->query("SELECT SUM(total_price) as total FROM sales");
                $total = $result->fetch_assoc()['total'] ?? 0;
                echo number_format($total, 0, ',', '.');
                ?>
            </p>
        </section>

        <section>
            <h2>Penjualan per Helm</h2>
            <table>
                <thead>
                    <tr>
                        <th>Merek Helm</th>
                        <th>Total Terjual</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT h.brand, SUM(s.quantity) as total_quantity, SUM(s.total_price) as total_revenue FROM sales s JOIN helmets h ON s.helmet_id = h.id GROUP BY h.id, h.brand ORDER BY total_revenue DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['brand']) . "</td>";
                        echo "<td>" . $row['total_quantity'] . "</td>";
                        echo "<td>Rp " . number_format($row['total_revenue'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Penjualan per Metode Pembayaran</h2>
            <table>
                <thead>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <th>Jumlah Transaksi</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT p.method_name, COUNT(s.id) as transaction_count, SUM(s.total_price) as total_revenue FROM sales s JOIN payment_methods p ON s.payment_method_id = p.id GROUP BY p.id, p.method_name ORDER BY total_revenue DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['method_name']) . "</td>";
                        echo "<td>" . $row['transaction_count'] . "</td>";
                        echo "<td>Rp " . number_format($row['total_revenue'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Aplikasi Penjualan Helm</p>
    </footer>
</body>
</html>
