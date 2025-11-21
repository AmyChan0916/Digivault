<?php
require_once '../../../includes/session.php';
require_once '../../../includes/conn.php';

if (!isset($_GET['id'])) {
    header("Location: ../admin_page.php");
    exit();
}

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM library WHERE id = $id");

$_SESSION['message'] = "Book deleted successfully!";
header("Location: ../admin_page.php");
exit();
?>

