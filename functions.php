<?php
require_once 'config.php';

function register_user($username, $password, $is_admin = 0) {
  global $pdo;
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare('INSERT INTO users (username, password, is_admin) VALUES (?, ?, ?)');
  return $stmt->execute([$username, $hash, $is_admin]);
}

function find_user_by_username($username) {
  global $pdo;
  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([$username]);
  return $stmt->fetch();
}

function require_login() {
  if (!is_logged_in()) {
    header('Location: login.php');
    exit;
  }
}

function require_admin() {
  if (!is_admin()) {
    http_response_code(403);
    echo 'Access denied';
    exit;
  }
}
