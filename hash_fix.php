<?php
require 'includes/db.php';

// Generate a secure hash for your password
$password = '12345678';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update Shabd's account with the proper hash
$sql = "UPDATE users SET password = '$hashed_password' WHERE email = 'shabdhbagda@gmail.com'";

if ($conn->query($sql) === TRUE) {
    echo "Password successfully hashed and updated! You can now log in.";
} else {
    echo "Error updating record: " . $conn->error;
}
?>