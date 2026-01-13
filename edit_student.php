<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if user is admin
$stmt = $conn->prepare("SELECT fatima_email FROM students WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user['fatima_email'] !== 'admin') {
    die("Access denied.");
}

// Initialize error message and success message
$errorMessage = '';
$successMessage = '';

// Check if student number is provided
if (isset($_GET['id'])) {
    $student_number = $_GET['id'];

    // Fetch student details
    $stmt = $conn->prepare("SELECT name, student_number, yr_section, fatima_email FROM students WHERE student_number = ?");
    $stmt->bind_param('s', $student_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Student not found.");
    }

    $student = $result->fetch_assoc();
    $stmt->close();
} else {
    die("No student number provided.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $yr_section = trim($_POST['yr_section']);
    $fatima_email = trim($_POST['fatima_email']);

    // Validate input
    if (empty($name) || empty($yr_section) || empty($fatima_email)) {
        $errorMessage = "All fields are required.";
    } else {
        // Prepare update query
        $stmt = $conn->prepare("UPDATE students SET name = ?, yr_section = ?, fatima_email = ? WHERE student_number = ?");
        $stmt->bind_param('ssss', $name, $yr_section, $fatima_email, $student_number);
        $stmt->execute();
        $stmt->close();
        
        // Set success message in session
        $_SESSION['success_message'] = "User successfully edited.";
        header("Location: admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>

<div class="header-holder">
    <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
    <h1>Edit Student Information</h1>
</div>

<div class="content">
    <?php if ($errorMessage): ?>
        <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message"><?php echo htmlspecialchars($_SESSION['success_message']); ?></div>
        <?php unset($_SESSION['success_message']); // Clear the message after displaying ?>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>
        <div>
            <label for="student_number">Student Number:</label>
            <input type="text" id="student_number" name="student_number" value="<?php echo htmlspecialchars($student['student_number']); ?>" readonly>
        </div>
        <div>
            <label for="yr_section">Year/Section:</label>
            <input type="text" id="yr_section" name="yr_section" value="<?php echo htmlspecialchars($student['yr_section']); ?>" required>
        </div>
        <div>
            <label for="fatima_email">Fatima Email:</label>
            <input type="email" id="fatima_email" name="fatima_email" value="<?php echo htmlspecialchars($student['fatima_email']); ?>" required>
        </div>
        <div>
            <input type="submit" value="Update Student">
        </div>
    </form>
</div>

</body>
</html>