<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "tcc_project";

echo "<h1>Database Setup</h1>";

// 1. Connect to MySQL Server (no DB yet)
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// 3. Select Database
$conn->select_db($dbname);

// 4. Create Table from database.sql
$sql = "CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'items' created successfully.<br>";
} else {
    echo "Error creating table: " . $conn->error;
}

// 5. Check if it works
$result = $conn->query("SHOW TABLES LIKE 'items'");
if ($result->num_rows > 0) {
    echo "<h2 style='color:green'>Success! Database and Table are ready.</h2>";
    echo "<p><a href='add_item.php'>Go to Add Item</a></p>";
} else {
    echo "<h2 style='color:red'>Failed to create table.</h2>";
}

$conn->close();
?>
