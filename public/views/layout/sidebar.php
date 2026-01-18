<?php
$base_url = "/inventory_system";
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'staff';
?>

<aside class="sidebar">
  <div class="brand">📦 Toko Setia Elektronik</div>

  <nav>

    <a href="<?= $base_url ?>/public/views/pages/dashboard.php"
       class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
      <i data-lucide="layout-dashboard"></i>
      Dashboard
    </a>

    <a href="<?= $base_url ?>/public/views/pages/items.php"
       class="<?= ($current_page == 'items.php') ? 'active' : '' ?>">
      <i data-lucide="package"></i>
      Data Barang
    </a>

    <a href="<?= $base_url ?>/public/views/pages/stock_in.php"
       class="<?= ($current_page == 'stock_in.php') ? 'active' : '' ?>">
      <i data-lucide="arrow-down-circle"></i>
      Barang Masuk
    </a>

    <a href="<?= $base_url ?>/public/views/pages/stock_out.php"
       class="<?= ($current_page == 'stock_out.php') ? 'active' : '' ?>">
      <i data-lucide="arrow-up-circle"></i>
      Barang Keluar
    </a>

    <a href="<?= $base_url ?>/public/views/pages/report.php"
       class="<?= ($current_page == 'report.php') ? 'active' : '' ?>">
      <i data-lucide="file-text"></i>
      Laporan
    </a>

    <!-- =========================
         ADMIN ONLY
         ========================= -->
    <?php if ($role === 'admin'): ?>
      <a href="<?= $base_url ?>/public/views/pages/add_user.php"
         class="<?= ($current_page == 'add_user.php') ? 'active' : '' ?>">
        <i data-lucide="users"></i>
        Kelola User
      </a>
    <?php endif; ?>

    <a href="<?= $base_url ?>/public/auth/logout.php">
      <i data-lucide="log-out"></i>
      Logout
    </a>

  </nav>
</aside>
