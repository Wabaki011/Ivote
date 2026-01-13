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

// Check if student number is provided
if (isset($_GET['id'])) {
    $student_number = $_GET['id'];

    // Prepare delete query
    $stmt = $conn->prepare("DELETE FROM students WHERE student_number = ?");
    $stmt->bind_param('s', $student_number);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "User deleted successfully.";
    } else {
        echo "Error deleting user.";
    }
    $stmt->close();

    // Redirect back to the admin page
    header("Location: admin.php");
    exit;
} else {
    echo "No student number provided.";
}
?>