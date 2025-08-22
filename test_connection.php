<?php
// Enable error reporting to debug issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php';  // Include the database connection

// Test the database connection
if ($conn) {
    echo "Connection successful!";
} else {
    echo "Connection failed!";
}
?>

