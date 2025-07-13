<?php
session_start();
include 'includes/config.php';
include 'telegram_bot.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {

  $customer_id = $_SESSION['customer_id'];

  // Fetch customer name and phone from database
  $stmt = $conn->prepare("SELECT name, phone FROM customers WHERE id = ?");
  $stmt->bind_param("i", $customer_id);
  $stmt->execute();
  $stmt->bind_result($customer_name, $phone);
  $stmt->fetch();
  $stmt->close();

  // Get address and payment method from form
  $address        = $_POST['address'];
  $payment_method = $_POST['payment_method'];

  // Calculate total
  $total_amount = 0;
  foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
  }

  // Insert into orders table
  $stmt = $conn->prepare("INSERT INTO orders (customer_id, customer_name, phone, address, total_amount, payment_method, status, created_at, cancellation_status) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW(), 'None')");
  $stmt->bind_param("isssds", $customer_id, $customer_name, $phone, $address, $total_amount, $payment_method);
  $stmt->execute();
  $order_id = $stmt->insert_id;
  $stmt->close();

  // Insert each item into order_items
  $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
  foreach ($_SESSION['cart'] as $item) {
    $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
    $stmt->execute();
  }
  $stmt->close();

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
  header("Location: thank_you.php?order_id=$order_id");
  exit;
} else {
  header("Location: view.php");
  exit;
}
?>
