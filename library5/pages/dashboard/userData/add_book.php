<?php
require_once '../../../includes/conn.php';

if (!isset($_POST['submit'])) return;

$book_title = mysqli_real_escape_string($conn, $_POST['title']);
$book_author = mysqli_real_escape_string($conn, $_POST['author']);
$book_publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
$book_isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
$book_genre = mysqli_real_escape_string($conn, $_POST['genre']);
$availability = $_POST['availability'];

mysqli_query($conn, "INSERT INTO library (title, author, publisher, isbn, genre, availability) VALUES ('$book_title', '$book_author', '$book_publisher', '$book_isbn', '$book_genre', '$availability')");
header("location: ../admin_page.php");
