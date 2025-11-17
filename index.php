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
    <title>Aplikasi Penjualan Helm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Aplikasi Penjualan Helm</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
            <div class="welcome-user">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </div>
            <nav>
                <ul>
                    <li><a href="helmets.php">Kelola Helm</a></li>
                    <li><a href="sales.php">Penjualan</a></li>
                    <li><a href="payment_methods.php">Metode Pembayaran</a></li>
                    <li><a href="reports.php">Laporan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section>
            <h2>Selamat Datang</h2>
            <p>Gunakan menu di atas untuk mengelola data helm, melakukan penjualan, dan melihat laporan.</p>
        </section>

        <section>
            <h2>Statistik Cepat</h2>
            <?php
            // Get total helmets
            $result = $conn->query("SELECT COUNT(*) as total FROM helmets");
            $total_helmets = $result->fetch_assoc()['total'];

            // Get total sales
            $result = $conn->query("SELECT COUNT(*) as total FROM sales");
            $total_sales = $result->fetch_assoc()['total'];

            // Get total revenue
            $result = $conn->query("SELECT SUM(total_price) as total FROM sales");
            $total_revenue = $result->fetch_assoc()['total'] ?? 0;

            echo "<p>Total Helm: $total_helmets</p>";
            echo "<p>Total Penjualan: $total_sales</p>";
            echo "<p>Total Pendapatan: Rp " . number_format($total_revenue, 0, ',', '.') . "</p>";
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Aplikasi Penjualan Helm</p>
    </footer>
</body>
</html>
