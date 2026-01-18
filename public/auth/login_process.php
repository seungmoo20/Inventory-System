<?php
session_start();
include __DIR__ . '/../../config/database.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

$query = $conn->prepare("
  SELECT id, username, password, role
  FROM users
  WHERE username = ?
");
$query->bind_param("s", $username);
$query->execute();

$result = $query->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
  $_SESSION['user_id'] = $user['id'];
  $_SESSION['username'] = $user['username'];
  $_SESSION['role'] = $user['role'];

  header("Location: ../views/pages/dashboard.php");
  exit;
}

header("Location: login.php?error=1");
exit;
