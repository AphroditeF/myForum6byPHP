<?php
require_once 'functions.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$thread = (int)($_GET['thread'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
$stmt->execute([$id]);
header('Location: thread.php?id=' . $thread);
exit;
