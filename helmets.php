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
    <title>Kelola Helm - Aplikasi Penjualan Helm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kelola Helm</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
            <div class="welcome-user">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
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
            <h2>Daftar Helm</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Merek</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM helmets ORDER BY id");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['brand']) . "</td>";
                        echo "<td>" . $row['stock'] . "</td>";
                        echo "<td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>";
                        echo "<td><a href='helmets.php?edit=" . $row['id'] . "'>Edit</a> | <a href='helmets.php?delete=" . $row['id'] . "' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2><?php echo isset($_GET['edit']) ? 'Edit Helm' : 'Tambah Helm'; ?></h2>
            <form method="post">
                <?php
                $edit_id = $_GET['edit'] ?? null;
                $brand = $stock = $price = '';
                if ($edit_id) {
                    $result = $conn->query("SELECT * FROM helmets WHERE id = $edit_id");
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $brand = $row['brand'];
                        $stock = $row['stock'];
                        $price = $row['price'];
                    }
                }
                ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <label for="brand">Merek:</label>
                <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($brand); ?>" required>
                <label for="stock">Stok:</label>
                <input type="number" id="stock" name="stock" value="<?php echo $stock; ?>" required>
                <label for="price">Harga:</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo $price; ?>" required>
                <button type="submit" name="save"><?php echo $edit_id ? 'Update' : 'Tambah'; ?></button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Aplikasi Penjualan Helm</p>
    </footer>

    <?php
    if (isset($_POST['save'])) {
        $id = $_POST['id'];
        $brand = $_POST['brand'];
        $stock = $_POST['stock'];
        $price = $_POST['price'];

        if ($id) {
            $conn->query("UPDATE helmets SET brand='$brand', stock=$stock, price=$price WHERE id=$id");
        } else {
            $conn->query("INSERT INTO helmets (brand, stock, price) VALUES ('$brand', $stock, $price)");
        }
        header("Location: helmets.php");
        exit;
    }

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM helmets WHERE id=$id");
        header("Location: helmets.php");
        exit;
    }
    ?>
</body>
</html>
