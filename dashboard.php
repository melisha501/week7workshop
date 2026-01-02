<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $theme === 'dark' ? '#000' : '#fff'; ?>;
            color: <?php echo $theme === 'dark' ? '#fff' : '#000'; ?>;
            font-family: Arial;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['student_name']; ?> 👋</h2>

<a href="dashboard.php">Dashboard</a> |
<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

<p>You are logged in using session-based authentication.</p>

</body>
</html>