<?php
session_start();
$error = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "db_lcs";

    // Fix: should be mysqli not mysql
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE name='$name' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $_SESSION['admin_name'] = $name;
        header("Location: ../home/home.php");
        exit();
    } else {
        $error[] = "Invalid username or password.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

  <style>
    body {
      background: url('../../dist/img/sfaclogo.jfif');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      overflow: hidden;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      backdrop-filter: blur(6px);
    }

    .nb {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      margin-bottom: 15px;
    }

    .vertical {
      width: 2px;
      height: 20px;
      background-color: #333;
    }

    .nb a {
      background-color: #F75270;
      color: black;
      padding: 12px 30px;
      border-radius: 25px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 700;
      display: inline-block;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .nb a:hover {
      background-color: #771515; 
      color: white;
    }

    a.active {
      background-color: #771515;
      color: white;
    }

    .error-msg {
      display: block;
      background: #ffbaba;
      color: #d8000c;
      padding: 10px;
      border-radius: 5px;
      text-align: center;
      margin-bottom: 10px;
      font-weight: 600;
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
      <div class="nb">
        <a href="user.php">User</a>
        <div class="vertical"></div>
        <a href="#" class="active">Admin</a>
      </div>

      <p class="login-box-msg">Log in to your admin account.</p>

      <?php
      if (!empty($error)) {
          foreach ($error as $err) {
              echo '<span class="error-msg">'.$err.'</span>';
          }
      }
      ?>

      <form method="POST" action="userData/ctrl.login.admin.php">
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Enter username" name="username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Enter password" name="password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

      <label>
        <input type="checkbox" checked="checked" name="remember"> Remember me
      </label>

        <div class="row">
          <div class="col-8"></div>
          <div class="col-4">
            <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>
