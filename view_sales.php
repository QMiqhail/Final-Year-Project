<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT books.title, COUNT(purchases.id) AS total_sales
FROM purchases
JOIN books ON purchases.book_id = books.id
GROUP BY books.id
";

$result = $conn->query($sql);

echo "<h2>Sales Summary</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Book</th><th>Total Sales</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['title']}</td>
            <td>{$row['total_sales']}</td>
          </tr>";
}
echo "</table>";
