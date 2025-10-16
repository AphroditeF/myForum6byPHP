<?php
require_once 'functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';
  $user = find_user_by_username($username);
  if (!$user || !password_verify($password, $user['password'])) {
    $errors[] = 'Λάθος username ή password.';
  } else {
    $_SESSION['user'] = [
      'id' => $user['id'],
      'username' => $user['username'],
      'is_admin' => $user['is_admin']
    ];
    header('Location: index.php');
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - myForum6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="container py-5">
  <h1>Σύνδεση</h1>
  <?php if ($errors): ?>
    <div class="alert alert-danger"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label>Username</label>
      <input name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input name="password" type="password" class="form-control" required>
    </div>
    <button class="btn btn-primary">Σύνδεση</button>
    <a href="register.php" class="btn btn-link">Εγγραφή</a>
  </form>
</body>
</html>
