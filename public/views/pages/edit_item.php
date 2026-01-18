<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../auth/login.php");
  exit;
}
include __DIR__ . '/../../../config/database.php';

/* =========================
   ACCESS CONTROL (ADMIN)
   ========================= */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: items.php");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: items.php");
  exit;
}

$id = (int) $_GET['id'];

/* =========================
   FETCH ITEM
   ========================= */
$item = $conn->query("
  SELECT * FROM items WHERE id = $id
")->fetch_assoc();

if (!$item) {
  header("Location: items.php");
  exit;
}

/* =========================
   FETCH CATEGORIES
   ========================= */
$categories = $conn->query("
  SELECT id, name FROM categories
  WHERE status='active'
  ORDER BY name ASC
");

/* =========================
   HANDLE UPDATE
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name        = trim($_POST['name']);
  $category_id = (int) $_POST['category_id'];
  $stock       = (int) $_POST['stock'];
  $min_stock   = (int) $_POST['min_stock'];

  if ($name === '' || $category_id === 0) {
    $error = "Nama barang dan kategori wajib diisi.";
  } else {

    $photoName = $item['photo']; // default: foto lama

    /* =========================
       HANDLE NEW PHOTO
       ========================= */
    if (!empty($_FILES['photo']['name'])) {
      $allowed = ['jpg','jpeg','png'];
      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

      if (!in_array($ext, $allowed)) {
        $error = "Format foto harus JPG atau PNG.";
      } else {
        $photoName = uniqid('item_') . '.' . $ext;
        $targetDir = __DIR__ . '/../../uploads/items/';
        $target    = $targetDir . $photoName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
          // hapus foto lama (kecuali default)
          if (!empty($item['photo']) && $item['photo'] !== 'default.png') {
            @unlink($targetDir . $item['photo']);
          }
        } else {
          $error = "Gagal upload foto baru.";
        }
      }
    }

    /* =========================
       UPDATE DATA
       ========================= */
    if (!isset($error)) {
      $stmt = $conn->prepare("
        UPDATE items
        SET name=?, category_id=?, stock=?, min_stock=?, photo=?
        WHERE id=?
      ");
      $stmt->bind_param(
        "siiisi",
        $name, $category_id, $stock, $min_stock, $photoName, $id
      );
      $stmt->execute();

      header("Location: item_detail.php?id=$id");
      exit;
    }
  }
}

/* =========================
   PHOTO PATH
   ========================= */
$photoPath = $item['photo']
  ? "/inventory_system/public/uploads/items/" . $item['photo']
  : "/inventory_system/public/uploads/items/default.png";
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

  <header class="header">
    <a href="item_detail.php?id=<?= $id ?>" class="back-link">← Kembali</a>
    <h1>Edit Barang</h1>
    <p class="subtitle">Perbarui informasi barang</p>
  </header>

  <?php if (isset($error)): ?>
    <div class="alert danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="form-wrapper">
    <form class="form-card" method="POST" enctype="multipart/form-data">

      <!-- PREVIEW FOTO -->
      <div class="item-photo" style="margin-bottom:16px">
        <img src="<?= $photoPath ?>" alt="Foto Barang">
      </div>

      <div class="form-group">
        <label>Nama Barang</label>
        <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>
      </div>

      <div class="form-group">
        <label>Kategori</label>
        <select name="category_id" required>
          <option value="">-- Pilih Kategori --</option>
          <?php while ($cat = $categories->fetch_assoc()): ?>
            <option value="<?= $cat['id'] ?>"
              <?= ($cat['id'] == $item['category_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Stok</label>
          <input type="number" name="stock" min="0" value="<?= $item['stock'] ?>">
        </div>

        <div class="form-group">
          <label>Minimum Stok</label>
          <input type="number" name="min_stock" min="0" value="<?= $item['min_stock'] ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Ganti Foto (opsional)</label>
        <input type="file" name="photo" accept="image/*">
      </div>

      <button type="submit" class="btn-primary full">
        💾 Simpan Perubahan
      </button>

    </form>
  </div>

</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>
