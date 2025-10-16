<?php
require_once 'functions.php';

$thread_id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT t.*, u.username FROM threads t JOIN users u ON u.id = t.author_id WHERE t.id = ?');
$stmt->execute([$thread_id]);
$thread = $stmt->fetch();
if (!$thread) { echo 'Thread not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!is_logged_in()) { header('Location: login.php'); exit; }
  $content = trim($_POST['content'] ?? '');
  if ($content !== '') {
    $stmt = $pdo->prepare('INSERT INTO posts (thread_id, author_id, content) VALUES (?, ?, ?)');
    $stmt->execute([$thread_id, current_user()['id'], $content]);
    header('Location: thread.php?id=' . $thread_id);
    exit;
  }
}

$stmt2 = $pdo->prepare('SELECT p.*, u.username FROM posts p JOIN users u ON u.id = p.author_id WHERE p.thread_id = ? ORDER BY p.created_at ASC');
$stmt2->execute([$thread_id]);
$posts = $stmt2->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($thread['title']); ?> - myForum6</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://cdn.tiny.cloud/1/xa95koyjgd7b69v60yn84vsq5qyzom2pkp19vhndbr1q41rd/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({ selector:'textarea', menubar:false, plugins:'link lists code', toolbar:'bold italic | bullist numlist | link | code' });</script>
</head>
<body class="container py-4">
  <a href="index.php" class="btn btn-link">Πίσω στις συζητήσεις</a>
  <h1><?php echo htmlspecialchars($thread['title']); ?></h1>
  <div class="mb-4 text-muted">από <?php echo htmlspecialchars($thread['username']); ?> — <?php echo $thread['created_at']; ?></div>

  <div class="mb-5">
    <?php foreach ($posts as $p): ?>
      <div class="card mb-3">
        <div class="card-body">
          <div class="small text-muted"><?php echo htmlspecialchars($p['username']); ?> — <?php echo $p['created_at']; ?></div>
          <div class="mt-2"><?php echo $p['content']; ?></div>
          <?php if (is_admin()): ?>
            <div class="mt-2">
              <a href="delete_post.php?id=<?php echo $p['id']; ?>&thread=<?php echo $thread_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Διαγραφή;')">Διαγραφή Ανάρτησης</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (is_logged_in()): ?>
    <h3>Απάντηση</h3>
    <form method="post">
      <div class="mb-3">
        <textarea name="content" class="form-control" rows="6"></textarea>
      </div>
      <button class="btn btn-primary">Αποστολή</button>
    </form>
  <?php else: ?>
    <p>Πρέπει να είσαι συνδεδεμένος για να απαντήσεις. <a href="login.php">Σύνδεση</a></p>
  <?php endif; ?>

  <?php if (is_admin()): ?>
    <div class="mt-4">
      <a href="delete_thread.php?id=<?php echo $thread_id; ?>" class="btn btn-danger" onclick="return confirm('Διαγραφή ολόκληρης της συζήτησης;')">Διαγραφή Συζήτησης (Admin)</a>
    </div>
  <?php endif; ?>
</body>
</html>
