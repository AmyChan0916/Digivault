<?php
require_once '../../../includes/conn.php';

if (!isset($_POST['submit'])) return;

$literature_title = mysqli_real_escape_string($conn, $_POST['title']);
$literature_author = mysqli_real_escape_string($conn, $_POST['author']);
$literature_publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
$literature_isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
$literature_genre = mysqli_real_escape_string($conn, $_POST['genre']);
$availability = $_POST['availability'];

mysqli_query($conn, "INSERT INTO library (title, author, publisher, isbn, genre, availability) VALUES ('$literature_title', '$literature_author', 
'$literature_publisher', '$literature_isbn', '$literature_genre', '$availability')");
header("location: ../admin_page.php");
