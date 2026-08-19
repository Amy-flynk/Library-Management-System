<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $isbn = $_POST['isbn'];
    $edition = $_POST['edition'];
    $year = $_POST['year'];
    $copies = $_POST['copies'];
    $publisher = $_POST['publisher_id'];
    $category = $_POST['category_id'];

    $sql = "INSERT INTO Book 
    (title, isbn, edition, year_published, total_copies, available_copies, publisher_id, category_id, branch_id)
    VALUES 
    ('$title', '$isbn', '$edition', '$year', '$copies', '$copies', '$publisher', '$category', 1)";

    mysqli_query($conn, $sql);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Book WHERE book_id=$id");
}

$books = mysqli_query($conn, "
SELECT Book.*, Category.category_name, Publisher.publisher_name
FROM Book
LEFT JOIN Category ON Book.category_id = Category.category_id
LEFT JOIN Publisher ON Book.publisher_id = Publisher.publisher_id
");

$categories = mysqli_query($conn, "SELECT * FROM Category");
$publishers = mysqli_query($conn, "SELECT * FROM Publisher");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Book Management</h1></div>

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
    <h2>Add New Book</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Book title" required>
        <input type="text" name="isbn" placeholder="ISBN" required>
        <input type="text" name="edition" placeholder="Edition">
        <input type="number" name="year" placeholder="Year">
        <input type="number" name="copies" placeholder="Total copies" required>

        <select name="publisher_id" required>
            <option value="">Select Publisher</option>
            <?php while ($p = mysqli_fetch_assoc($publishers)) { ?>
                <option value="<?php echo $p['publisher_id']; ?>">
                    <?php echo $p['publisher_name']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $c['category_id']; ?>">
                    <?php echo $c['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="add_book">Add Book</button>
    </form>

    <h2>Book List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Publisher</th>
            <th>Total</th>
            <th>Available</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($books)) { ?>
        <tr>
            <td><?php echo $row['book_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['isbn']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            <td><?php echo $row['publisher_name']; ?></td>
            <td><?php echo $row['total_copies']; ?></td>
            <td><?php echo $row['available_copies']; ?></td>
            <td>
                <a class="btn delete" href="books.php?delete=<?php echo $row['book_id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>