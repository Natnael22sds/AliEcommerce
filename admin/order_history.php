<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

echo '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Order History</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-3xl font-bold mb-6">📚 Order History (Delivered Orders)</h1>';

$result = $conn->query("SELECT * FROM order_history ORDER BY id DESC");

if ($result->num_rows == 0) {
  echo '<p class="text-gray-600">No delivered orders found yet.</p>';
} else {
  echo '<div class="overflow-x-auto">
          <table class="w-full table-auto bg-white shadow rounded-lg">
            <thead class="bg-gray-200">
              <tr>
                <th class="p-3 text-left">Order ID</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3">Phone</th>
                <th class="p-3">Total (ETB)</th>
                <th class="p-3">Payment</th>
                <th class="p-3">Status</th>
                <th class="p-3">Delivered Date</th>
                <th class="p-3">Cancel Status</th>
                <th class="p-3">Reason</th>
              </tr>
            </thead>
            <tbody>';

  while ($row = $result->fetch_assoc()) {
    echo '
    <tr class="border-b">
      <td class="p-3">#' . $row['id'] . '</td>
      <td class="p-3">' . htmlspecialchars($row['customer_name']) . '</td>
      <td class="p-3 text-center">' . htmlspecialchars($row['phone']) . '</td>
      <td class="p-3 text-center">' . number_format($row['total_amount'], 2) . '</td>
      <td class="p-3 text-center">' . htmlspecialchars($row['payment_method']) . '</td>
      <td class="p-3 text-center">' . htmlspecialchars($row['status']) . '</td>
      <td class="p-3 text-center">' . date('Y-m-d H:i', strtotime($row['created_at'])) . '</td>
      <td class="p-3 text-center">' . htmlspecialchars($row['cancellation_status']) . '</td>
      <td class="p-3">' . htmlspecialchars($row['cancellation_reason']) . '</td>
    </tr>';
  }

  echo '</tbody></table></div>';
}

echo '<a href="orders.php" class="block mt-6 bg-blue-600 text-white px-4 py-2 rounded w-fit hover:bg-blue-700">← Back to Active Orders</a>';

echo '</body></html>';
?>
