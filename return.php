<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$message = "";

if (isset($_POST['return_book'])) {
    $transaction_id = $_POST['transaction_id'];
    $return_date = $_POST['return_date'];

    $transaction = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT * FROM Borrow_Transaction WHERE transaction_id=$transaction_id"));

    $book_id = $transaction['book_id'];
    $due_date = $transaction['due_date'];

    mysqli_query($conn, "UPDATE Borrow_Transaction 
    SET return_date='$return_date', status='Returned'
    WHERE transaction_id=$transaction_id");

    mysqli_query($conn, "UPDATE Book SET available_copies = available_copies + 1 WHERE book_id=$book_id");

    if ($return_date > $due_date) {
        $daysLate = (strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24);
        $fineAmount = $daysLate * 1.00;

        mysqli_query($conn, "INSERT INTO Fine (transaction_id, amount, paid_status)
        VALUES ($transaction_id, $fineAmount, 'Unpaid')");

        $message = "Book returned late. Fine added: $" . $fineAmount;
    } else {
        $message = "Book returned successfully. No fine.";
    }
}

$transactions = mysqli_query($conn, "
SELECT Borrow_Transaction.transaction_id, Member.full_name, Book.title
FROM Borrow_Transaction
JOIN Member ON Borrow_Transaction.member_id = Member.member_id
JOIN Book ON Borrow_Transaction.book_id = Book.book_id
WHERE Borrow_Transaction.status='Borrowed'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Return Book</h1></div>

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
    <h2>Return Book Form</h2>

    <form method="POST">
        <select name="transaction_id" required>
            <option value="">Select Borrowed Book</option>
            <?php while ($t = mysqli_fetch_assoc($transactions)) { ?>
                <option value="<?php echo $t['transaction_id']; ?>">
                    <?php echo $t['full_name'] . " - " . $t['title']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="date" name="return_date" required>
        <button type="submit" name="return_book">Return Book</button>
    </form>

    <p class="success"><?php echo $message; ?></p>
</div>

</body>
</html>