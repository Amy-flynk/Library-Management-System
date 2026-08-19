<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$report = mysqli_query($conn, "
SELECT 
    Borrow_Transaction.transaction_id,
    Member.full_name,
    Book.title,
    Borrow_Transaction.issue_date,
    Borrow_Transaction.due_date,
    Borrow_Transaction.return_date,
    Borrow_Transaction.status
FROM Borrow_Transaction
JOIN Member ON Borrow_Transaction.member_id = Member.member_id
JOIN Book ON Borrow_Transaction.book_id = Book.book_id
ORDER BY Borrow_Transaction.transaction_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Reports</h1></div>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="books.php">Books</a>
    <a href="members.php">Members</a>
    <a href="borrow.php">Borrow</a>
    <a href="return.php">Return</a>
    <a href="fines.php">Fines</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Borrowing Report</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Book</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($report)) { ?>
        <tr>
            <td><?php echo $row['transaction_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['issue_date']; ?></td>
            <td><?php echo $row['due_date']; ?></td>
            <td><?php echo $row['return_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>