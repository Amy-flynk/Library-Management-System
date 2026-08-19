<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}

if (isset($_POST['add_member'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_query($conn, "INSERT INTO Member 
    (full_name, email, phone, address, date_joined, branch_id)
    VALUES ('$name', '$email', '$phone', '$address', CURDATE(), 1)");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Member WHERE member_id=$id");
}

$members = mysqli_query($conn, "SELECT * FROM Member");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Members</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header"><h1>Member Management</h1></div>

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
    <h2>Add New Member</h2>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="address" placeholder="Address">
        <button type="submit" name="add_member">Add Member</button>
    </form>

    <h2>Member List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date Joined</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($members)) { ?>
        <tr>
            <td><?php echo $row['member_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['date_joined']; ?></td>
            <td>
                <a class="btn delete" href="members.php?delete=<?php echo $row['member_id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>