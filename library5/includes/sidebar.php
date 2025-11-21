<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #D33848;">
    <!-- Brand Logo -->
    <a href="../dashboard/index.php" class="brand-link">
        <img src="../../dist/img/b.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Digivault</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img src="../../dist/img/icon-profile.jpg" class="img-circle elevation-2" alt="User Image"
                    style="width: 55px; height: 55px; object-fit: cover;">
            </div>
            <div class="info">
                <a href="#" class="d-block" style="font-weight: 600; font-size: 15px;">
                    <?php echo isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : 'Guest User'; ?>
                </a>
                <a href="#" class="d-block text-light" style="font-size: 13px;">
                    <?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Role not set'; ?>
                </a>
            </div>
        </div>

        <!-- Sidebar Search Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="../dashboard/index.php" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- User Menu (Only for Student and Teacher) -->
                <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == "Student" || $_SESSION['role'] == "Teacher")): ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Books
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="../dashboard/userData/borrow_book.php" class="nav-link">
                                    <i class="nav-icon fa-solid fas fa-bookmark"></i>
                                    <p>Borrowed Books</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/book_list.php" class="nav-link">
                                    <i class="fas fa-list nav-icon"></i>
                                    <p>Book List</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Literature
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="../dashboard/userData/borrow_literature.php" class="nav-link">
                                    <i class="nav-icon fa-solid fas fa-bookmark"></i>
                                    <p>Borrowed Literature</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/literature_list.php" class="nav-link">
                                    <i class="fas fa-list nav-icon"></i>
                                    <p>Literature List</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Journal
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="../dashboard/userData/borrow_journal.php" class="nav-link">
                                    <i class="nav-icon fa-solid fas fa-bookmark"></i>
                                    <p>Borrowed Journals</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/journal_list.php" class="nav-link">
                                    <i class="fas fa-clipboard-list nav-icon"></i>
                                    <p>Journal List</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Research
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="../dashboard/userData/borrow_research.php" class="nav-link">
                                    <i class="nav-icon fa-solid fas fa-bookmark"></i>
                                    <p>borrowed Research</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/research_list.php" class="nav-link">
                                    <i class="fas fa-list nav-icon"></i>
                                    <p>Research List</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
                <?php
                if (isset($_SESSION['role']) && $_SESSION['role'] == "Teacher") {
                    ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Admin
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="../dashboard/admin_page.php" class="nav-link">
                                    <i class="fas fa-user-plus nav-icon"></i>
                                    <p>Add Books</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/admin_page.php" class="nav-link">
                                    <i class="fas fa-user-plus nav-icon"></i>
                                    <p>Add Literatures</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/admin_page.php" class="nav-link">
                                    <i class="fas fa-user-plus nav-icon"></i>
                                    <p>Add Journals</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../dashboard/admin_page.php" class="nav-link">
                                    <i class="fas fa-user-plus nav-icon"></i>
                                    <p>Add Research</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php
                } ?>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>