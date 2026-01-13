<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch election settings
$result = $conn->query("SELECT start_datetime, end_datetime FROM settings WHERE id = 1");

if (!$result) {
    die("SQL Error: " . $conn->error); // Log any SQL errors
}

$settings = $result->fetch_assoc();

// Check if settings exist
if (!$settings) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Voting Locked</title>
        <link rel="stylesheet" href="homepage.css">
    </head>
    <body>
        <div class="header-holder">
            <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
            <h1>Fatima Computing & Multimedia Society</h1>
            <h2>ANTIPOLO CAMPUS</h2>
        </div>
        <nav class="nav-bar">
            <a href="vote.php" class="nav-button">Cast Your Vote</a>
            <a href="results.php" class="nav-button">View Results</a>
            <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
        </nav>
        <div class="content">
            <h3>Voting is Currently Locked</h3>
            <p>The election settings have not been configured yet. Please check back later.</p>
        </div>
    </body>
    </html>';
    exit; // Stop further execution
}

// Set timezone to Philippine Time
date_default_timezone_set('Asia/Manila');

// Get current time and election times
$current_time = new DateTime('now');
$start_time = new DateTime($settings['start_datetime']);
$end_time = new DateTime($settings['end_datetime']);

// Check if voting is allowed
if ($current_time < $start_time || $current_time > $end_time) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Voting Locked</title>
        <link rel="stylesheet" href="homepage.css">
    </head>
    <body>
        <div class="header-holder">
            <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
            <h1>Fatima Computing & Multimedia Society</h1>
            <h2>ANTIPOLO CAMPUS</h2>
        </div>
        <nav class="nav-bar">
            <a href="vote.php" class="nav-button">Cast Your Vote</a>
            <a href="results.php" class="nav-button">View Results</a>
            <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
        </nav>
        <div class="content">
            <h3>Voting is Currently Locked</h3>
            <p>Voting is currently closed. Please check back later.</p>
        </div>
    </body>
    </html>';
    exit;
}

// Check if the user has already voted
$stmt = $conn->prepare("SELECT COUNT(*) FROM votes WHERE student_id = ?");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$stmt->bind_result($vote_count);
$stmt->fetch();
$stmt->close();

if ($vote_count > 0) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Voting Locked</title>
        <link rel="stylesheet" href="homepage.css">
    </head>
    <body>
        <div class="header-holder">
            <img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">
            <h1>Fatima Computing & Multimedia Society</h1>
            <h2>ANTIPOLO CAMPUS</h2>
        </div>
        <nav class="nav-bar">
            <a href="vote.php" class="nav-button">Cast Your Vote</a>
            <a href="results.php" class="nav-button">View Results</a>
            <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
        </nav>
        <div class="content">
            <h3>Voting is Currently Locked</h3>
            <p>You have already voted. Thank you!</p>
        </div>
    </body>
    </html>';
    exit;
}

// Fetch candidates data for each position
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

// Function to fetch candidates by position
function fetchCandidates($conn, $position) {
    $stmt = $conn->prepare("SELECT id, name, partylist FROM candidates WHERE position = ?");
    if (!$stmt) {
        die("SQL Error: " . $conn->error); // Log SQL error
    }
    $stmt->bind_param('s', $position);
    if (!$stmt->execute()) {
        die("Execution Error: " . $stmt->error); // Log execution error
    }
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch candidates for each position
$candidates_data = [];
foreach ($positions as $position) {
    $candidates_data[$position] = fetchCandidates($conn, $position);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($positions as $position) {
        if (isset($_POST[$position])) {
            $candidate_id = $_POST[$position];
            $stmt = $conn->prepare("INSERT INTO votes (student_id, candidate_id, position) VALUES (?, ?, ?)");
            $stmt->bind_param('iis', $student_id, $candidate_id, $position);
            if (!$stmt->execute()) {
                die("Vote Submission Error: " . $stmt->error); // Log submission error
            }
        }
    }
    echo "<script>alert('Thank you for voting!'); window.location.href = 'results.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Page</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="candidate.css">
</head>
<body>


<img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">

<div class="header-holder">
    <h1>Fatima Computing & Multimedia Society</h1>
    <h2>ANTIPOLO CAMPUS</h2>
</div>

<!-- Navigation Bar -->
<nav class="nav-bar">
    <a href="vote.php" class="nav-button">Cast Your Vote</a>
    <a href="results.php" class="nav-button">View Results</a>
    <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
</nav>

<h1 class="main-title">Vote for Your Candidates</h1>

<form method="POST">
    <div class="tabs">
        <?php foreach ($positions as $index => $position): ?>
            <div class="tab <?php echo $index === 0 ? 'active' : ''; ?>" onclick="showTab('<?php echo $position; ?>')">
                <?php echo $position; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php foreach ($positions as $position): ?>
        <div class="tab-content <?php echo $position === 'President' ? 'active' : ''; ?>" id="<?php echo $position; ?>">
            <h3 class="position-title"><?php echo $position; ?> Candidates</h3>
            <?php if (!empty($candidates_data[$position])): ?>
                <?php foreach ($candidates_data[$position] as $candidate): ?>
                    <div>
                        <input type="radio" name="<?php echo $position; ?>" value="<?php echo htmlspecialchars($candidate['id']); ?>" id="candidate-<?php echo htmlspecialchars($candidate['id']); ?>">
                        <label for="candidate-<?php echo htmlspecialchars($candidate['id']); ?>">
                            <?php echo htmlspecialchars($candidate['name']); ?> (<?php echo htmlspecialchars($candidate['partylist']); ?>)
                        </label>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No candidates found.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <button type="submit" class="submit-button">Submit Votes</button>
</form>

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
</script>

</body>
</html>