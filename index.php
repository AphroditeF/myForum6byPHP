<?php
require_once 'functions.php';
$stmt = $pdo->query('SELECT t.*, u.username FROM threads t JOIN users u ON u.id = t.author_id ORDER BY t.created_at DESC');
$threads = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>myForum6 - Threads</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="container py-4">
  <nav class="mb-4">
    <?php if (is_logged_in()): ?>
      Γειά σου, <?php echo htmlspecialchars(current_user()['username']); ?> |
      <a href="logout.php">Logout</a>
      <?php if (is_admin()): ?> | <a href="admin_dashboard.php">Admin</a><?php endif; ?>
    <?php else: ?>
      <a href="login.php">Login</a> | <a href="register.php">Εγγραφή</a>
    <?php endif; ?>
  </nav>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Συζητήσεις</h1>
    <?php if (is_logged_in()): ?>
      <a href="create_thread.php" class="btn btn-success">Νέα Συζήτηση</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-secondary">Σύνδεση για δημιουργία</a>
    <?php endif; ?>
  </div>

  <div class="list-group">
    <?php foreach ($threads as $t): ?>
      <a class="list-group-item list-group-item-action" href="thread.php?id=<?php echo $t['id']; ?>">
        <strong><?php echo htmlspecialchars($t['title']); ?></strong>
        <div class="small text-muted">από <?php echo htmlspecialchars($t['username']); ?> — <?php echo $t['created_at']; ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</body>
</html>
