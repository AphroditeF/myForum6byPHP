<?php
require_once 'functions.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM threads WHERE id = ?');
$stmt->execute([$id]);
header('Location: index.php');
exit;
