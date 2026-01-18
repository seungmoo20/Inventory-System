<?php
$base_url = "/inventory_system";
$current_page = basename($_SERVER['PHP_SELF']);
?>


<nav class="bottom-nav">

  <a href="<?= $base_url ?>/public/views/pages/dashboard.php"
     class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
    <i data-lucide="layout-dashboard"></i>
    <span>Home</span>
  </a>

  <a href="<?= $base_url ?>/public/views/pages/items.php"
     class="<?= ($current_page == 'items.php') ? 'active' : '' ?>">
    <i data-lucide="package"></i>
    <span>Barang</span>
  </a>

  <a href="<?= $base_url ?>/public/views/pages/stock_in.php"
     class="<?= ($current_page == 'stock_in.php') ? 'active' : '' ?>">
    <i data-lucide="arrow-down-circle"></i>
    <span>Masuk</span>
  </a>

  <a href="<?= $base_url ?>/public/views/pages/stock_out.php"
     class="<?= ($current_page == 'stock_out.php') ? 'active' : '' ?>">
    <i data-lucide="arrow-up-circle"></i>
    <span>Keluar</span>
    
  </a>

   <a href="<?= $base_url ?>/public/views/pages/report.php"
       class="<?= ($current_page == 'report.php') ? 'active' : '' ?>">
      <i data-lucide="file-text"></i>
      Laporan
    </a>

</nav>
