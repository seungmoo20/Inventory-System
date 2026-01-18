<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}

include __DIR__ . '/../../../config/database.php';

/* =========================
   FETCH AKTIVITAS
   ========================= */
$activities = $conn->query("
  (
    SELECT 
      'in' AS type,
      si.date,
      si.qty,
      i.name AS item_name,
      u.username
    FROM stock_in si
    JOIN items i ON si.item_id = i.id
    JOIN users u ON si.user_id = u.id
  )
  UNION ALL
  (
    SELECT 
      'out' AS type,
      so.date,
      so.qty,
      i.name AS item_name,
      u.username
    FROM stock_out so
    JOIN items i ON so.item_id = i.id
    JOIN users u ON so.user_id = u.id
  )
  ORDER BY date DESC
");
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <!-- HEADER -->
  <header class="header">
    <h1>Aktivitas Inventaris</h1>
    <p class="subtitle">Riwayat seluruh barang masuk & keluar</p>
  </header>

  <!-- =========================
       DESKTOP TABLE
       ========================= -->
  <div class="panel desktop-only">
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Petugas</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $activities->fetch_assoc()): ?>
            <tr>
              <td><?= $row['date'] ?></td>
              <td>
                <?= $row['type'] === 'in' ? '➕ Masuk' : '➖ Keluar' ?>
              </td>
              <td><?= htmlspecialchars($row['item_name']) ?></td>
              <td><?= $row['qty'] ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- =========================
       MOBILE CARD VIEW
       ========================= -->
  <div class="card-grid mobile-only">
    <?php
    $activities->data_seek(0);
    while ($row = $activities->fetch_assoc()):
    ?>
      <div class="item-card">
        <h3>
          <?= $row['type'] === 'in' ? '➕' : '➖' ?>
          <?= htmlspecialchars($row['item_name']) ?>
        </h3>
        <p class="muted">
          <?= $row['date'] ?> • <?= htmlspecialchars($row['username']) ?>
        </p>
        <strong>
          <?= $row['type'] === 'in' ? '+' : '-' ?>
          <?= $row['qty'] ?>
        </strong>
      </div>
    <?php endwhile; ?>
  </div>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
