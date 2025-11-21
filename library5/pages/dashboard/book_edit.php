<?php
require '../../includes/session.php';
require '../../includes/conn.php';

// Restrict access to Teachers only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') {
    header("Location: book_list.php");
    exit();
}

// Get book ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('No book selected.'); window.location.href='book_list.php';</script>";
    exit();
}

$book_id = intval($_GET['id']);

// Fetch book info
$query = mysqli_query($conn, "SELECT * FROM library WHERE id = '$book_id'");
if (mysqli_num_rows($query) == 0) {
    echo "<script>alert('Book not found.'); window.location.href='book_list.php';</script>";
    exit();
}
$book = mysqli_fetch_assoc($query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);

    $update = mysqli_query($conn, "
        UPDATE library 
        SET title = '$title', author = '$author', publisher = '$publisher', availability = '$availability' 
        WHERE id = '$book_id'
    ");

    if ($update) {
        echo "<script>alert('Book updated successfully!'); window.location.href='book_list.php';</script>";
    } else {
        echo "<script>alert('Error updating book.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <?php require '../../includes/links.php'; ?>
    <style>
        .edit-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .edit-container h2 {
            text-align: center;
            color: #bb2d2d;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .save-btn {
            background-color: #bb2d2d;
            color: #fff;
        }
        .save-btn:hover {
            background-color: #9b2424;
        }
        .back-btn {
            background-color: #6c757d;
            color: #fff;
            margin-right: 10px;
        }
        .back-btn:hover {
            background-color: #5a6268;
        }
        .btn-container {
            display: flex;
            justify-content: flex-end;
        }
    </style>
</head>
<body class="hold-transition">
    <?php require '../../includes/navbar.php'; ?>
    <?php require '../../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content">
            <div class="edit-container">
                <h2>Edit Book</h2>
                <form method="POST">
                    <label for="title">Book Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

                    <label for="author">Author:</label>
                    <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

                    <label for="publisher">Publisher:</label>
                    <input type="text" id="publisher" name="publisher" value="<?php echo htmlspecialchars($book['publisher']); ?>" required>

                    <label for="availability">Status:</label>
                    <select id="availability" name="availability" required>
                        <option value="Available" <?php if ($book['availability'] == 'Available') echo 'selected'; ?>>Available</option>
                        <option value="Borrowed" <?php if ($book['availability'] == 'Borrowed') echo 'selected'; ?>>Borrowed</option>
                        <option value="Not Available" <?php if ($book['availability'] == 'Not Available') echo 'selected'; ?>>Not Available</option>
                    </select>

                    <div class="btn-container">
                        <button type="button" class="back-btn" onclick="window.location.href='book_list.php'">Back</button>
                        <button type="submit" class="save-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <?php require '../../includes/footer.php'; ?>
    <?php require '../../includes/scripts.php'; ?>
</body>
</html>
