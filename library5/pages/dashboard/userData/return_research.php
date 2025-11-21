<?php

$borrow_id = $_GET['borrow_id'];

$research = mysqli_query($conn, "SELECT * FROM borrowed_research WHERE id ='$borrow_id'");
$select_research = mysqli_fetch_array($research);
$research_name = $select_research['research_title'];

mysqli_query($conn,"UPDATE library SET availability = 'Available' WHERE title = '$research_name'"); 
mysqli_query($conn, "DELETE FROM borrowed_research WHERE id = '$borrow_id'");

header('location: ../user_page.php');