<?php
session_start();
require_once 'db_connection.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Voting System Homepage</title>
    <link rel="stylesheet" href="admin.css">
   
</head>
<body>


<img src="fcmsname.png" alt="Fatima Computing & Multimedia Society" class="header-image">

<div class="header-holder">
    <h1>Fatima Computing & Multimedia Society</h1>
    <h2>ANTIPOLO CAMPUS</h2>
</div>

<h1 class="main-title">Official Voting System</h1>
<p>Welcome to the official voting system. Please select an action from the navigation above.</p>


<nav class="nav-bar">
    <a href="vote.php" class="nav-button">Cast Your Vote</a>
    <a href="results.php" class="nav-button">View Results</a>
    <a href="login.php" class="nav-button" style="float: right;">Sign Out</a>
</nav>

</body>
</html>