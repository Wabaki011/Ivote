<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Handle deletion
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
    $stmt->bind_param('i', $_GET['id']);
    $stmt->execute();
    header("Location: candidates.php?success=Candidate deleted successfully");
    exit;
}
?>