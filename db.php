<?php
// Database configuration
$host = 'localhost';
$dbname = 'helmet_sales';
$username = 'root'; // Change as per your MySQL setup
$password = ''; // Change as per your MySQL setup

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error . ". Pastikan MySQL server berjalan dan kredensial benar.");
}

// Set charset to utf8
$conn->set_charset("utf8");
?>
