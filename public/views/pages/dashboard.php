<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}

include __DIR__ . '/../../../config/database.php';

/* =========================
   USER INFO
   ========================= */
$username = $_SESSION['username'] ?? 'User';

/* =========================
   SUMMARY
   ========================= */
$totalBarang = $conn->query("
  SELECT COUNT(*) total FROM items
")->fetch_assoc()['total'];

$stokMenipis = $conn->query("
  SELECT COUNT(*) total
  FROM items
  WHERE stock > 0 AND stock <= min_stock
")->fetch_assoc()['total'];

$stokHabis = $conn->query("
  SELECT COUNT(*) total
  FROM items
  WHERE stock = 0
")->fetch_assoc()['total'];

/* =========================
   STOK MENIPIS (TOP 5)
   ========================= */
$stokWarning = $conn->query("
  SELECT name, stock
  FROM items
  WHERE stock > 0 AND stock <= min_stock
  ORDER BY stock ASC
  LIMIT 5
");

/* =========================
   BARANG TERLARIS (TOP 5)
   ========================= */
$barangTerlaris = $conn->query("
  SELECT i.name, SUM(so.qty) total
  FROM stock_out so
  JOIN items i ON so.item_id = i.id
  GROUP BY so.item_id
  ORDER BY total DESC
  LIMIT 5
");

/* =========================
   AKTIVITAS TERBARU (TOP 5)
   ========================= */
$logAktivitas = $conn->query("
  (
    SELECT 
      'in' AS type,
      si.qty,
      si.date,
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
      so.qty,
      so.date,
      i.name AS item_name,
      u.username
    FROM stock_out so
    JOIN items i ON so.item_id = i.id
    JOIN users u ON so.user_id = u.id
  )
  ORDER BY date DESC
  LIMIT 5
");
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <!-- HEADER -->
  <header class="header">
    <h1 id="greeting">Selamat Datang, <?= htmlspecialchars($username) ?> 👋</h1>
    <p class="subtitle" id="time">-</p>
  </header>

  <!-- SUMMARY -->
  <section class="dashboard-summary">

    <div class="card info">
      <i data-lucide="package"></i>
      <div>
        <h3><?= $totalBarang ?></h3>
        <span>Total Produk</span>
      </div>
    </div>

    <div class="card warning">
      <i data-lucide="alert-triangle"></i>
      <div>
        <h3><?= $stokMenipis ?></h3>
        <span>Stok Menipis</span>
      </div>
    </div>

    <div class="card danger">
      <i data-lucide="x-circle"></i>
      <div>
        <h3><?= $stokHabis ?></h3>
        <span>Stok Habis</span>
      </div>
    </div>

  </section>

  <!-- DETAIL GRID -->
  <section class="dashboard-grid">

    <!-- STOK MENIPIS -->
    <div class="panel">
      <h2>⚠️ Stok Menipis</h2>

      <?php if ($stokWarning->num_rows > 0): ?>
        <ul class="list">
          <?php while ($row = $stokWarning->fetch_assoc()): ?>
            <li>
              <span><?= htmlspecialchars($row['name']) ?></span>
              <span class="badge warning">Sisa <?= $row['stock'] ?></span>
            </li>
          <?php endwhile; ?>
        </ul>

        <a href="items.php?filter=low_stock" class="link">Lihat semua →</a>
      <?php else: ?>
        <p class="empty">Semua stok aman 👍</p>
      <?php endif; ?>
    </div>

    <!-- BARANG TERLARIS -->
    <div class="panel">
      <h2>🔥 Barang Terlaris</h2>

      <?php if ($barangTerlaris->num_rows > 0): ?>
        <ul class="list">
          <?php while ($row = $barangTerlaris->fetch_assoc()): ?>
            <li>
              <span><?= htmlspecialchars($row['name']) ?></span>
              <span class="badge success"><?= $row['total'] ?>x</span>
            </li>
          <?php endwhile; ?>
        </ul>

        <a href="report.php" class="link">Lihat laporan →</a>
      <?php else: ?>
        <p class="empty">Belum ada data</p>
      <?php endif; ?>
    </div>

    <!-- AKTIVITAS TERBARU -->
    <div class="panel">
      <h2>🕒 Aktivitas Terbaru</h2>

      <?php if ($logAktivitas->num_rows > 0): ?>
        <ul class="list">
          <?php while ($log = $logAktivitas->fetch_assoc()): ?>
            <li>
              <span>
                <?= $log['type'] === 'in' ? '➕' : '➖' ?>
                <?= htmlspecialchars($log['item_name']) ?>
                (<?= $log['qty'] ?>)
              </span>
              <span class="muted"><?= htmlspecialchars($log['username']) ?></span>
            </li>
          <?php endwhile; ?>
        </ul>

        <a href="activity.php" class="link">Lihat semua →</a>
      <?php else: ?>
        <p class="empty">Belum ada aktivitas</p>
      <?php endif; ?>
    </div>

  </section>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- =========================
     GREETING & REALTIME CLOCK
     ========================= -->
<script>
function updateGreeting() {
  const now = new Date();
  const hour = now.getHours();
  let greeting = 'Selamat Datang';

  if (hour >= 4 && hour < 11) greeting = 'Selamat Pagi';
  else if (hour >= 11 && hour < 15) greeting = 'Selamat Siang';
  else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';
  else greeting = 'Selamat Malam';

  document.getElementById('greeting').innerText =
    greeting + ', <?= htmlspecialchars($username) ?> 👋';

  document.getElementById('time').innerText =
    now.toLocaleString('id-ID', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    });
}

setInterval(updateGreeting, 1000);
updateGreeting();
</script>
