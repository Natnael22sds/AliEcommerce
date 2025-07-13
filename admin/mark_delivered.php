<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
  die("Invalid order ID.");
}

$order_id = (int)$_GET['order_id'];

// Move order to order_history
$conn->query("INSERT INTO order_history SELECT * FROM orders WHERE id = $order_id");

// Move order_items to order_history_items
$conn->query("INSERT INTO order_history_items SELECT * FROM order_items WHERE order_id = $order_id");

// Delete from order_items
$conn->query("DELETE FROM order_items WHERE order_id = $order_id");

// Delete from orders
$conn->query("DELETE FROM orders WHERE id = $order_id");

// Optional: Send Telegram delivery notification here

header("Location: orders.php");
exit;
?>
