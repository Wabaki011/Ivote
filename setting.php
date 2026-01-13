<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Fetch the logged-in user's information
$stmt = $conn->prepare("SELECT fatima_email FROM students WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User not found."); // Handle case where user does not exist
}

$user = $result->fetch_assoc();

// Check if the user is an admin
if ($user['fatima_email'] !== 'admin') {
    die("Access denied."); // Prevent access if not admin
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_datetime = DateTime::createFromFormat('Y-m-d H:i', $_POST['start_date'] . ' ' . $_POST['start_time'])->format('Y-m-d H:i:s');
    $end_datetime = DateTime::createFromFormat('Y-m-d H:i', $_POST['end_date'] . ' ' . $_POST['end_time'])->format('Y-m-d H:i:s');

    // Check if settings exist
    $result = $conn->query("SELECT * FROM settings WHERE id = 1");

    if ($result->num_rows > 0) {
        // Update existing settings
        $stmt = $conn->prepare("UPDATE settings SET start_datetime = ?, end_datetime = ? WHERE id = 1");
    } else {
        // Insert new settings
        $stmt = $conn->prepare("INSERT INTO settings (id, start_datetime, end_datetime) VALUES (1, ?, ?)");
    }
    
    if ($stmt === false) {
        die("SQL Error: " . $conn->error); // Log SQL error
    }
    
    $stmt->bind_param('ss', $start_datetime, $end_datetime);
    
    if (!$stmt->execute()) {
        die("Execution Error: " . $stmt->error); // Log execution error
    }

    echo "<script>alert('Election settings updated successfully.');</script>";
}

// Fetch current settings
$result = $conn->query("SELECT start_datetime, end_datetime FROM settings WHERE id = 1");
if (!$result) {
    die("SQL Error: " . $conn->error); // Log SQL error
}

$settings = $result->fetch_assoc();
if (!$settings) {
    $settings = ['start_datetime' => '', 'end_datetime' => '']; // Default values if no settings found
}

// Set default values for the date and time inputs
$current_date = date('Y-m-d');
$current_time = date('H:i');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Settings</title>
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="candidate.css">
    <style>
        .date-time {
            margin: 10px 0;
            font-size: 1.2em;
        }
        .time-settings {
            padding: 20px;
            margin: 20px 0;
            background-color: #f8f9fa; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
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

<nav class="nav-bar">
    <a href="admin.php" class="nav-button">Students</a>
    <a href="candidates.php" class="nav-button">Candidates</a>
    <a href="setting.php" class="nav-button">Voting Setting</a>
    <a href="votes_admin.php" class="nav-button">Votes</a>
    <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
</nav>

<h1 class="main-title">Voting Settings</h1>

<div class="time-settings">
    <h2>Set Election Dates and Times</h2>
    <form method="POST">
        <div>
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" id="start_date" value="<?php echo $current_date; ?>" required>
            
            <label for="start_time">Start Time:</label>
            <input type="time" name="start_time" id="start_time" value="<?php echo $current_time; ?>" required>
        </div>
        
        <div>
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" id="end_date" value="<?php echo $current_date; ?>" required>
            
            <label for="end_time">End Time:</label>
            <input type="time" name="end_time" id="end_time" value="<?php echo $current_time; ?>" required>
        </div>

        <button type="submit" class="submit-button">Commence Election</button>
    </form>
</div>

<script>
    function updateDateTime() {
        const now = new Date();
        const formattedDate = now.toLocaleDateString('en-US'); 
        const formattedTime = now.toLocaleTimeString('en-US', { hour12: false });
        
        document.getElementById('current-date').textContent = formattedDate + ' ';
        document.getElementById('current-time').textContent = formattedTime;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>

</body>
</html>