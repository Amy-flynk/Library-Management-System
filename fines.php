<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_GET['paid'])) {
    $id = $_GET['paid'];
    mysqli_query($conn, "UPDATE Fine SET paid_status='Paid' WHERE fine_id=$id");
}

$fines = mysqli_query($conn, "
SELECT Fine.*, Member.full_name, Book.title
FROM Fine
JOIN Borrow_Transaction ON Fine.transaction_id = Borrow_Transaction.transaction_id
JOIN Member ON Borrow_Transaction.member_id = Member.member_id
JOIN Book ON Borrow_Transaction.book_id = Book.book_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fines</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Fine Management</h1></div>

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
    <h2>Fine List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Book</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($fines)) { ?>
        <tr>
            <td><?php echo $row['fine_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td>$<?php echo $row['amount']; ?></td>
            <td><?php echo $row['paid_status']; ?></td>
            <td>
                <?php if ($row['paid_status'] == 'Unpaid') { ?>
                    <a class="btn" href="fines.php?paid=<?php echo $row['fine_id']; ?>">Mark Paid</a>
                <?php } else { ?>
                    Paid
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>