<?php
session_start();
require_once 'db_connection.php'; // Include your database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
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
    $stmt = $conn->prepare("SELECT * FROM candidates WHERE position = ?");
    $stmt->bind_param('s', $position);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch candidates for each position
$candidates_data = [];
foreach ($positions as $position) {
    $candidates_data[$position] = fetchCandidates($conn, $position);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidates Page</title>
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="candidate.css"> <!-- Link to candidate.css -->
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
<nav class="nav-bar">
    <a href="admin.php" class="nav-button">Students</a>
    <a href="candidates.php" class="nav-button">Candidates</a>
    <a href="setting.php" class="nav-button">Voting Setting</a>
    <a href="votes_admin.php" class="nav-button">Votes</a>
    <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
</nav>

<h1 class="main-title">Candidates Management</h1>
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
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student Number</th>
                    <th>Year/Section</th>
                    <th>Fatima Email</th>
                    <th>Party List</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($candidates_data[$position])): ?>
                    <?php foreach ($candidates_data[$position] as $candidate): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($candidate['name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['student_number']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['yr_section']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['fatima_email']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['partylist']); ?></td>
                            <td class="actions">
                                <a href="edit_candidate.php?id=<?php echo htmlspecialchars($candidate['id']); ?>">Edit</a>
                                <a href="#" onclick="confirmDelete('<?php echo htmlspecialchars($candidate['id']); ?>')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No candidates found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="actions">
            <a href="add_candidate.php?position=<?php echo urlencode($position); ?>" class="add-button">Add Candidate</a>
        </div>
    </div>
<?php endforeach; ?>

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

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this candidate?')) {
            // Perform delete action
            // You can use AJAX or redirect to a delete script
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