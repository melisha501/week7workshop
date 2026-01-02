<?php
require 'db.php';

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password'];

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert using prepared statement
    $stmt = $pdo->prepare(
        "INSERT INTO students (student_id, full_name, password_hash)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$student_id, $full_name, $hashedPassword]);

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Student Registration</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Full Name: <input type="text" name="full_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Already registered? Login</a>

</body>
</html>