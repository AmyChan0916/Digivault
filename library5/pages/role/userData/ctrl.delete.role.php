<?php
require '../../../includes/conn.php';

$id = $_GET['role_id'];

$delete_user = mysqli_query($conn, "DELETE FROM tbl_roles WHERE role_id = '$id'");
header("location: ../list.role.php");   

?>