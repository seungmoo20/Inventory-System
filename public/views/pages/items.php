<?php
/* =========================
   AUTH & INIT
   ========================= */
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}

$role = $_SESSION['role'] ?? 'staff';

include __DIR__ . '/../../../config/database.php';

/* =========================
   FILTER (DARI DASHBOARD)
   ========================= */
$filter = $_GET['filter'] ?? null;

/* =========================
   QUERY DATA BARANG
   ========================= */
$sql = "
  SELECT 
    items.id,
    items.name,
    items.stock,
    items.min_stock,
    categories.name AS category
  FROM items
  JOIN categories ON items.category_id = categories.id
";

if ($filter === 'low_stock') {
  $sql .= "
    WHERE items.stock > 0
      AND items.stock <= items.min_stock
  ";
}

if ($filter === 'out_stock') {
  $sql .= "
    WHERE items.stock = 0
  ";
}

$sql .= " ORDER BY items.name ASC";

$items = $conn->query($sql);

/* =========================
   JUDUL DINAMIS
   ========================= */
$title = 'Data Barang';
$subtitle = 'Daftar barang yang tersedia di toko';

if ($filter === 'low_stock') {
  $title = 'Barang Stok Menipis';
  $subtitle = 'Daftar barang yang perlu segera ditambah';
}

if ($filter === 'out_stock') {
  $title = 'Barang Stok Habis';
  $subtitle = 'Daftar barang yang saat ini kosong';
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <!-- =========================
       STICKY HEADER
       ========================= -->
  <div class="sticky-toolbar">
    <div class="toolbar-left">
      <h1><?= $title ?></h1>
      <p class="subtitle"><?= $subtitle ?></p>
    </div>

    <div class="toolbar-right">
      <input
        type="text"
        id="searchInput"
        placeholder="🔍 Cari barang atau kategori..."
      />

      <?php if ($role === 'admin'): ?>
        <a href="add_item.php" class="btn-primary">
          ➕ Tambah Barang
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- =========================
       DESKTOP TABLE
       ========================= -->
  <div class="table-wrapper desktop-only">
    <table class="data-table" id="itemTable">
      <thead>
        <tr>
          <th>Nama Barang</th>
          <th>Kategori</th>
          <th>Stok</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $items->fetch_assoc()):
          $status = 'success';
          $label  = 'Aman';

          if ($row['stock'] == 0) {
            $status = 'danger';
            $label  = 'Habis';
          } elseif ($row['stock'] <= $row['min_stock']) {
            $status = 'warning';
            $label  = 'Menipis';
          }
        ?>
        <tr>
          <td>
            <a href="item_detail.php?id=<?= $row['id'] ?>" class="link">
              <?= htmlspecialchars($row['name']) ?>
            </a>
          </td>
          <td><?= htmlspecialchars($row['category']) ?></td>
          <td><?= $row['stock'] ?></td>
          <td>
            <span class="badge <?= $status ?>"><?= $label ?></span>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- =========================
       MOBILE CARD VIEW
       ========================= -->
  <div class="mobile-only card-grid" id="itemCards">
    <?php
    $items->data_seek(0); // reset pointer
    while ($row = $items->fetch_assoc()):
      $status = 'success';
      $label  = 'Aman';

      if ($row['stock'] == 0) {
        $status = 'danger';
        $label  = 'Habis';
      } elseif ($row['stock'] <= $row['min_stock']) {
        $status = 'warning';
        $label  = 'Menipis';
      }
    ?>
    <a
      href="item_detail.php?id=<?= $row['id'] ?>"
      class="item-card"
      data-search="<?= strtolower($row['name'].' '.$row['category']) ?>"
    >
      <h3><?= htmlspecialchars($row['name']) ?></h3>
      <p class="muted"><?= htmlspecialchars($row['category']) ?></p>

      <div class="card-meta">
        <span>Stok: <strong><?= $row['stock'] ?></strong></span>
        <span class="badge <?= $status ?>"><?= $label ?></span>
      </div>
    </a>
    <?php endwhile; ?>
  </div>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>

<script>
/* =========================
   REALTIME SEARCH
   ========================= */
const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('keyup', function () {
  const keyword = this.value.toLowerCase();

  // desktop table
  document.querySelectorAll('#itemTable tbody tr').forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(keyword)
      ? ''
      : 'none';
  });

  // mobile cards
  document.querySelectorAll('.item-card').forEach(card => {
    card.style.display = card.dataset.search.includes(keyword)
      ? ''
      : 'none';
  });
});
</script>
