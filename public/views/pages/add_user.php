<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: dashboard.php");
  exit;
}

include __DIR__ . '/../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role     = $_POST['role'];

  $stmt = $conn->prepare("
    INSERT INTO users (username, password, role)
    VALUES (?, ?, ?)
  ");
  $stmt->bind_param("sss", $username, $password, $role);

  if ($stmt->execute()) {
    $success = true;
  } else {
    $error = "Username sudah digunakan.";
  }
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<main class="main">

<header class="header">
  <h1>Tambah User</h1>
  <p class="subtitle">Admin membuat akun karyawan</p>
</header>

<?php if (isset($success)): ?>
  <div class="alert success">User berhasil ditambahkan</div>
<?php endif; ?>

<?php if (isset($error)): ?>
  <div class="alert danger"><?= $error ?></div>
<?php endif; ?>

<div class="form-wrapper">
  <form class="form-card" method="POST">

    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" required>
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>

    <div class="form-group">
      <label>Role</label>
      <select name="role">
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <button class="btn-primary full">➕ Simpan User</button>

  </form>
</div>

</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>
