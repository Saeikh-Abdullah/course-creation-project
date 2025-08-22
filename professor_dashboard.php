<?php
session_start();
require 'db.php'; // Include the database connection file

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in and the role is professor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: login.php");
    exit();
}

// Debugging: Check if the professor's ID is set in the session
echo "Professor ID from session: " . $_SESSION['user_id'] . "<br>";

// Fetch courses created by the logged-in professor
$professor_id = $_SESSION['user_id'];
$query = "SELECT * FROM courses WHERE professor_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $professor_id); // Bind the professor ID
$stmt->execute();
$result = $stmt->get_result();

// Debugging: Check how many rows are returned
echo "Number of courses found: " . $result->num_rows . "<br>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Dashboard</title>
</head>
<body>
    <h1>Professor Dashboard</h1>

    <?php if ($result->num_rows > 0): ?>
        <h3>Your Courses</h3>
        <?php while ($course = $result->fetch_assoc()): ?>
            <div>
                <h3><?php echo htmlspecialchars($course['course_name']); ?> (<?php echo htmlspecialchars($course['course_code']); ?>)</h3>
                <a href="view_course.php?course_id=<?php echo $course['id']; ?>">View Students and Groups</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No courses found.</p>
    <?php endif; ?>
</body>
</html>

