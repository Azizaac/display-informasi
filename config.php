<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'display_informasi');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Error: Koneksi database gagal. Pastikan database 'display_informasi' sudah dibuat. Error: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
