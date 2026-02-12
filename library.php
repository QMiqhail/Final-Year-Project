<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT books.*
FROM purchases
JOIN books ON purchases.book_id = books.id
WHERE purchases.user_id = $user_id
";

$result = $conn->query($sql);

echo "<h2>Your e-Books</h2>";

while ($row = $result->fetch_assoc()) {
    echo "<p>
      <strong>{$row['title']}</strong><br>
      <a href='../reader.php?book={$row['id']}'>Read</a>
    </p><hr>";
}
