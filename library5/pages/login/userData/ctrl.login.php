<?php 
require '../../../includes/session.php';
require '../../../includes/conn.php';

if (isset($_POST['submit'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check_username = mysqli_query($conn, "SELECT * FROM acc 
    LEFT JOIN roles ON acc.role_id = roles.role_id
    WHERE username = '$username'");
    $result = mysqli_num_rows($check_username);

    if ($result != 0) {
        $row = mysqli_fetch_array($check_username);
        $pass_result = password_verify($password, $row['password']);

        if($result) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['firstname'] . " " . $row['middlename'] . " ". $row['lastname'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['number'] = $ros['number'];

            header('location: ../../home/home.php');
        } else {
            header('location: ../user.php');
        }
    } else {
            header('location: ../user.php');
    }

}
?>