<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

include '../includes/config.php';

$order_id = (int)$_GET['order_id'];

$conn->query("UPDATE orders SET cancellation_status = 'Approved', status = 'Cancelled' WHERE id = '$order_id'");

// Optionally notify customer via Telegram
$telegram_token = "YOUR_TELEGRAM_BOT_TOKEN";
$chat_id = "YOUR_ADMIN_CHAT_ID";
$message = "✅ Order #$order_id cancel request approved.";

file_get_contents("https://api.telegram.org/bot$telegram_token/sendMessage?chat_id=$chat_id&text=".urlencode($message));

header("Location: orders.php");
exit;
?>
