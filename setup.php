<?php
// Setup script to create database and tables

$host = 'localhost';
$username = 'root'; // Change as per your setup
$password = ''; // Change as per your setup

// Connect without database first
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
if ($conn->query("CREATE DATABASE IF NOT EXISTS helmet_sales") === TRUE) {
    echo "Database 'helmet_sales' created successfully.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("helmet_sales");

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS helmets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        brand VARCHAR(100) NOT NULL,
        stock INT NOT NULL DEFAULT 0,
        price DECIMAL(10,2) NOT NULL
    )",
    "CREATE TABLE IF NOT EXISTS payment_methods (
        id INT AUTO_INCREMENT PRIMARY KEY,
        method_name VARCHAR(50) NOT NULL UNIQUE
    )",
    "CREATE TABLE IF NOT EXISTS sales (
        id INT AUTO_INCREMENT PRIMARY KEY,
        helmet_id INT NOT NULL,
        quantity INT NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        payment_method_id INT NOT NULL,
        sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (helmet_id) REFERENCES helmets(id),
        FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id)
    )",
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully.<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
}

// Insert default payment methods
$conn->query("INSERT INTO payment_methods (method_name) VALUES
    ('Cash'),
    ('Credit Card'),
    ('Debit Card'),
    ('Transfer Bank')
ON DUPLICATE KEY UPDATE method_name = method_name");

// Insert default user (admin, password: admin123)
$hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (username, password) VALUES
    ('admin', '$hashed_password')
ON DUPLICATE KEY UPDATE password = '$hashed_password'");

echo "Setup completed! You can now access the application at index.php<br>";
echo "<a href='index.php'>Go to Application</a>";

$conn->close();
?>
