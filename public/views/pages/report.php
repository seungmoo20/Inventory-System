<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}

include __DIR__ . '/../../../config/database.php';

/* =========================
   FILTER TANGGAL
   ========================= */
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

/* =========================
   BARANG MASUK
   ========================= */
$stockIn = $conn->query("
  SELECT 
    si.date,
    i.name AS item_name,
    si.qty,
    u.username
  FROM stock_in si
  JOIN items i ON si.item_id = i.id
  JOIN users u ON si.user_id = u.id
  WHERE si.date BETWEEN '$from' AND '$to'
  ORDER BY si.date DESC
");

/* =========================
   BARANG KELUAR
   ========================= */
$stockOut = $conn->query("
  SELECT 
    so.date,
    i.name AS item_name,
    so.qty,
    u.username
  FROM stock_out so
  JOIN items i ON so.item_id = i.id
  JOIN users u ON so.user_id = u.id
  WHERE so.date BETWEEN '$from' AND '$to'
  ORDER BY so.date DESC
");
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <!-- HEADER -->
  <header class="header">
    <h1>Laporan Inventaris</h1>
    <p class="subtitle">Rekap barang masuk & barang keluar</p>
  </header>

  <!-- FILTER -->
  <section class="report-filter">
  <form method="GET" class="report-filter-card">

    <div class="filter-group">
      <label>Dari Tanggal</label>
      <input type="date" name="from" value="<?= $from ?>">
    </div>

    <div class="filter-group">
      <label>Sampai Tanggal</label>
      <input type="date" name="to" value="<?= $to ?>">
    </div>

    <div class="filter-action">
      <button class="btn-primary">
        🔍 Tampilkan
      </button>
    </div>

  </form>
</section>


  <!-- DOWNLOAD -->
  <div class="report-download">
    <a href="report_download.php?type=in&from=<?= $from ?>&to=<?= $to ?>" class="btn-secondary">
      ⬇️ Barang Masuk
    </a>
    <a href="report_download.php?type=out&from=<?= $from ?>&to=<?= $to ?>" class="btn-secondary">
      ⬇️ Barang Keluar
    </a>
  </div>

  <!-- =========================
       REPORT GRID
       ========================= -->
  <section class="report-grid">

    <!-- BARANG MASUK -->
    <div class="panel report-panel">
      <h2>➕ Barang Masuk</h2>

      <div class="report-scroll">
        <?php if ($stockIn->num_rows > 0): ?>

          <!-- DESKTOP -->
          <div class="table-wrapper desktop-only">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Barang</th>
                  <th>Jumlah</th>
                  <th>Petugas</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $stockIn->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['date'] ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>

          <!-- MOBILE -->
          <div class="card-grid mobile-only">
            <?php
            $stockIn->data_seek(0);
            while ($row = $stockIn->fetch_assoc()):
            ?>
              <div class="item-card">
                <h3><?= htmlspecialchars($row['item_name']) ?></h3>
                <p class="muted"><?= $row['date'] ?> • <?= $row['username'] ?></p>
                <strong class="text-success">+<?= $row['qty'] ?></strong>
              </div>
            <?php endwhile; ?>
          </div>

        <?php else: ?>
          <p class="empty">Tidak ada data barang masuk</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- BARANG KELUAR -->
    <div class="panel report-panel">
      <h2>➖ Barang Keluar</h2>

      <div class="report-scroll">
        <?php if ($stockOut->num_rows > 0): ?>

          <!-- DESKTOP -->
          <div class="table-wrapper desktop-only">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Barang</th>
                  <th>Jumlah</th>
                  <th>Petugas</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $stockOut->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['date'] ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>

          <!-- MOBILE -->
          <div class="card-grid mobile-only">
            <?php
            $stockOut->data_seek(0);
            while ($row = $stockOut->fetch_assoc()):
            ?>
              <div class="item-card">
                <h3><?= htmlspecialchars($row['item_name']) ?></h3>
                <p class="muted"><?= $row['date'] ?> • <?= $row['username'] ?></p>
                <strong class="text-danger">-<?= $row['qty'] ?></strong>
              </div>
            <?php endwhile; ?>
          </div>

        <?php else: ?>
          <p class="empty">Tidak ada data barang keluar</p>
        <?php endif; ?>
      </div>
    </div>

  </section>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
