<?php
// Database connection settings
$host = "localhost";
$user = "root"; // default XAMPP/WAMP username
$pass = ""; // default password (leave blank for XAMPP)
$dbname = "grocify";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
