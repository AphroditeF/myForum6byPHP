<?php
require_once 'functions.php';
require_admin();

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $make_admin = !empty($_POST['is_admin']) ? 1 : 0;
  if ($username === '' || $password === '') {
    $errors[] = 'Συμπλήρωσε όλα τα πεδία.';
  } elseif (find_user_by_username($username)) {
    $errors[] = 'Το username υπάρχει ήδη.';
  } else {
    register_user($username, $password, $make_admin);
    $success = 'Ο χρήστης δημιουργήθηκε.';
  }
}

$stmt = $pdo->query('SELECT id, username, is_admin, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard - myForum6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="container py-4">
  <h1>Admin Dashboard</h1>
  <a href="index.php" class="btn btn-link">Πίσω</a>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php endif; ?>

  <h3>Δημιουργία Χρήστη / Admin</h3>
  <form method="post" class="mb-4">
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
    <div class="mb-3 form-check">
      <input type="checkbox" name="is_admin" class="form-check-input" id="is_admin">
      <label class="form-check-label" for="is_admin">Admin</label>
    </div>
    <button class="btn btn-primary">Δημιουργία</button>
  </form>

  <h3>Λίστα Χρηστών</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Username</th><th>Admin</th><th>Ημ/νία</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['username']); ?></td>
          <td><?php echo $u['is_admin'] ? 'Ναι' : 'Όχι'; ?></td>
          <td><?php echo $u['created_at']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
