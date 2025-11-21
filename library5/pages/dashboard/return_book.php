<?php
require_once '../../../includes/conn.php';

$borrow_id = $_GET['borrow_id'];

$books = mysqli_query($conn, "SELECT * FROM borrowed_books WHERE id ='$borrow_id'");
$select_book = mysqli_fetch_array($books);
$book_name = $select_book['book_title'];

mysqli_query($conn,"UPDATE library SET availability = 'Available' WHERE title = '$book_name'");
mysqli_query($conn, "DELETE FROM borrowed_books WHERE id = '$borrow_id'");


$borrow_id = $_GET['borrow_id'];

$books = mysqli_query($conn, "SELECT * FROM borrowed_journals WHERE id ='$borrow_id'");
$select_book = mysqli_fetch_array($books);
$book_name = $select_book['book_title'];

mysqli_query($conn,"UPDATE library SET availability = 'Available' WHERE title = '$book_name'");
mysqli_query($conn, "DELETE FROM borrowed_books WHERE id = '$borrow_id'");


header('location: ../user_page.php');