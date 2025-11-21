    <?php
    require '../../includes/session.php';
    require '../../includes/conn.php';

    $user_id = $_SESSION['user_id'];
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Library Search</title>
        <?php require '../../includes/links.php'; ?>
        <style>
            #search_query {
                width: 50%;
                padding: 10px;
                border-radius: 5px;
                border: 1px solid #ccc;
                font-size: 16px;
            }

            #submit {
                padding: 10px 20px;
                border: none;
                background-color: #bb2d2d;
                color: white;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
            }

            #submit:hover {
                background-color: #9b2424;
            }

            .search-results {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px;
                margin-top: 20px;
            }

            .book-card {
                background-color: #f8f8f8;
                border: 1px solid #ddd;
                border-radius: 10px;
                padding: 15px;
                width: 250px;
                box-shadow: 0 2px 5px rgba(77, 75, 75, 0.1);
                text-align: center;
                position: relative;
            }

            .book-card h3 {
                margin: 10px 0;
                font-size: 18px;
                color: #bb2d2d;
            }

            .view-btn,
            .borrowBtn {
                padding: 5px 10px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin-top: 10px;
            }

            .view-btn {
                background-color: #db2d2d;
                color: white;
            }

            .view-btn:hover {
                background-color: #9b2424;
            }

            .borrowBtn {
                background-color: #f5665b;
                color: white;
            }

            .borrowBtn:disabled {
                background-color: grey;
                cursor: not-allowed;
            }

            .modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: ;
            }

            .modal-content {
                background: #fff;
                margin: 10% auto;
                padding: 20px;
                width: 50%;
                border-radius: 10px;
                position: relative;
            }

            .close {
                color: red;
                float: right;
                font-size: 24px;
                font-weight: bold;
                text-decoration: none;
            }

            .close:hover {
                color: darkred;
            }
        </style>
    </head>

    <body class="hold-transition">
        <div class="wrapper">

            <?php require '../../includes/navbar.php'; ?>
            <?php require '../../includes/sidebar.php'; ?>

            <div class="content-wrapper">
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0">Book List</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item active">Book List</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="content">
                    
                    <br>
        <table class="table table-bordered table-hover text-center">
        <thead class="thead-dark">
            <tr>
                <th scope="col">Book Title</th>
                <th scope="col">Author</th>
                <th scope="col">Publisher</th>
                <th scope="col">Status</th>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Teacher'): ?>
                    <th scope="col">Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $books = mysqli_query($conn, "SELECT * FROM library");
            while ($book = mysqli_fetch_array($books)) {
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo htmlspecialchars($book['publisher']); ?></td>
                    <td><?php echo htmlspecialchars($book['availability']); ?></td>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Teacher'): ?>
                        <td>
                            <a href="book_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="adminData/book_delete.php?id=<?php echo $book['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this book?');">
                            Delete
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>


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
            window.onclick = function (event) {
                if (event.target.classList.contains('modal')) {
                    event.target.style.display = 'none';
                }
            };

            // Borrow confirmation
            document.querySelectorAll('.borrowBtn').forEach(btn => {
                btn.addEventListener('click', function (event) {
                    const title = this.dataset.title;
                    if (!confirm(`Do you want to borrow "${title}"?`)) {
                        event.preventDefault();
                    }
                });
            });
        </script>
    </body>

    </html>
