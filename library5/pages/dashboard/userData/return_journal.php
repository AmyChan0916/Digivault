<?php

$borrow_id = $_GET['borrow_id'];

$journal = mysqli_query($conn, "SELECT * FROM borrowed_journal WHERE id ='$borrow_id'");
$select_journal = mysqli_fetch_array($journals);
$journal_name = $select_journal['journal_title']; 

mysqli_query($conn,"UPDATE library SET availability = 'Available' WHERE title = '$journal_name'"); 
mysqli_query($conn, "DELETE FROM borrowed_journals WHERE id = '$borrow_id'");

header('location: ../user_page.php');