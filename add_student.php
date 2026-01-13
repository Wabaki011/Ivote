<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize error message
$errorMessage = '';
$generated_password = ''; // Variable to hold the generated password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errorMessage = "Invalid CSRF token.";
    } else {
        // Get form input
        $last_name = trim($_POST['last_name']);
        $first_name = trim($_POST['first_name']);
        $middle_initial = trim($_POST['middle_initial']);
        $student_number = trim($_POST['student_number']);
        $yr_section = trim($_POST['yr_section']);
        $fatima_email = trim($_POST['fatima_email']);
        $generated_password = trim($_POST['generated_password']); // Get generated password

        // Concatenate name components
        $student_name = $last_name . ', ' . $first_name . ' ' . $middle_initial;

        // Hash the password
        $hashed_password = password_hash($generated_password, PASSWORD_DEFAULT); // Hash the password
        $created_at = date("Y-m-d H:i:s"); // Current timestamp

        // Validate form input
        if (empty($last_name) || empty($first_name) || empty($student_number) || empty($yr_section) || empty($fatima_email)) {
            $errorMessage = "Please fill out all fields.";
        } else {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO students (name, student_number, yr_section, fatima_email, password, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                $errorMessage = "Prepare failed: " . htmlspecialchars($conn->error);
            } else {
                $stmt->bind_param('ssssss', $student_name, $student_number, $yr_section, $fatima_email, $hashed_password, $created_at);

                // Execute the statement
                if ($stmt->execute()) {
                    // Set success message in session
                    $_SESSION['success_message'] = "User successfully added.";
                    header("Location: admin.php");
                    exit;
                } else {
                    error_log("Error executing statement: " . $stmt->error); // Log the error message
                    $errorMessage = "Error adding student: " . htmlspecialchars($stmt->error);
                }

                $stmt->close();
            }
        }
    }
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="iVOTELOGO.png">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="fatima_email"]');
            const errorMessage = document.querySelector('.error-message');

            emailInput.addEventListener('input', function() {
                errorMessage.textContent = ''; // Clear previous error message

                // Check for valid email format
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(emailInput.value)) {
                    errorMessage.textContent = "Please enter a valid Fatima email address.";
                }
            });

            // Function to generate a password
            document.querySelector('#generate-password').addEventListener('click', function() {
                const passwordField = document.querySelector('input[name="generated_password"]');
                const newPassword = generateRandomPassword(8); // Generate an 8 character password
                passwordField.value = newPassword; // Set the generated password
            });

            // Helper function to generate random password
            function generateRandomPassword(length) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                let password = '';
                for (let i = 0; i < length; i++) {
                    const randomIndex = Math.floor(Math.random() * chars.length);
                    password += chars[randomIndex];
                }
                return password;
            }
        });
    </script>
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
        <?php if ($errorMessage): ?>
            <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message"><?php echo htmlspecialchars($_SESSION['success_message']); ?></div>
            <?php unset($_SESSION['success_message']); // Clear the message after displaying ?>
        <?php endif; ?>

        <form method="POST" action="">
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
            <div class="username">Year Section:</div>
            <div class="username-input">
                <input type="text" name="yr_section" placeholder="Enter year section" required>
            </div>
            <br>
            <div class="username">Fatima Email:</div>
            <div class="username-input">
                <input type="email" name="fatima_email" placeholder="Enter Fatima email" required>
            </div>
            <br>
            <div class="username">Generated Password:</div>
            <div class="username-input">
                <input type="text" name="generated_password" value="<?php echo htmlspecialchars($generated_password); ?>" readonly>
                <button type="button" id="generate-password">Generate Password</button>
            </div>
            <br>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <div class="submit">
                <input type="submit" value="Add Student">
            </div>
        </form>

        <!-- Back link (centered) -->
        <div class="back-link">
            <p><a href="admin.php">Back to Admin Page</a></p>
        </div>
    </div>
</body>
</html>