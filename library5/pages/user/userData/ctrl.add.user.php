<?php
require '../../../includes/session.php';
require '../../../includes/conn.php';

if (isset($_POST['submit'])) {
    $firstname  = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname   = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $telephone  = mysqli_real_escape_string($conn, $_POST['telephone']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = mysqli_real_escape_string($conn, $_POST['password']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);

    
    // Insert record
    $sql = "INSERT INTO acc (firstname, middlename, lastname, email, telephone, username, password, role_id)
            VALUES ('$firstname', '$middlename', '$lastname', '$email', '$telephone', '$username', '$password', '$role')";
    $insert = $conn->query($sql);

    if ($insert) {
        $_SESSION['fullname'] = $firstname . ' ' . $lastname;
        $_SESSION['role'] = $role;

        header("Location: ../../login/user.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
