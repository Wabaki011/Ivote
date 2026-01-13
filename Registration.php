<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errorMessage = "Invalid CSRF token.";
    } else {
        // Get form input
        $name = trim($_POST['name']);
        $student_id = trim($_POST['student_id']);
        $age = trim($_POST['age']);
        $birthday = $_POST['birthday'];
        $year_section = trim($_POST['year_section']);
        $fatima_email = trim($_POST['fatima_email']);

        // Validate form input
        if (empty($name) || empty($student_id) || empty($age) || empty($birthday) || empty($year_section) || empty($fatima_email)) {
            $errorMessage = "Please fill out all fields.";
        } else {
            // Use the Fatima email as the username
            $username = $fatima_email;

            // Hash the student ID for the password field
            $password = password_hash($student_id, PASSWORD_DEFAULT);

            // Check if the Fatima email already exists in the database
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                // Insert new user into the database with both student_id and hashed password
                $stmt = $conn->prepare("INSERT INTO users (name, username, student_id, password, age, birthday, year_section, fatima_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('ssssssss', $name, $username, $student_id, $password, $age, $birthday, $year_section, $fatima_email);
                
                if ($stmt->execute()) {
                    $successMessage = "Registration successful! You can now <a href='login.php'>log in</a>.";
                } else {
                    $errorMessage = "Error during registration. Please try again.";
                }
                $stmt->close();
            } else {
                $errorMessage = "This Fatima email is already registered.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration Page</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="iVOTELOGO.png">
</head>
<body>
    <div class="registration-container">
        <div class="logodiv">
            <div class="voteLogo">
                <img class="logo1" src="FCMSLOGO.png" alt="Logo">
            </div>
        </div>
        <div class="fcms">
            <img class="name" src="fcmsname.png" alt="FCMS Name">
        </div>
        <div>
            <h1 class="text1">REGISTRATION</h1>
        </div>

        <div class="centerbox">
            <!-- Registration Form -->
            <form method="POST" action="registration.php">
                <div class="form-container">
                    <!-- Left Column -->
                    <div class="left-column">
                        <div class="form-group">
                            <label for="name">Full Name:</label>
                            <input type="text" name="name" id="name" required placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label for="student_id">Student ID:</label>
                            <input type="text" name="student_id" id="student_id" required placeholder="Enter your student ID">
                        </div>

                        <div class="form-group">
                            <label for="age">Age:</label>
                            <input type="number" name="age" id="age" required placeholder="Enter your age">
                        </div>

                        <div class="form-group">
                            <label for="birthday">Birthday:</label>
                            <input type="date" name="birthday" id="birthday" required>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="right-column">
                        <div class="form-group">
                            <label for="year_section">Year/Section:</label>
                            <input type="text" name="year_section" id="year_section" required placeholder="Enter your year/section">
                        </div>

                        <div class="form-group">
                            <label for="email">Fatima Email:</label>
                            <input type="email" name="fatima_email" id="email" required placeholder="Enter your Fatima email">
                        </div>
                    </div>
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <div class="submit">
                    <input type="submit" value="Register">
                </div>
                
                <!-- Display success or error messages -->
                <?php if (!empty($errorMessage)): ?>
                    <p class="error"><?php echo htmlspecialchars($errorMessage); ?></p>
                <?php elseif (!empty($successMessage)): ?>
                    <p class="success"><?php echo $successMessage; ?></p>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
