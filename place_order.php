<?php
session_start();
include 'includes/config.php';
include 'telegram_bot.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {

  $customer_name = $_POST['customer_name'];
  $phone         = $_POST['phone'];
  $address       = $_POST['address'];
  $payment_method= $_POST['payment_method'];

  // Calculate total
  $total_amount = 0;
  foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
  }

  // Insert into orders table
$customer_id = $_SESSION['customer_id'];
$stmt = $conn->prepare("INSERT INTO orders (customer_id, customer_name, phone, address, total_amount, payment_method, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
$stmt->bind_param("isssds", $customer_id, $name, $phone, $address, $total, $payment_method);

  $stmt->execute();
  $order_id = $stmt->insert_id;

  // Insert each item into order_items
  foreach ($_SESSION['cart'] as $item) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
    $stmt->execute();
  }

  // Send Telegram notification
  $message = "📦 New Order!\n"
           . "Name: $customer_name\n"
           . "Phone: $phone\n"
           . "Total: ".number_format($total_amount,2)." ETB\n"
           . "Payment: $payment_method\n"
           . "Order ID: #$order_id";

  sendTelegramMessage($message);

  // Clear cart
  unset($_SESSION['cart']);

  // Redirect to thank you page
  header("Location: thank_you.php");
  exit;
} else {
  header("Location: index.php");
  exit;
}
?>
