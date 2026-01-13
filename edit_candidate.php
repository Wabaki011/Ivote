<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Fetch candidate data
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM candidates WHERE id = ?");
    $stmt->bind_param('i', $_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $candidate = $result->fetch_assoc();

    if (!$candidate) {
        die("Candidate not found.");
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $student_number = $_POST['student_number'];
    $yr_section = $_POST['yr_section'];
    $fatima_email = $_POST['fatima_email'];
    $partylist = $_POST['partylist'];
    $position = $_POST['position']; // Get position from form
    $id = $_POST['id'];

    // Update candidate in database
    $stmt = $conn->prepare("UPDATE candidates SET name=?, student_number=?, yr_section=?, fatima_email=?, partylist=?, position=? WHERE id=?");
    $stmt->bind_param('ssssssi', $name, $student_number, $yr_section, $fatima_email, $partylist, $position, $id);

    if ($stmt->execute()) {
        header("Location: candidates.php?success=Candidate updated successfully");
        exit;
    } else {
        $error = "Error updating candidate: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Candidate</title>
    <link rel="stylesheet" href="login.css"> <!-- Use the same stylesheet -->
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
        <h1 class="text1">EDIT CANDIDATE</h1>
    </div>

    <div class="centerbox">

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="add-candidates-form">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($candidate['id']); ?>">
            
            <div class="username">Name:</div>
            <div class="username-input">
                <input type="text" name="name" value="<?php echo htmlspecialchars($candidate['name']); ?>" required>
            </div>
            <br>
            <div class="username">Student Number:</div>
            <div class="username-input">
                <input type="text" name="student_number" value="<?php echo htmlspecialchars($candidate['student_number']); ?>" required>
            </div>
            <br>
            <div class="username">Year/Section:</div>
            <div class="username-input">
                <input type="text" name="yr_section" value="<?php echo htmlspecialchars($candidate['yr_section']); ?>" required>
            </div>
            <br>
            <div class="username">Fatima Email:</div>
            <div class="username-input">
                <input type="email" name="fatima_email" value="<?php echo htmlspecialchars($candidate['fatima_email']); ?>" required>
            </div>
            <br>
            <div class="username">Party List:</div>
            <div class="username-input">
                <input type="text" name="partylist" value="<?php echo htmlspecialchars($candidate['partylist']); ?>" required>
            </div>
            <br>
            <div class="username">Position:</div>
            <div class="username-input">
                <input type="text" name="position" value="<?php echo htmlspecialchars($candidate['position']); ?>" required>
            </div>
            <br>
            <input type="submit" value="Update Candidate" class="submit-button">
        </form>

        <!-- Back link (centered) -->
        <div class="back-link">
            <p><a href="candidates.php">Back to Candidates Page</a></p>
        </div>
    </div>
</body>
</html>