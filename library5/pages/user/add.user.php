<?php
require '../../includes/session.php';
require '../../includes/conn.php';

if (isset($_POST['submit'])) {
    $firstname  = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    $lastname   = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $telephone  = mysqli_real_escape_string($conn, $_POST['telephone']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = mysqli_real_escape_string($conn, $_POST['password']);
    $number     = mysqli_real_escape_string($conn, $_POST['number']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);

    
    $sql = "INSERT INTO acc (firstname, middlename, lastname, email, telephone, username, password, number, role)
            VALUES ('$firstname', '$middlename', '$lastname', '$email', '$telephone', '$username', '$password', '$number', '$role')";
    $insert = $conn->query($sql);

    
    if ($insert) {
        // ✅ Store user info in session
        $_SESSION['fullname'] = $firstname . ' ' . $lastname;
        $_SESSION['role'] = $role;

        // ✅ Redirect to user.php or dashboard
        header("Location: user.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Digivault | Add User</title>

  <!-- Fonts & CSS -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

  <style>
    body {
      background: url('../../dist/img/sfaclogo.jfif');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      backdrop-filter: blur(6px);
    }

    .card {
      border-radius: 15px;
    }
  </style>
</head>

<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <img src="../../dist/img/a.png" alt="logo" width="350" height="300">
  </div>

  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Register a new user</p>

      <form action="userData/ctrl.add.user.php" method="POST">

        <!-- Name Fields -->
        <div class="input-group mb-3">
          <input type="text" name="firstname" class="form-control" placeholder="First Name" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="middlename" class="form-control" placeholder="Middle Name">
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="lastname" class="form-control" placeholder="Last Name" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
        </div>

        <!-- Contact Info -->
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
        </div>

        <div class="input-group mb-3">
          <input type="text" name="telephone" maxlength="15" class="form-control" placeholder="Contact Number" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-phone"></span></div></div>
        </div>

        <!-- Account Info -->
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user-circle"></span></div></div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>

        <!-- Role Selection -->
        <div class="input-group mb-3">
          <select name="role" class="form-control" required>
        
            <option value="" disabled selected>Select Role</option>
            <?php
                $select_role = mysqli_query($conn, "SELECT * FROM roles");
                while ($row = mysqli_fetch_array($select_role)) {
                ?>
                <option value="<?php echo $row['role_id']?>"><?php echo $row['role'] ?></option>
                <?php
                }
                ?>
          </select> 
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-users"></span></div></div>
        </div>

        <!-- Submit -->
        <div class="row">
          <div class="col-5">
            <button type="button" onclick="window.location.href='../front/front.php'" class="btn btn-secondary btn-block"> Back
            </button>
          </div>
          <div class="col-2
          "></div>
          <div class="col-5">
            <button name="submit" type="submit" class="btn btn-primary btn-block">Submit</button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>
