<?php

$borrow_id = $_GET['borrow_id'];

$literature = mysqli_query($conn, "SELECT * FROM borrowed_literature WHERE id ='$borrow_id'");
$select_literature = mysqli_fetch_array($research);
$literature_name = $select_literature['literature_title']; 

mysqli_query($conn,"UPDATE library SET availability = 'Available' WHERE title = '$literature_name'"); 
mysqli_query($conn, "DELETE FROM borrowed_literature WHERE id = '$borrow_id'");

header('location: ../user_page.php');