<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];
$rating = $_POST['rating'];

$sql = "
INSERT INTO ratings (user_id, book_id, rating)
VALUES ($user_id, $book_id, $rating)
";

$conn->query($sql);
header("Location: ../reader.php?book=$book_id");
exit();
