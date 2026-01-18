<?php
session_start();

// kalau belum login, langsung ke login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

include __DIR__ . '/../views/layout/header.php';
?>

<body class="login-page">

  <div class="login-wrapper">
    <div class="login-card">

      <i data-lucide="log-out" style="width:40px;height:40px;margin-bottom:12px"></i>

      <h1>Keluar dari Sistem</h1>
      <p class="subtitle">
        Apakah kamu yakin ingin logout?
      </p>

      <div style="display:flex;gap:12px;margin-top:24px">

        <a href="<?= $base_url ?>/public/views/pages/dashboard.php"
           class="btn-secondary"
           style="flex:1;text-align:center">
          Batal
        </a>

        <a href="logout_process.php"
           class="btn-primary"
           style="flex:1;text-align:center">
          Logout
        </a>

      </div>

    </div>
  </div>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>
