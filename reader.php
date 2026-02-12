<?php
include "php/db.php";

$book_id = $_GET['book'];
$sql = "SELECT * FROM books WHERE id=$book_id";
$book = $conn->query($sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= $book['title'] ?></title>
</head>
<body>

<h2><?= $book['title'] ?></h2>

<iframe
  src="<?= $book['file_path'] ?>"
  width="100%"
  height="600px">
</iframe>
<form action="php/rate.php" method="POST">
  <input type="hidden" name="book_id" value="<?= $book_id ?>">
  <label>Rate this book:</label>
  <select name="rating">
    <option value="1">1 ⭐</option>
    <option value="2">2 ⭐⭐</option>
    <option value="3">3 ⭐⭐⭐</option>
    <option value="4">4 ⭐⭐⭐⭐</option>
    <option value="5">5 ⭐⭐⭐⭐⭐</option>
  </select>
  <button type="submit">Submit</button>
</form>

</body>
</html>
