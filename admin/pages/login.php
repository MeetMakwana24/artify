<?php 
include('../php/admin_functions.php');
if(isset($_SESSION['admin_auth'])) header('Location:../');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <style>
    .login-page {
      background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    }
    .login-box {
      width: 400px;
    }
    .login-card {
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }
    .login-logo a {
      color: #fff;
      font-weight: 700;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .login-box-msg {
      padding: 15px 0 20px;
      font-size: 16px;
    }
    .input-group-text {
      background-color: #f8f9fa;
    }
    .btn-login {
      letter-spacing: 0.5px;
      font-weight: 600;
      background: linear-gradient(to right, #3498db, #2c3e50);
      border: none;
    }
    .btn-login:hover {
      background: linear-gradient(to right, #2c3e50, #3498db);
    }
    .password-toggle {
      cursor: pointer;
      color: #6c757d;
    }
    .password-toggle:hover {
      color: #3498db;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo mb-4">
    <a href="../../"><b>Artify</b> Admin Panel</a>
  </div>
  
  <div class="card login-card">
    <div class="card-body login-card-body p-4">
      <p class="login-box-msg text-center">Secure Admin Access</p>
      
      <?=showError('useraccess')?>
      
      <form action="../php/admin_actions.php?login" method="post" id="loginForm">
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text password-toggle" id="togglePassword">
              <span class="fas fa-eye"></span>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember">Remember Me</label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block btn-login">Sign In</button>
          </div>
        </div>
      </form>
      
      <div class="text-center mt-3">
        <a href="?forgotpassword&newfp" class="text-sm">Forgot Password?</a>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function() {
    // Password toggle functionality
    $('#togglePassword').click(function() {
      const password = $('#password');
      const icon = $(this).find('span');
      if (password.attr('type') === 'password') {
        password.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
      } else {
        password.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
      }
    });
  });
</script>
</body>
</html>

<?php
if(isset($_SESSION['error'])) {
  unset($_SESSION['error']);
}
?>