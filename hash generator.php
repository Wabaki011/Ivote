<?php
// The password you want to hash
$password = 'admin'; // Replace with your actual password

// Generate the hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// Display the hash
echo "Hashed Password: " . $hash;
?>