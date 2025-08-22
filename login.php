<?php
session_start();
require 'db.php'; // Include the database connection file

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data (email/phone, password, and role)
    $identifier = trim($_POST['identifier']); // Email or phone
    $password = $_POST['password']; // Plaintext Password
    $role = $_POST['role']; // Role (student or professor)

    // Query to check if the user exists in the database
    $stmt = $conn->prepare("SELECT id, email, phone, password, role FROM users WHERE (email = ? OR phone = ?) AND role = ?");
    $stmt->bind_param("sss", $identifier, $identifier, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Debugging: Print the stored hashed password and entered plaintext password
        echo "Stored Password: " . $user['password'] . "<br>";
        echo "Entered Password: " . $password . "<br>";

        // Check if the entered password matches the hashed password in the database
        if (password_verify($password, $user['password'])) {
            // Set session variables for user_id and role
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Redirect to respective dashboard based on the role
            if ($user['role'] === 'student') {
                header("Location: student_dashboard.php");
                exit();
            } elseif ($user['role'] === 'professor') {
                header("Location: professor_dashboard.php");
                exit();
            }
        } else {
            echo "Invalid password.";  // Incorrect password
        }
    } else {
        echo "No user found with that email/phone and role."; // Incorrect user details
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="login.php">
        <label for="identifier">Email or Phone:</label>
        <input type="text" name="identifier" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required><br><br>
        
        <label for="role">Role:</label>
        <select name="role" required>
            <option value="student">Student</option>
            <option value="professor">Professor</option>
        </select><br><br>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>
