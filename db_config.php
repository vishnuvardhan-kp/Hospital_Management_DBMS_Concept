<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default password for WAMP/XAMPP is empty
$dbname = "hospital";

// Create connection
$port = 3307;
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
