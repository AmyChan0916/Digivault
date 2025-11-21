<?php

require '../../includes/session.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Digivault | Log in</title>

  <link rel="stylesheet" href="../../dist/css/w3school.css">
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
  .login-box {
    width: 940px;
    margin-left: 31%;
  }
  .login-logo {
    position: absolute;
    z-index: 2;
    top: 10px; 
    height: 214px;
    margin: 10px auto 10px auto;
  }
  .login-text {
    {
    width: 940px;
    margin-left: 32%;
  }
  }
  .w3-btn {
  margin: 15px;
  border-radius: 25px;
  padding: 15px 40px;
  font-weight: bold;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.w3-btn:hover {
  background-color: #771515;
  color: white;
}
.intro-text {
      font-size: 22px;
      color: #000;
      font-weight: 700;
      background: rgba(255, 255, 255, 0.6);
      padding: 15px 25px;
      border-radius: 15px;
      margin-bottom: 30px;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <img src="../../dist/img/a.png" alt="logo" width="350" height="300">
  </div>
</div>
<div class="login-text">
  <div class="intro-text">
    Please choose an option below to continue.
  </div>

</div>
<div class="w3-container">
  <h2></h2>
  <button class="w3-btn w3-button w3-red" onclick="window.location.href='../login/user.php'">Log In</button>
  <button class="w3-btn w3-button w3-red" onclick="window.location.href='../user/add.user.php'">Sign Up</button>
</div>


<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>
