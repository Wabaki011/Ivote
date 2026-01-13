<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, username, student_id, age, birthday, year_section, fatima_email FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="Profile.css">
</head>
<body>

    <!-- Back button container with arrow and text -->
    <div class="back-btn-container" onclick="window.location.href='Homepage.php';">
        <button class="back-btn">←</button>
        <span class="back-text">BACK TO HOME</span>
    </div>

    <!-- Header image section -->
    <div class="header-holder">
        <img src="fcmsname.png" alt="Header Image"> 
    </div>

    <!-- Profile content -->
    <div class="profile-content">
        <!-- Profile image and name/ID -->
        <div class="profile-image-container">
            <img src="dp.png" alt="Profile Picture" class="profile-image">
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Student ID: <?php echo htmlspecialchars($user['student_id']); ?></p>
            </div>
        </div>
        
        <!-- Personal Details section -->
        <div class="personal-details">
            <h2>Personal Details</h2>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
            <p><strong>Birthday:</strong> <?php echo htmlspecialchars($user['birthday']); ?></p>
            <p><strong>Section:</strong> <?php echo htmlspecialchars($user['year_section']); ?></p>
            <p><strong>Fatima Email:</strong> <?php echo htmlspecialchars($user['fatima_email']); ?></p>
        </div>
    </div>

</body>
</html>
