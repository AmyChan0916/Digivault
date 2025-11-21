<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['literature_id'])) {
    $literature_id = $_POST['literature_id'];
    $user_id = $_SESSION['user_id'];

    $conn = new mysqli('localhost', 'root', '', 'db_lcs');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql_select_literature = "SELECT * FROM library WHERE id = '$literature_id'";
    $result_literature = $conn->query($sql_select_literature);
    if ($result_literature->num_rows > 0) {
        $row_literature = $result_literature->fetch_assoc();
        $literature_title = $row_literature['title'];
        $borrow_date = date("Y-m-d");

        mysqli_query($conn, "UPDATE library SET availability = 'Borrowed' WHERE id = '$literature_id'");
        $sql_insert_borrowed = "INSERT INTO borrowed_literature (user_id, literature_id, literature_title, borrow_date) 
                                VALUES ('$user_id', '$literature_id', '$literature_title', '$borrow_date')";
        if ($conn->query($sql_insert_borrowed) === TRUE) {
            header("Location: ../user_page2.php");
            exit();
        } else {
            $error_message = "Error: " . $sql_insert_borrowed . "<br>" . $conn->error;
        }
    } else {
        $error_message = "Literature item not found.";
    }

    $conn->close();
} else {
    header("Location: ../user_page2.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Borrow Literature</title>
  <?php require_once '../../includes/links.php'; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../../dist/img/a.png" alt="sfaclogo" height="200" width="200">
  </div>

  <?php require_once '../../includes/navbar.php'; ?>
  <?php require_once '../../includes/sidebar.php'; ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Borrow Literature</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Borrow</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <section class="content">
      <div class="container-fluid">
        <center>
          <img src="../../dist/img/a.png" alt="library_logo" width="300px" height="300px"><br><br>
          <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" style="width:60%;">
              <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
          <?php else: ?>
            <div class="alert alert-success" style="width:60%;">
              <strong>Success!</strong> Borrow transaction completed successfully.
            </div>
          <?php endif; ?>
          <br><a href="../user_page2.php" class="btn btn-primary">Back to Library</a>
        </center>
      </div>
    </section>
  </div>

  <?php require '../../includes/footer.php'; ?>

</div>
<?php require '../../includes/scripts.php'; ?>
</body>
</html>