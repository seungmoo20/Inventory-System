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
   FETCH ITEMS (ONLY STOCK > 0)
   ========================= */
$items = $conn->query("
  SELECT id, name, stock
  FROM items
  WHERE status = 'available'
    AND stock > 0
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

    // cek stok saat ini
    $cek = $conn->query("
      SELECT stock FROM items WHERE id = $item_id
    ")->fetch_assoc();

    if (!$cek || $qty > $cek['stock']) {
      header("Location: stock_out.php?error=stok");
      exit;
    }

    // simpan ke stock_out
    $stmt = $conn->prepare("
      INSERT INTO stock_out (item_id, qty, date, note, user_id)
      VALUES (?, ?, CURDATE(), ?, ?)
    ");
    $stmt->bind_param("iisi", $item_id, $qty, $note, $user_id);
    $stmt->execute();

    // update stok
    $conn->query("
      UPDATE items
      SET stock = stock - $qty
      WHERE id = $item_id
    ");

    header("Location: stock_out.php?success=1");
    exit;
  }

  header("Location: stock_out.php?error=invalid");
  exit;
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <header class="header">
    <h1>Barang Keluar</h1>
    <p class="subtitle">Catat barang yang keluar dari toko</p>
  </header>

  <!-- TOAST SUCCESS -->
  <?php if (isset($_GET['success'])): ?>
    <div id="toast" class="toast success">
      <i data-lucide="check-circle"></i>
      <span>Barang keluar berhasil dicatat</span>
    </div>
  <?php endif; ?>

  <!-- TOAST ERROR -->
  <?php if (isset($_GET['error'])): ?>
    <div id="toast" class="toast danger">
      <i data-lucide="x-circle"></i>
      <span>
        <?= ($_GET['error'] === 'stok')
          ? 'Jumlah melebihi stok tersedia'
          : 'Input tidak valid'
        ?>
      </span>
    </div>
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
              (stok: <?= $item['stock'] ?>)
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Jumlah Keluar</label>
        <input type="number" name="qty" min="1" required>
      </div>

      <div class="form-group">
        <label>Catatan (opsional)</label>
        <input
          type="text"
          name="note"
          placeholder="Contoh: terjual / dipakai"
        >
      </div>

      <button class="btn-primary full">
        ➖ Simpan Barang Keluar
      </button>

    </form>
  </div>

</main>

<?php include __DIR__ . '/../layout/bottom_nav.php'; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- PAGE-SPECIFIC JS -->
<script src="/inventory_system/public/assets/js/item_select_search.js"></script>
<script src="/inventory_system/public/assets/js/toast.js"></script>
