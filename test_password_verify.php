<?php
// Password to hash
$password = 'password123#'; // Replace this with your desired password

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Print the hash (you can store this in the database)
echo $hashed_password;
?>

