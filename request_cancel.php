<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

$order_id = (int)$_GET['order_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Sanitize reason
  $reason = htmlspecialchars(trim($_POST['reason']));

  // Update order cancel request
  $stmt = $conn->prepare("UPDATE orders SET cancellation_reason=?, cancellation_status='Pending' WHERE id=?");
  $stmt->bind_param("si", $reason, $order_id);
  $stmt->execute();

  // Telegram notification
  $telegram_token = "YOUR_TELEGRAM_BOT_TOKEN";
  $chat_id = "YOUR_ADMIN_CHAT_ID";

  $customer_name = $_SESSION['customer_name'];
  $message = "🚨 New Cancel Request\nOrder #: $order_id\nCustomer: $customer_name\nReason: $reason";

  file_get_contents("https://api.telegram.org/bot$telegram_token/sendMessage?chat_id=$chat_id&text=".urlencode($message));

  header("Location: my_orders.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Request Cancellation</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<form action="" method="POST" class="space-y-4 bg-white p-8 rounded-lg shadow w-96">
  <h1 class="text-2xl font-bold mb-4">🛑 Request Cancellation</h1>
  <textarea name="reason" rows="4" placeholder="Why do you want to cancel?" required class="w-full p-3 border rounded"></textarea>
  <button type="submit" class="bg-red-600 text-white w-full py-3 rounded hover:bg-red-700">Submit Request</button>
  <a href="my_orders.php" class="block text-center text-blue-600 mt-2">← Back to My Orders</a>
</form>

</body>
</html>
