<?php
require '../../includes/session.php';
require_once '../../includes/conn.php';

$id = $_GET['role_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Update Role</title>

    <?php require_once '../../includes/links.php'; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php require_once '../../includes/navbar.php'; ?>

        <?php require '../../includes/sidebar.php'; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Update Role</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Update Role</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Update Role</h3>
                                </div>
                                <!-- /.card-header -->
                                <!-- form start -->
                                <form action="userData/ctrl.update.role.php?role_id=<?php echo $id?>" method="POST">
                                    <?php
                                    $select_role = mysqli_query($conn, "SELECT * FROM tbl_roles WHERE role_id = '$id'");
                                    while($row = mysqli_fetch_array($select_role)) {
                                    ?>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label for="role">Roles</label>
                                                <input type="text" class="form-control" name="role" value="<?php echo $row['role']?>"
                                                    placeholder="Enter Role">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                    <?php
                                    }
                                    ?>
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- /.row (main row) -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php require '../../includes/footer.php'; ?>


    </div>
    <!-- ./wrapper -->

    <?php require '../../includes/scripts.php'; ?>
</body>

</html>