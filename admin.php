<?php
session_start();
require_once 'db_connection.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
// Fetch the logged-in user's information
$stmt = $conn->prepare("SELECT fatima_email FROM students WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();

if ($user['fatima_email'] !== 'admin') {
    die("Access denied.");
}


$stmt = $conn->prepare("SELECT name, student_number, yr_section, fatima_email FROM students WHERE fatima_email <> 'admin'");
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Student Roster Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="header-holder">
    <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
    <h1>Fatima Computing & Multimedia Society</h1>
    <h2>ANTIPOLO CAMPUS</h2>
</div>

<div class="date-time">
    <span id="current-date"></span>
    <span id="current-time"></span>
</div>

<!-- Navigation Bar -->
<div class="nav-bar">
    <a href="admin.php" class="nav-button">Students</a>
    <a href="candidates.php" class="nav-button">Candidates</a>
    <a href="setting.php" class="nav-button">Voting Setting</a>
    <a href="votes_admin.php" class="nav-button">Votes</a>
    <a href="logout.php" class="nav-button" style="float: right;">Sign Out</a>
</div>

<div class="content">
    <h3>Admin - Student Roster Management</h3>
    <p>Manage the student roster effectively.</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <h4>Student Roster</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Student Number</th>
                <th>Year/Section</th>
                <th>Fatima Email</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $index => $student): ?>
                    <tr>
                        <td><?php echo isset($student['name']) ? htmlspecialchars($student['name']) : 'N/A'; ?></td>
                        <td><?php echo isset($student['student_number']) ? htmlspecialchars($student['student_number']) : 'N/A'; ?></td>
                        <td><?php echo isset($student['yr_section']) ? htmlspecialchars($student['yr_section']) : 'N/A'; ?></td>
                        <td><?php echo isset($student['fatima_email']) ? htmlspecialchars($student['fatima_email']) : 'N/A'; ?></td>
                        <td class="password-container">
                            <input type="password" id="password-<?php echo $index; ?>" value="<?php echo isset($student['password']) ? htmlspecialchars($student['password']) : 'N/A'; ?>" readonly>
                            <button id="toggle-password-<?php echo $index; ?>" class="toggle-button" onclick="togglePasswordVisibility('password-<?php echo $index; ?>')">Show</button>
                        </td>
                        <td>
                            <a href="edit_student.php?id=<?php echo htmlspecialchars($student['student_number']); ?>">Edit</a>
                            <a href="#" onclick="confirmDelete('<?php echo htmlspecialchars($student['student_number']); ?>')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No students found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="actions">
        <a href="add_student.php">Add Student</a>
    </div>
</div>

<script>
    function togglePasswordVisibility(id) {
        const passwordField = document.getElementById(id);
        const button = document.getElementById('toggle-password-' + id.split('-')[1]);
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            button.textContent = 'Hide';
        } else {
            passwordField.type = 'password';
            button.textContent = 'Show';
        }
    }

    function confirmDelete(studentNumber) {
        const confirmation = confirm("Are you sure you want to remove this user?");
        if (confirmation) {
            window.location.href = 'delete_student.php?id=' + studentNumber; // Redirect to delete script
        }
    }

    function updateDateTime() {
        const now = new Date();
        const formattedDate = now.toLocaleDateString('en-US'); // MM-DD-YYYY format
        const formattedTime = now.toLocaleTimeString('en-US', { hour12: false }); // HH:MM:SS format
        
        document.getElementById('current-date').textContent = formattedDate + ' ';
        document.getElementById('current-time').textContent = formattedTime;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000); // Update every second
</script>

</body>
</html>