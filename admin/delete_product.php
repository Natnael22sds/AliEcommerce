<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

$id = (int)$_GET['id'];

$conn->query("DELETE FROM products WHERE id = $id");

header("Location: manage_products.php");
exit;
?>
