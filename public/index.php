<?php
session_start();

/*
  Kalau sudah login → ke dashboard
  Kalau belum → ke login
*/

if (isset($_SESSION['user_id'])) {
  header("Location: public/views/pages/dashboard.php");
} else {
  header("Location: public/auth/login.php");
}
exit;
