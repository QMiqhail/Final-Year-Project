<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Bookjoyment</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (isset($_SESSION['success'])): ?>
<script>
  alert("<?= $_SESSION['success'] ?>");
</script>
<?php unset($_SESSION['success']); endif; ?>

<div class="navbar">
  <h1>Dashboard</h1>
  <a href="php/logout.php">Logout</a>
</div>

<div class="container">
  <div class="dashboard-links">
    <a href="store.html">Book Store</a>
    <a href="create-book.html">Create New e-Book</a>
    <a href="sales.html">View Sales</a>
    <a href="library.html">My Library</a>
  </div>
</div>

</body>
</html>
