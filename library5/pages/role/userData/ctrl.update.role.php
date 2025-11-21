<?php
require '../../../includes/conn.php';

$id = $_GET['role_id'];

if (isset($_POST['submit'])) {

    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $check_role = mysqli_query($conn, "SELECT * FROM tbl_roles WHERE role = '$role' AND role_id NOT IN ('$id')");
    $result_role = mysqli_num_rows($check_role);

    if ($result_role == 0) {
        
        $update_role = mysqli_query($conn, "UPDATE tbl_roles SET role = '$role' WHERE role_id = '$id'");
        header("location: ../update.role.php?role_id=". $id);

    } else {
        header("location: ../update.role.php?role_id=". $id);
    }

    

}


?>