<?php
// Hashing the password
$password = "your_password_here"; // The password you want to hash

// Generate the hashed password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Display the hashed password
echo "Hashed Password: " . $hashed_password . "<br>";

// Verifying the hashed password
$entered_password = "your_password_here"; // The password entered by the user

if (password_verify($entered_password, $hashed_password)) {
    echo "Password is correct!";
} else {
    echo "Invalid password.";
}
?>

