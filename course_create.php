<?php
session_start();

// Check if the user is logged in and is a professor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'professor') {
    header("Location: login.php");
    exit();
}

require 'db.php';  // Include the database connection

// Check if the form is submitted
if (isset($_POST['create_course'])) {
    // Get form data
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];
    $professor_id = $_SESSION['user_id'];  // Get professor's ID from session

    // Prepare the SQL query to insert the course
    $query = "INSERT INTO courses (course_name, course_code, professor_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $course_name, $course_code, $professor_id);

    if ($stmt->execute()) {
        echo "Course created successfully!";
    } else {
        echo "Error creating course: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
</head>
<body>
    <h2>Create a New Course</h2>

    <!-- Form to create a new course -->
    <form method="POST" action="course_create.php">
        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" required><br><br>

        <label for="course_code">Course Code:</label>
        <input type="text" name="course_code" required><br><br>

        <button type="submit" name="create_course">Create Course</button>
    </form>

    <br>
    <a href="professor_dashboard.php">Back to Dashboard</a>
</body>
</html>
