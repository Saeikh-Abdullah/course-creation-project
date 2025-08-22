<?php
$host = "localhost";  // Database host
$user = "root";       // Database username
$password = "";       // Database password
$database = "file_repo"; // Your database name

$conn = new mysqli($host, $user, $password, $database);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>




