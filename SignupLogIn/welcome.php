<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome to the Admin Dashboard</h2>
    <p>Hello, <?php echo $_SESSION['email']; ?>! You have successfully logged in.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
