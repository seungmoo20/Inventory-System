<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}
include __DIR__ . '/../../../config/database.php';

/* =========================
   VALIDATION
   ========================= */
if (!isset($_GET['id'])) {
  header("Location: items.php");
  exit;
}

$id = (int) $_GET['id'];

/* =========================
   FETCH ITEM
   ========================= */
$item = $conn->query("
  SELECT 
    items.id,
    items.name,
    items.stock,
    items.min_stock,
    items.photo,
    categories.name AS category
  FROM items
  JOIN categories ON items.category_id = categories.id
  WHERE items.id = $id
")->fetch_assoc();

if (!$item) {
  header("Location: items.php");
  exit;
}

/* =========================
   STOCK STATUS
   ========================= */
$status = 'success';
$label  = 'Aman';

if ($item['stock'] == 0) {
  $status = 'danger';
  $label  = 'Habis';
} elseif ($item['stock'] <= $item['min_stock']) {
  $status = 'warning';
  $label  = 'Menipis';
}

/* =========================
   PHOTO PATH
   ========================= */
$photoPath = !empty($item['photo'])
  ? "/inventory_system/public/uploads/items/" . $item['photo']
  : "/inventory_system/public/uploads/items/default.jpg";
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <!-- HEADER -->
  <header class="header">
    <a href="items.php" class="back-link">← Kembali</a>
    <h1>Detail Barang</h1>
    <p class="subtitle">Informasi lengkap & visual barang</p>
  </header>

  <!-- CONTENT -->
  <section class="item-detail">

    <!-- FOTO -->
    <div class="item-photo">
      <img src="<?= $photoPath ?>" alt="<?= htmlspecialchars($item['name']) ?>">
    </div>

    <!-- INFO -->
    <div class="item-info">

      <h2><?= htmlspecialchars($item['name']) ?></h2>
      <p class="category"><?= htmlspecialchars($item['category']) ?></p>

      <div class="info-row">
        <span>Stok</span>
        <strong><?= $item['stock'] ?></strong>
      </div>

      <div class="info-row">
        <span>Status</span>
        <span class="badge <?= $status ?>"><?= $label ?></span>
      </div>

      <!-- ADMIN ONLY -->
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <div style="margin-top:20px">
          <a href="edit_item.php?id=<?= $item['id'] ?>" class="btn-primary">
            ✏️ Edit Barang
          </a>
        </div>
      <?php endif; ?>

    </div>

  </section>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
