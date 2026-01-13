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

// Fetch vote counts for each candidate by position
$positions = [
    'President',
    'Vice President',
    'Secretary',
    'Treasurer',
    'Auditor',
    'Public Relations Officer (PRO) - Internal',
    'Public Relations Officer (PRO) - External',
    'Senior Multimedia Director',
    'Multimedia Artist 1',
    'Multimedia Artist 2',
    'E-Sports Multimedia 1',
    'E-Sports Multimedia 2',
    'Representative'
];

$candidate_votes = [];
foreach ($positions as $position) {
    $stmt = $conn->prepare("
        SELECT c.id, c.name, COUNT(v.id) AS vote_count 
        FROM candidates c 
        LEFT JOIN votes v ON c.id = v.candidate_id 
        WHERE c.position = ? 
        GROUP BY c.id
    ");
    $stmt->bind_param('s', $position);
    $stmt->execute();
    $result = $stmt->get_result();
    $candidate_votes[$position] = $result->fetch_all(MYSQLI_ASSOC);
}

// Check current results status
$stmt = $conn->prepare("SELECT status FROM results WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$current_status = $row['status'];

// Handle post results
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['post_results'])) {
        // Update results status to 'unlocked'
        $stmt = $conn->prepare("UPDATE results SET status = 'unlocked' WHERE id = 1");
        $stmt->execute();
        echo "<script>alert('Results have been posted!'); window.location.href = 'votes_admin.php';</script>";
    } elseif (isset($_POST['unpost_results'])) {
        // Update results status to 'locked'
        $stmt = $conn->prepare("UPDATE results SET status = 'locked' WHERE id = 1");
        $stmt->execute();
        echo "<script>alert('Results have been locked again!'); window.location.href = 'votes_admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Votes Management</title>
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="candidate.css">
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
    <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
</div>

<div class="content">
    <h3>Admin - Votes Management</h3>
    <p>Current results status: <strong><?php echo htmlspecialchars($current_status); ?></strong></p>
    <p>View the vote counts for each candidate.</p>

    <div class="tabs">
        <?php foreach ($positions as $index => $position): ?>
            <div class="tab <?php echo $index === 0 ? 'active' : ''; ?>" onclick="showTab('<?php echo htmlspecialchars($position); ?>')">
                <?php echo htmlspecialchars($position); ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php foreach ($positions as $position): ?>
        <div class="tab-content <?php echo $position === 'President' ? 'active' : ''; ?>" id="<?php echo htmlspecialchars($position); ?>">
            <h4><?php echo htmlspecialchars($position); ?> Candidates</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Candidate Name</th>
                        <th>Vote Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($candidate_votes[$position])): ?>
                        <?php foreach ($candidate_votes[$position] as $vote): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vote['name']); ?></td>
                                <td><?php echo htmlspecialchars($vote['vote_count']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2">No votes recorded for this position.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>

    <form method="POST" style="margin-top: 20px;">
        <button type="submit" name="post_results" class="submit-button">Post Results</button>
        <button type="submit" name="unpost_results" class="submit-button" style="background-color: red;">Unpost Results</button>
    </form>
</div>

<script>
    function showTab(position) {
        const tabs = document.querySelectorAll('.tab-content');
        const tabLinks = document.querySelectorAll('.tab');

        tabs.forEach(tab => {
            tab.classList.remove('active');
        });

        tabLinks.forEach(link => {
            link.classList.remove('active');
        });

        document.getElementById(position).classList.add('active');
        document.querySelector(`.tab[onclick*="${position}"]`).classList.add('active');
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