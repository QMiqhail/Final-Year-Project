<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM books";
$result = $conn->query($sql);

echo "<h2>Available e-Books</h2>";

while ($book = $result->fetch_assoc()) {

    // Check if user already purchased
    $check = "
      SELECT * FROM purchases
      WHERE user_id = $user_id AND book_id = {$book['id']}
    ";
    $purchased = $conn->query($check)->num_rows > 0;

    echo "<div style='margin-bottom:20px; padding:15px; border:1px solid #ccc; border-radius:8px;'>
            <h3>{$book['title']}</h3>
            <p>Author: {$book['author']}</p>
            <p>Price: RM {$book['price']}</p>";

    if ($purchased) {
        echo "<p style='color:green; font-weight:bold;'>Purchased</p>
              <a href='../reader.php?book={$book['id']}'>Read Now</a>";
    } else {
        echo "<form action='purchase.php' method='POST'>
                <input type='hidden' name='book_id' value='{$book['id']}'>
                <button type='submit'>Purchase</button>
              </form>";
    }

    echo "</div>";
}
