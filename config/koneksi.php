<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = ""; // ganti dengan password MySQL Anda
$dbname = "perpus";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
