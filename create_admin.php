<?php
// create_admin.php
// Run this once from command line to create default admin (username: admin, password: admin123)
// Usage: php create_admin.php

require_once 'config.php';

$username = 'admin';
$password = 'admin123';

// check exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetch()) {
  echo "Admin already exists.\n";
  exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password, is_admin) VALUES (?, ?, 1)');
$stmt->execute([$username, $hash]);
echo "Admin created: {$username} / {$password}\n";
