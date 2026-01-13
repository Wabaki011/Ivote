<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize error message
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errorMessage = "Invalid CSRF token.";
    } else {
        // Get form input
        $fatima_email = trim($_POST['fatima_email']);
        $password = $_POST['password'];

        // Validate form input
        if (empty($fatima_email) || empty($password)) {
            $errorMessage = "Please fill out both fields.";
        } else {
            // Prepare SQL query
            $stmt = $conn->prepare("SELECT id, fatima_email, password FROM students WHERE fatima_email = ?");
            $stmt->bind_param('s', $fatima_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verify the password against the hashed password
                if (password_verify($password, $user['password'])) {
                    // Start session and set session variables
                    $_SESSION['loggedin'] = true; // Set this session variable
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email'] = $user['fatima_email'];

                    // Check if user is admin
                    if ($fatima_email === 'admin') { // Assuming 'admin' is the admin email
                        header("Location: admin.php");  // Redirect admin users
                    } else {
                        header("Location: Homepage.php");  // Redirect regular users
                    }
                    exit;
                } else {
                    $errorMessage = "Invalid Fatima email or password.";
                }
            } else {
                $errorMessage = "Invalid Fatima email or password.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iVOTE Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="iVOTELOGO.png">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="fatima_email"]');
            const errorMessage = document.querySelector('.error-message');

            emailInput.addEventListener('input', function() {
                errorMessage.textContent = ''; // Clear previous error message
            });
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

        <form method="POST" action="">
            <div class="username">Fatima Email:</div>
            <div class="username-input">
                <input type="text" name="fatima_email" placeholder="Enter your Fatima email here" required>
            </div>
            <br>
            <div class="password">Password:</div>
            <div class="password-input">
                <input type="password" name="password" placeholder="Enter your password here" required>
            </div>
            <br>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <div class="submit">
                <input type="submit" value="Log-in">
            </div>
        </form>

        <!-- Registration link (centered) -->
        
    </div>
</body>
</html>