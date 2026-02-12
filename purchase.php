<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];

// Prevent duplicate purchase
$check = "
SELECT * FROM purchases
WHERE user_id = $user_id AND book_id = $book_id
";

if ($conn->query($check)->num_rows === 0) {
    $sql = "
    INSERT INTO purchases (user_id, book_id)
    VALUES ($user_id, $book_id)
    ";
    $conn->query($sql);
}

// Redirect to library
header("Location: ../library.html");
exit();
