<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['journal_id'])) {
    $journal_id = $_POST['journal_id'];
    $user_id = $_SESSION['user_id'];

    $conn = new mysqli('localhost', 'root', '', 'db_lcs');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql_select_journal = "SELECT * FROM library WHERE id = '$journal_id'";
    $result_journal = $conn->query($sql_select_journal);
    if ($result_journal->num_rows > 0) {
        $row_journal = $result_journal->fetch_assoc();
        $journal_title = $row_journal['title'];
        $borrow_date = date("Y-m-d");

        mysqli_query($conn, "UPDATE library SET availability = 'Borrowed' WHERE id = '$journal_id'");
        $sql_insert_borrowed = "INSERT INTO borrowed_journals (user_id, journal_id, journal_title, borrow_date) 
                                VALUES ('$user_id', '$journal_id', '$journal_title', '$borrow_date')";
        if ($conn->query($sql_insert_borrowed) === TRUE) {
            header("Location: ../journal.php");
            exit();
        } else {
            $error_message = "Error: " . $sql_insert_borrowed . "<br>" . $conn->error;
        }
    } else {
        $error_message = "Journal not found.";
    }

    $conn->close();
} else {
    header("Location: ../journal.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Borrow Journal</title>
  <?php require_once '../../includes/links.php'; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php require_once '../../includes/navbar.php'; ?>
  <?php require_once '../../includes/sidebar.php'; ?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Borrow Journals</h1>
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
          <br><a href="journal.php" class="btn btn-primary">Back to Library</a>
        </center>
      </div>
    </section>
  </div>
  <?php require '../../includes/footer.php'; ?>
</div>
<?php require '../../includes/scripts.php'; ?>
</body>
</html>