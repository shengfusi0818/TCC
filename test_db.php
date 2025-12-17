<?php
// Enable error reporting to see any issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";
echo "Attempting to connect...<br>";

$servername = "127.0.0.1"; // Try IP directly to avoid DNS timeout
$username = "root";
$password = "";
$dbname = "tcc_project";

// Check if mysqli extension is loaded
if (!extension_loaded('mysqli')) {
    die("<p style='color:red'>Error: mysqli extension is not loaded.</p>");
}

try {
    // Create connection with timeout
    $conn = mysqli_init();
    if (!$conn) {
        die("mysqli_init failed");
    }
    
    // Set connection timeout to 5 seconds
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    
    // Connect
    $connected = $conn->real_connect($servername, $username, $password, $dbname);

    // Check connection
    if (!$connected) {
        die("<p style='color:red'>Connection failed: " . $conn->connect_error . " (Error No: " . $conn->connect_errno . ")</p>");
    }
    echo "<p style='color:green'>Connected successfully to database '<strong>$dbname</strong>'.</p>";
    
    // Check if table exists
    $result = $conn->query("SHOW TABLES LIKE 'items'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green'>Table 'items' exists.</p>";
    } else {
        echo "<p style='color:orange'>Table 'items' does not exist. You might need to import database.sql.</p>";
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "<p style='color:red'>Exception: " . $e->getMessage() . "</p>";
}
?>
