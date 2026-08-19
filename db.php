<?php
$conn = new mysqli(
    "127.0.0.1",
    getenv("DB_USERNAME") ?: "root",
    getenv("DB_PASSWORD") ?: "",
    "LibraryManagementSystem",
    8889
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
