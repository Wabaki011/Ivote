<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Verify the admin status
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user['username'] !== 'admin') {
    die("Access denied."); // Prevent access if not admin
}

// Initialize variables and error message
$name = $student_number = $yr_section = $fatima_email = '';
$errorMessage = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $student_number = trim($_POST['student_number']);
    $yr_section = trim($_POST['yr_section']);
    $fatima_email = trim($_POST['fatima_email']);

    // Validate form input
    if (empty($name) || empty($student_number) || empty($yr_section) || empty($fatima_email)) {
        $errorMessage = "All fields are required.";
    } else {
        // Insert into students table
        $stmt = $conn->prepare("INSERT INTO students (name, student_number, yr_section, fatima_email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $name, $student_number, $yr_section, $fatima_email);
        
        if ($stmt->execute()) {
            // Generate a random password
            $password = bin2hex(random_bytes(4)); // Generates a random 8-character password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password
        // Insert into users table
        $stmt = $conn->prepare("INSERT INTO users (name, student_number, yr_section, fatima_email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssi', $name, $student_number, $yr_section, $fatima_email, $hashed_password);

            // Store password in session for display
            $_SESSION['student_passwords'][$student_number] = $password;

            // Optionally, send an email to the student with their credentials
            // mail($fatima_email, "Your Credentials", "Username: $student_number\nPassword: $password");

            // Redirect to admin page after successful insertion
            header("Location: admin.php");
            exit;
        } else {
            $errorMessage = "Error adding student. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="Homepage.css"> <!-- Use the same CSS file -->
</head>
<body>

    <div class="header-holder">
        <img src="fcmsname.png" alt="Header Image"> 
    </div>

    <div class="content">
        <h1>Add New Student</h1>
        <?php if ($errorMessage): ?>
            <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required>
            <br>
            <label for="student_number">Student Number:</label>
            <input type="text" name="student_number" id="student_number" value="<?php echo htmlspecialchars($student_number); ?>" required>
            <br>
            <label for="yr_section">Year/Section:</label>
            <input type="text" name="yr_section" id="yr_section" value="<?php echo htmlspecialchars($yr_section); ?>" required>
            <br>
            <label for="fatima_email">Fatima Email:</label>
            <input type="email" name="fatima_email" id="fatima_email" value="<?php echo htmlspecialchars($fatima_email); ?>" required>
            <br>
            <input type="submit" value="Add Student">
        </form>
    </div>

</body>
</html>