<?php
// db.php - Database Connection File

$host = "localhost";
$user = "root";      // Default XAMPP/WAMP user
$pass = "";          // Default XAMPP/WAMP password is typically empty
$dbname = "unison_db"; // Database name created in Step 1.1

// Establish the MySQLi connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    // If connection fails, output the error message and halt execution
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to UTF-8
$conn->set_charset("utf8");
?>