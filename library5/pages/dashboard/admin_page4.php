<?php
require_once '../../includes/session.php';
require_once '../../includes/conn.php';
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Search</title>
<?php require_once '../../includes/links.php'; ?>
<style>
body {font-family: Arial, Helvetica, sans-serif;}

/* Buttons */
button {
  background-color: #bb2d2d;
  color: white;
  padding: 8px 16px;
  margin: 5px 0;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
}
button:hover { opacity: 0.9; }

/* Cancel Button */
.cancelbtn {
  background-color: #f44336;
}
.cancelbtn:hover { background-color: darkred; }

/* Modal Background */
.modal {
  display: none; 
  position: fixed; 
  z-index: 1000; 
  left: 0;
  top: 0;
  width: 100%; 
  height: 100%; 
  overflow: auto; 
  background-color: rgba(0,0,0,0.4);
}

/* Modal Content Box */
.modal-content {
  background-color: #fefefe;
  margin: 10% auto;
  border: 1px solid #888;
  width: 50%; /* smaller width for sidebar-safe layout */
  border-radius: 10px;
  padding: 20px;
  position: relative;
  animation: animatezoom 0.4s;
}

/* Close Button */
.close {
  position: absolute;
  right: 20px;
  top: 10px;
  color: #000;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}
.close:hover { color: red; }

/* Zoom Animation */
@keyframes animatezoom {
  from {transform: scale(0)} 
  to {transform: scale(1)}
}

/* Table Styling */
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 14px;
}
.table th, .table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: center;
}
.table th {
  background-color: #bb2d2d;
  color: white;
}

/* Responsive fix for small screens */
@media screen and (max-width: 768px) {
  .modal-content {
    width: 90%;
  }
}
</style>
</head>

<body class="hold-transition">
<div class="wrapper">

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Admin Page</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Admin Page</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="col3">
      <div class="content2">
        <hr><br>
        <h3>Add a Book</h3><br>
        <form method="post" action="userData/add_book.php">
          <div class="container">
            <div class="col-md-6">
              <label for="book_title">Book Title:</label>
              <input class="form-control" type="text" id="book_title" name="title" required>
            </div>
          </div>

          <div class="container">
            <div class="col-md-6">
              <label for="author">Author:</label>
              <input class="form-control" type="text" id="author" name="author" required>
            </div>
          </div>

          <div class="container">
            <div class="col-md-6">
              <label for="publisher">Publisher:</label>
              <input class="form-control" type="text" id="publisher" name="publisher" required>
            </div>
          </div>

          <div class="container">
            <div class="col-md-6">
              <label for="isbn">ISBN:</label>
              <input class="form-control" type="text" id="isbn" name="isbn" required>
            </div>
          </div>

          <div class="container">
            <div class="col-md-6">
              <label for="genre">Genre(s):</label>
              <input class="form-control" type="text" id="genre" name="genre" required>
            </div>
          </div>

          <div class="container">
            <div class="col-md-6">
              <label for="availability">Availability:</label><br>
              <input class="form-check-input" type="radio" name="availability" value="Available" checked> Available<br>
              <input class="form-check-input" type="radio" name="availability" value="Borrowed"> Borrowed
            </div>
          </div>

          <div class="row mt-3">
            <div class="col-md-8 d-flex align-items-center gap-4">
                <button class="btn btn-primary me-4" type="submit" name="submit">Submit</button>
                <button type="button" onclick="document.getElementById('id01').style.display='block'" class="btn btn-secondary">View</button>
            </div>
        </div>
        </form>
      </div>
    </div>
  </section>
</div>

<!-- Modal for Book Details -->
<!-- Modal for Book Details -->
<div id="id01" class="modal">
  <div class="modal-content animate">
    <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
    <h4 style="text-align:center;color:#bb2d2d;">Book Details</h4>
    <table class="table">
      <thead>
        <tr>
          <th>Book Title</th>
          <th>Author</th>
          <th>Publisher</th>
          <th>Status</th>
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Teacher'): ?>
            <th>Actions</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $books = mysqli_query($conn, "SELECT * FROM library");
        while ($book = mysqli_fetch_array($books)) {
          echo "<tr>
                  <td>" . htmlspecialchars($book['title']) . "</td>
                  <td>" . htmlspecialchars($book['author']) . "</td>
                  <td>" . htmlspecialchars($book['publisher']) . "</td>
                  <td>" . htmlspecialchars($book['availability']) . "</td>";
          
          // Add actions for teachers/admins
          if (isset($_SESSION['role']) && $_SESSION['role'] === 'Teacher') {
            echo "<td>
                    <a href='book_edit.php?id=" . $book['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='adminData/book_delete.php?id=" . $book['id'] . "' 
                       class='btn btn-danger btn-sm'
                       onclick='return confirm(\"Are you sure you want to delete this book?\");'>
                       Delete
                    </a>
                  </td>";
          }
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
    <div style="text-align:right; margin-top:10px;">
      <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Close</button>
    </div>
  </div>
</div>
<script>
window.onclick = function(event) {
  var modal = document.getElementById('id01');
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
    <?php require '../../includes/footer.php'; ?>
    <?php require '../../includes/scripts.php'; ?>
</body>
</html>
