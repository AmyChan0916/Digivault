<?php
require_once '../../../includes/conn.php';

if (!isset($_POST['submit'])) return;

$research_title = mysqli_real_escape_string($conn, $_POST['title']);
$research_author = mysqli_real_escape_string($conn, $_POST['author']);
$research_publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
$research_isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
$research_genre = mysqli_real_escape_string($conn, $_POST['genre']);
$availability = $_POST['availability'];

mysqli_query($conn, "INSERT INTO library (title, author, publisher, isbn, genre, availability) VALUES ('$research_title', '$research_author', 
'$research_publisher', '$research_isbn', '$research_genre', '$availability')");
header("location: ../admin_page.php");
