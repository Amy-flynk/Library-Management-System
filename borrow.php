<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$message = "";

if (isset($_POST['borrow'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];
    $librarian_id = 1;
    $issue_date = $_POST['issue_date'];
    $due_date = $_POST['due_date'];

    $book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT available_copies FROM Book WHERE book_id=$book_id"));

    if ($book['available_copies'] > 0) {
        mysqli_query($conn, "INSERT INTO Borrow_Transaction
        (member_id, book_id, librarian_id, issue_date, due_date, status)
        VALUES ('$member_id', '$book_id', '$librarian_id', '$issue_date', '$due_date', 'Borrowed')");

        mysqli_query($conn, "UPDATE Book SET available_copies = available_copies - 1 WHERE book_id=$book_id");

        $message = "Book borrowed successfully.";
    } else {
        $message = "Book is not available.";
    }
}

$members = mysqli_query($conn, "SELECT * FROM Member");
$books = mysqli_query($conn, "SELECT * FROM Book WHERE available_copies > 0");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Borrow Book</h1></div>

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
    <h2>Borrow Book Form</h2>

    <form method="POST">
        <select name="member_id" required>
            <option value="">Select Member</option>
            <?php while ($m = mysqli_fetch_assoc($members)) { ?>
                <option value="<?php echo $m['member_id']; ?>">
                    <?php echo $m['full_name']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while ($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $b['book_id']; ?>">
                    <?php echo $b['title']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="date" name="issue_date" required>
        <input type="date" name="due_date" required>

        <button type="submit" name="borrow">Borrow Book</button>
    </form>

    <p class="success"><?php echo $message; ?></p>
</div>

</body>
</html>
