<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'db_lcs');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$results = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_query = $_POST['search_query'];

    $stmt = $conn->prepare("SELECT * FROM library WHERE title LIKE ? OR author LIKE ?");
    $search = "%{$search_query}%";
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $row['is_borrowed'] = ($row['availability'] === 'Borrowed');
            $results[] = $row;
        }
    } else {
        $results = null;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Search</title>
<?php require_once '../../includes/links.php'; ?>
<style>
    #search_query { width: 50%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; font-size: 16px; }
    #submit { padding: 10px 20px; border: none; background-color: #bb2d2d; color: white; border-radius: 5px; font-size: 16px; cursor: pointer; }
    #submit:hover { background-color: #9b2424; }

    .search-results { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 20px; }
    .book-card { background-color: #f8f8f8; border: 1px solid #ddd; border-radius: 10px; padding: 15px; width: 250px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; position: relative; }
    .book-card h3 { margin: 10px 0; font-size: 18px; color: #bb2d2d; }
    .view-btn, .borrowBtn { padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
    .view-btn { background-color: #db2d2d; color: white; }
    .view-btn:hover { background-color: #9b2424; }
    .borrowBtn { background-color: #f5665b; color: white; }
    .borrowBtn:disabled { background-color: grey; cursor: not-allowed; }

    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
    .modal-content { background: #fff; margin: 10% auto; padding: 20px; width: 50%; border-radius: 10px; position: relative; }
    .close { color: red; float: right; font-size: 24px; font-weight: bold; text-decoration: none; }
    .close:hover { color: darkred; }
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
        <div class="col-sm-6"><h1 class="m-0">Library Search / Literature</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Search</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <center>
        <img src="../../dist/img/a.png" alt="library_logo" width="300px" height="300px"><br><br>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
          <input type="text" id="search_query" name="search_query" placeholder="Enter book title or author" required>
          <input type="submit" value="Search" id="submit">
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if ($results): ?>
                <div class="search-results">
                <?php foreach ($results as $book): 
                      $modalId = "modal_".$book['id']; 
                      $borrowDisabled = $book['is_borrowed'] ? 'disabled' : ''; ?>
                    <!-- Only show title and view button initially -->
                    <div class="book-card">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <button class="view-btn" data-modal="<?php echo $modalId; ?>">View Details</button>
                    </div>

                    <!-- Modal shows full details -->
                    <div id="<?php echo $modalId; ?>" class="modal">
                      <div class="modal-content">
                        <div class="text-end">
                          <a href="#" class="close">&times;</a>
                        </div>
                        <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                        <p>
                          Author: <?php echo htmlspecialchars($book['author']); ?><br>
                          Publisher: <?php echo htmlspecialchars($book['publisher']); ?><br>
                          ISBN: <?php echo htmlspecialchars($book['isbn']); ?><br>
                          Availability: <span style="color:<?php echo $book['is_borrowed'] ? 'red' : 'green'; ?>;"><?php echo $book['availability']; ?></span>
                        </p>
                        <form method="post" action="userData/borrow_book.php">
                          <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                          <button type="submit" class="borrowBtn" data-title="<?php echo htmlspecialchars($book['title']); ?>" <?php echo $borrowDisabled; ?>>Borrow</button>
                        </form>
                      </div>
                    </div>

                <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">No book found in the library.</div>
            <?php endif; ?>
        <?php endif; ?>
      </center>
    </div>
  </section>
</div>

<?php require '../../includes/footer.php'; ?>
<?php require '../../includes/scripts.php'; ?>
</div>

<script>
  // Open modal
  document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = document.getElementById(btn.dataset.modal);
      modal.style.display = 'block';
    });
  });

  // Close modal
  document.querySelectorAll('.close').forEach(closeBtn => {
    closeBtn.addEventListener('click', e => {
      e.preventDefault();
      const modal = closeBtn.closest('.modal');
      modal.style.display = 'none';
    });
  });

  // Close when clicking outside modal
  window.onclick = function(event) {
    if(event.target.classList.contains('modal')) {
      event.target.style.display = 'none';
    }
  };

  // Borrow confirmation
  document.querySelectorAll('.borrowBtn').forEach(btn => {
    btn.addEventListener('click', function(event){
      const title = this.dataset.title;
      if(!confirm(`Do you want to borrow "${title}"?`)){
        event.preventDefault();
      }
    });
  });
</script>
</body>
</html>
