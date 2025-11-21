<?php

require '../../includes/session.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Digivault | Log in</title>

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
  .submit {
    text-decoration: none;
    color: white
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
        <a href="#user" class = "active">User</a>
        <div class="vertical"></div>
        <a href="admin.php">Admin</a>
      </div>

      <p class="login-box-msg">Log in to your user account.</p>

      <form action="userData/ctrl.login.php" method="POST">
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Enter username" name="username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="number" class="form-control" placeholder="Enter student number" name="number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-solid fa-address-book"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Enter password" name="password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-6">
            <button type="button" onclick="window.location.href='../front/front.php'" class="btn btn-secondary btn-block"> Back
            </button>
          </div>
          <div class="col-6">
            <button name="submit" type="submit" class="btn btn-primary btn-block">Log In</button>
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
