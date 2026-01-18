<?php
/* =========================
   AUTH & INIT
   ========================= */
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}

include __DIR__ . '/../../../config/database.php';

$user_id = $_SESSION['user_id'];

/* =========================
   FETCH ITEMS
   ========================= */
$items = $conn->query("
  SELECT id, name FROM items
  WHERE status = 'available'
  ORDER BY name ASC
");

/* =========================
   HANDLE SUBMIT
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $item_id = (int) $_POST['item_id'];
  $qty     = (int) $_POST['qty'];
  $note    = trim($_POST['note']);

  if ($item_id && $qty > 0) {

    $stmt = $conn->prepare("
      INSERT INTO stock_in (item_id, qty, date, note, user_id)
      VALUES (?, ?, CURDATE(), ?, ?)
    ");
    $stmt->bind_param("iisi", $item_id, $qty, $note, $user_id);
    $stmt->execute();

    $conn->query("
      UPDATE items
      SET stock = stock + $qty
      WHERE id = $item_id
    ");

    header("Location: stock_in.php?success=1");
    exit;
  } else {
    $error = "Barang dan jumlah wajib diisi.";
  }
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <header class="header">
    <h1>Barang Masuk</h1>
    <p class="subtitle">Catat barang yang baru datang ke toko</p>
  </header>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert success">Barang masuk berhasil dicatat</div>
  <?php endif; ?>

  <?php if (isset($error)): ?>
    <div class="alert danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="form-wrapper">
    <form class="form-card" method="POST">

      <!-- SEARCHABLE SELECT -->
      <div class="form-group">
        <label>Cari & Pilih Barang</label>

        <input
          type="text"
          id="itemSearch"
          placeholder="Ketik nama barang..."
          autocomplete="off"
        >

        <select name="item_id" id="itemSelect" required>
          <option value="">-- Pilih Barang --</option>
          <?php while ($item = $items->fetch_assoc()): ?>
            <option value="<?= $item['id'] ?>">
              <?= htmlspecialchars($item['name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Jumlah Masuk</label>
        <input type="number" name="qty" min="1" required>
      </div>

      <div class="form-group">
        <label>Catatan (opsional)</label>
        <input
          type="text"
          name="note"
          placeholder="Contoh: dari supplier A"
        >
      </div>

      <button class="btn-primary full">
        ➕ Simpan Barang Masuk
      </button>

    </form>
  </div>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- PAGE-SPECIFIC JS -->
<script src="/inventory_system/public/assets/js/item_select_search.js"></script>
