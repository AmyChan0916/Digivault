<?php
require_once '../../../includes/conn.php';

if (!isset($_POST['submit'])) return;

$journal_title = mysqli_real_escape_string($conn, $_POST['title']);
$journal_author = mysqli_real_escape_string($conn, $_POST['author']);
$journal_publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
$journal_isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
$journal_genre = mysqli_real_escape_string($conn, $_POST['genre']);
$availability = $_POST['availability'];

mysqli_query($conn, "INSERT INTO library (title, author, publisher, isbn, genre, availability) VALUES ('$journal_title', '$journal_author', 
'$journal_publisher', '$jouranl_isbn', '$journal_genre', '$availability')");
header("location: ../admin_page.php");
