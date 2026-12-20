<?php
require_once 'function.php';
if (isset($_SESSION['login'])) {
  header('Location: index.php');
  exit;
}
if (isset($_POST['login'])) {
  $u = query("SELECT * FROM users WHERE username=?", 's', [$_POST['username']]);
  if (count($u) === 1 && password_verify($_POST['password'], $u[0]['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $u[0]['username'];
    $_SESSION['role'] = $u[0]['user_role'];
    header('Location: index.php');
    exit;
  }
  $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,400,700,800" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
  <div class="container" style="max-width:480px">
    <?php if (isset($error)): ?><div class="alert alert-danger mt-3">Username atau password salah!</div><?php endif; ?>
    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-5">
        <h1 class="h4 text-gray-900 mb-4 text-center">Welcome Back!</h1>
        <form method="post" class="user">
          <div class="form-group"><input type="text" class="form-control form-control-user" name="username" placeholder="Username..." required></div>
          <div class="form-group"><input type="password" class="form-control form-control-user" name="password" placeholder="Password.." required></div>
          <button type="submit" name="login" class="btn btn-primary btn-user btn-block">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>