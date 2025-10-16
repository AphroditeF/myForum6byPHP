<?php
require_once 'functions.php';
require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $content = trim($_POST['content'] ?? '');
  if ($title === '' || $content === '') {
    $errors[] = 'Συμπλήρωσε όλα τα πεδία.';
  } else {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO threads (title, author_id) VALUES (?, ?)');
    $stmt->execute([$title, current_user()['id']]);
    $thread_id = $pdo->lastInsertId();
    $stmt2 = $pdo->prepare('INSERT INTO posts (thread_id, author_id, content) VALUES (?, ?, ?)');
    $stmt2->execute([$thread_id, current_user()['id'], $content]);
    $pdo->commit();
    header('Location: thread.php?id=' . $thread_id);
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Νέα Συζήτηση - myForum6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://cdn.tiny.cloud/1/xa95koyjgd7b69v60yn84vsq5qyzom2pkp19vhndbr1q41rd/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({ selector:'textarea', menubar:false, plugins:'link lists code', toolbar:'bold italic | bullist numlist | link | code' });</script>
</head>
<body class="container py-4">
  <h1>Νέα Συζήτηση</h1>
  <?php if ($errors): ?>
    <div class="alert alert-danger"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label>Τίτλος</label>
      <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Περιεχόμενο</label>
      <textarea name="content" class="form-control" rows="10"></textarea>
    </div>
    <button class="btn btn-primary">Δημιουργία</button>
    <a href="index.php" class="btn btn-link">Πίσω</a>
  </form>
</body>
</html>
