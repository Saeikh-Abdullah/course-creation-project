<?php
session_start();

// Check if the user is logged in and has the role of student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

echo "Welcome, Student!";
// You can add more code to display student-specific content here
?>
