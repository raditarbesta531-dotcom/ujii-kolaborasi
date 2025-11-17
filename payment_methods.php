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
    <title>Metode Pembayaran - Aplikasi Penjualan Helm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Metode Pembayaran</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
            <div class="welcome-user">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="helmets.php">Kelola Helm</a></li>
                    <li><a href="sales.php">Penjualan</a></li>
                    <li><a href="reports.php">Laporan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section>
            <h2>Daftar Metode Pembayaran</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Metode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM payment_methods ORDER BY id");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['method_name']) . "</td>";
                        echo "<td><a href='payment_methods.php?edit=" . $row['id'] . "'>Edit</a> | <a href='payment_methods.php?delete=" . $row['id'] . "' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2><?php echo isset($_GET['edit']) ? 'Edit Metode Pembayaran' : 'Tambah Metode Pembayaran'; ?></h2>
            <form method="post">
                <?php
                $edit_id = $_GET['edit'] ?? null;
                $method_name = '';
                if ($edit_id) {
                    $result = $conn->query("SELECT * FROM payment_methods WHERE id = $edit_id");
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $method_name = $row['method_name'];
                    }
                }
                ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <label for="method_name">Nama Metode:</label>
                <input type="text" id="method_name" name="method_name" value="<?php echo htmlspecialchars($method_name); ?>" required>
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
        $method_name = $_POST['method_name'];

        if ($id) {
            $conn->query("UPDATE payment_methods SET method_name='$method_name' WHERE id=$id");
        } else {
            $conn->query("INSERT INTO payment_methods (method_name) VALUES ('$method_name')");
        }
        header("Location: payment_methods.php");
        exit;
    }

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM payment_methods WHERE id=$id");
        header("Location: payment_methods.php");
        exit;
    }
    ?>
</body>
</html>
