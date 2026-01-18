<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  exit('Unauthorized');
}

include __DIR__ . '/../../../config/database.php';

$type = $_GET['type'] ?? '';
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

if (!in_array($type, ['in', 'out'])) {
  exit('Invalid request');
}

/* =========================
   CSV HEADER
   ========================= */
$filename = ($type === 'in')
  ? "laporan_barang_masuk_{$from}_{$to}.csv"
  : "laporan_barang_keluar_{$from}_{$to}.csv";

header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=$filename");

$output = fopen('php://output', 'w');
fputcsv($output, ['Tanggal', 'Nama Barang', 'Jumlah', 'Petugas']);

/* =========================
   QUERY DATA
   ========================= */
if ($type === 'in') {
  $query = "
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
  ";
} else {
  $query = "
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
  ";
}

$result = $conn->query($query);

/* =========================
   OUTPUT ROWS
   ========================= */
while ($row = $result->fetch_assoc()) {
  fputcsv($output, [
    $row['date'],
    $row['item_name'],
    $row['qty'],
    $row['username']
  ]);
}

fclose($output);
exit;
