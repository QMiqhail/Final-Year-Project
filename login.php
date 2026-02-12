<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // success message
        $_SESSION['success'] = "Login successful. Welcome, " . $user['username'] . "!";
        header("Location: ../dashboard.php");
        exit();
    }
}

// error message
$_SESSION['error'] = "Invalid email or password. Please try again.";
header("Location: ../login.php");
exit();
