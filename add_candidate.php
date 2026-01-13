<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_initial = $_POST['middle_initial'] ?? ''; // Handle optional field
    $student_number = $_POST['student_number'];
    $yr_section = $_POST['yr_section'];
    $fatima_email = $_POST['fatima_email'];
    $partylist = $_POST['partylist'] ?? ''; // Prevent undefined index notice
    $position = $_POST['position']; // Get position from form

    // Combine names into one string
    $name = trim($last_name . ', ' . $first_name . ' ' . $middle_initial);

    // Insert candidate into database
    $stmt = $conn->prepare("INSERT INTO candidates (name, student_number, yr_section, fatima_email, partylist, position) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssss', $name, $student_number, $yr_section, $fatima_email, $partylist, $position);

    if ($stmt->execute()) {
        header("Location: candidates.php?success=Candidate added successfully");
        exit;
    } else {
        $error = "Error adding candidate: " . $stmt->error;
    }
}

// Get position from query parameter
$position = $_GET['position'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Candidate</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="iVOTELOGO.png">    
</head>
<body>
    <div class="logodiv">
        <div class="voteLogo">
            <img class="logo1" src="FCMSLOGO.png" alt="Logo">
        </div>
    </div>
    <div class="fcms">
        <img class="name" src="fcmsname.png" alt="FCMS Name">
    </div>
    <div>
        <h1 class="text1">OFFICIAL VOTING SYSTEM</h1>
    </div>

    <div class="centerbox">

        <?php if (isset($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="add-candidates-form">
            <div class="username">Last Name:</div>
            <div class="username-input">
                <input type="text" name="last_name" placeholder="Enter last name" required>
            </div>
            <br>
            <div class="username">First Name:</div>
            <div class="username-input">
                <input type="text" name="first_name" placeholder="Enter first name" required>
            </div>
            <br>
            <div class="username">Middle Initial:</div>
            <div class="username-input">
                <input type="text" name="middle_initial" placeholder="Enter middle initial" maxlength="1">
            </div>
            <br>
            <div class="username">Student Number:</div>
            <div class="username-input">
                <input type="text" name="student_number" placeholder="Enter student number" required>
            </div>
            <br>
            <div class="username">Year/Section:</div>
            <div class="username-input">
                <input type="text" name="yr_section" placeholder="Enter year/section" required>
            </div>
            <br>
            <div class="username">Fatima Email:</div>
            <div class="username-input">
                <input type="email" name="fatima_email" placeholder="Enter Fatima email" required>
            </div>
            <br>
            <div class="username">Party List:</div>
            <div class="username-input">
                <input type="text" name="partylist" placeholder="Enter party list" required>
            </div>
            <br>
            <div class="username">Position:</div>
            <div class="username-input">
                <input type="text" name="position" placeholder="Enter position (e.g., President)" value="<?php echo htmlspecialchars($position); ?>" required>
            </div>
            <br>
            <input type="submit" value="Add Candidate" class="submit-button">
        </form>

        <!-- Back link (centered) -->
        <div class="back-link">
            <p><a href="candidates.php">Back to Candidates Page</a></p>
        </div>
    </div>
</body>
</html>