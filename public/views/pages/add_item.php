<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}
include __DIR__ . '/../../../config/database.php';

// ==============================
// ACCESS CONTROL (ADMIN ONLY)
// ==============================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: items.php");
  exit;
}

// ==============================
// FETCH CATEGORIES
// ==============================
$categories = $conn->query("SELECT id, name FROM categories WHERE status='active' ORDER BY name ASC");

// ==============================
// HANDLE SUBMIT
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name        = trim($_POST['name']);
  $category_id = (int) $_POST['category_id'];
  $stock       = (int) $_POST['stock'];
  $min_stock   = (int) $_POST['min_stock'];

  // basic validation
  if ($name === '' || $category_id === 0) {
    $error = "Nama barang dan kategori wajib diisi.";
  } else {

    // ==========================
    // HANDLE PHOTO UPLOAD
    // ==========================
    $photoName = null;

    if (!empty($_FILES['photo']['name'])) {
      $allowed = ['jpg', 'jpeg', 'png'];
      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

      if (!in_array($ext, $allowed)) {
        $error = "Format foto harus JPG atau PNG.";
      } else {
        $photoName = uniqid('item_') . '.' . $ext;
        $targetDir = __DIR__ . '/../../uploads/items/';
        $target    = $targetDir . $photoName;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
          $error = "Gagal upload foto.";
        }
      }
    }

    // ==========================
    // INSERT DATA
    // ==========================
    if (!isset($error)) {
      $stmt = $conn->prepare("
        INSERT INTO items (name, category_id, stock, min_stock, photo)
        VALUES (?, ?, ?, ?, ?)
      ");
      $stmt->bind_param("siiis", $name, $category_id, $stock, $min_stock, $photoName);
      $stmt->execute();

      header("Location: items.php");
      exit;
    }
  }
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <header class="header">
    <a href="items.php" class="back-link">← Kembali</a>
    <h1>Tambah Barang</h1>
    <p class="subtitle">Input data barang baru ke sistem</p>
  </header>

  <?php if (isset($error)): ?>
    <div class="alert danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="form-wrapper">
  <form class="form-card" method="POST" enctype="multipart/form-data">

    <div class="form-group">
      <label>Nama Barang</label>
      <input type="text" name="name" required placeholder="Contoh: Lampu LED 9W">
    </div>

    <div class="form-group">
      <label>Kategori</label>
      <select name="category_id" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while ($cat = $categories->fetch_assoc()): ?>
          <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Stok Awal</label>
        <input type="number" name="stock" min="0" value="0">
      </div>

      <div class="form-group">
        <label>Minimum Stok</label>
        <input type="number" name="min_stock" min="0" value="5">
      </div>
    </div>

    <div class="form-group">
      <label>Foto Barang (opsional)</label>
      <input type="file" name="photo" accept="image/*">
    </div>

    <button type="submit" class="btn-primary full">
      💾 Simpan Barang
    </button>

  </form>
  </div>

</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>
