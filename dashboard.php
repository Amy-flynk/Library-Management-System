<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Library Management System</h1>

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

<div class="menu">
    <a href="books.php">Manage Books</a>
    <a href="members.php">Manage Members</a>
    <a href="borrow.php">Borrow Book</a>
    <a href="return.php">Return Book</a>
    <a href="fines.php">View Fines</a>
    <a href="reports.php">Reports</a>
</div>

<br><br>

<a href="logout.php">Logout</a>

</body>
</html>
