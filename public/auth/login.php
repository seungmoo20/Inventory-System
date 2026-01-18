<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header("Location: ../views/pages/dashboard.php");
  exit;
}

include __DIR__ . '/../views/layout/header.php';
?>

<body class="login-page">

<div class="login-wrapper">
  <div class="login-card">

    <h1>Sistem Inventaris</h1>
    <p class="subtitle">Silakan login untuk melanjutkan</p>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert danger">Username atau password salah</div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <button class="btn-primary full">🔐 Login</button>
    </form>

  </div>
</div>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
