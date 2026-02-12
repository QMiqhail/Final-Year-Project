<?php
include 'db.php';

$title = $_POST['title'];
$author = $_POST['author'];
$price = $_POST['price'];

$file = $_FILES['ebook']['name'];
$path = "../uploads/" . $file;
move_uploaded_file($_FILES['ebook']['tmp_name'], $path);

$conn->query("INSERT INTO books (title, author, price, file_path)
              VALUES ('$title','$author','$price','$path')");

header("Location: ../dashboard.php");
?>
