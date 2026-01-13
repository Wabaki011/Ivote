<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

// Check if results are locked
$stmt = $conn->prepare("SELECT status FROM results WHERE id = 1"); // Adjust the query as needed
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$results_locked = ($row['status'] === 'locked');

// Fetch the vote counts for each candidate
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

// Function to fetch results sorted by vote count
function fetchResults($conn, $position) {
    $stmt = $conn->prepare("
        SELECT c.name, COUNT(v.id) AS vote_count 
        FROM candidates c 
        LEFT JOIN votes v ON c.id = v.candidate_id 
        WHERE c.position = ? 
        GROUP BY c.id 
        ORDER BY vote_count DESC
    ");
    $stmt->bind_param('s', $position);
    if (!$stmt->execute()) {
        die("Execution failed: " . $stmt->error);
    }
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch results for each position
$results_data = [];
foreach ($positions as $position) {
    $results_data[$position] = fetchResults($conn, $position);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="candidate.css"> 
</head>
<body>

    <div class="header-holder">
        <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
        <h1>Fatima Computing & Multimedia Society</h1>
        <h2>ANTIPOLO CAMPUS</h2>
    </div>

    <!-- Navigation Bar -->
    <nav class="nav-bar">
        <a href="vote.php" class="nav-button">Cast Your Vote</a>
        <a href="results.php" class="nav-button">View Results</a>
        <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
    </nav>

    <div class="content">
        <h3>Election Results</h3>
        
        <?php if ($results_locked): ?>
            <p>The results are currently locked until the admin posts the results.</p>
        <?php else: ?>
            <p>The results are now public:</p>
            <?php foreach ($positions as $position): ?>
                <div class="tab-content">
                    <h4><?php echo htmlspecialchars($position); ?> Candidates</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Candidate Name</th>
                                <th>Vote Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($results_data[$position])): ?>
                                <?php foreach ($results_data[$position] as $result): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($result['name']); ?></td>
                                        <td><?php echo htmlspecialchars($result['vote_count']); ?></td>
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
        <?php endif; ?>
    </div>

</body>
</html>