<?php
require_once 'functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $errors[] = 'Συμπλήρωσε όλα τα πεδία.';
  } elseif (find_user_by_username($username)) {
    $errors[] = 'Το username υπάρχει ήδη.';
  } else {
    register_user($username, $password, 0);
    header('Location: login.php');
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Εγγραφή - myForum6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="container py-5">
  <h1>Εγγραφή</h1>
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
    <button class="btn btn-primary">Εγγραφή</button>
    <a href="login.php" class="btn btn-link">Σύνδεση</a>
  </form>
</body>
</html>
