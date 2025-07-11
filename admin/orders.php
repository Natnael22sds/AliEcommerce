<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

// No header/footer for now — admin can access directly

echo '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Orders</title>
  <script src="https://cdn.tailwindcss.com"></script> 
</head>
<body class="bg-gray-100 p-6">';

echo '<h1 class="text-3xl font-bold mb-6">📦 All Orders</h1>';

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

if ($result->num_rows == 0) {
  echo '<p class="text-gray-600">No orders placed yet.</p>';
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
                <th class="p-3">Date</th>
                <th class="p-3">Action</th>
                <th class="p-3">Cancel Status</th>
                <th class="p-3">Reason</th>
              </tr>
            </thead>
            <tbody>';

  while ($row = $result->fetch_assoc()) {
    echo '
    <tr class="border-b">
      <td class="p-3">#' . $row['id'] . '</td>
      <td class="p-3">' . $row['customer_name'] . '</td>
      <td class="p-3 text-center">' . $row['phone'] . '</td>
      <td class="p-3 text-center">' . number_format($row['total_amount'], 2) . '</td>
      <td class="p-3 text-center">' . $row['payment_method'] . '</td>
      <td class="p-3 text-center">' . $row['status'] . '</td>
      <td class="p-3 text-center">' . date('Y-m-d H:i', strtotime($row['created_at'])) . '</td>
      <td class="p-3 text-center">
        <a href="view_order_items.php?order_id=' . $row['id'] . '" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">View Items</a>
      </td>
      <td class="p-3 text-center">';
    
    if ($row['cancellation_status'] == 'Pending') {
      echo '<a href="approve_cancel.php?order_id=' . $row['id'] . '" class="text-green-600 hover:underline">Approve</a>
            | <a href="reject_cancel.php?order_id=' . $row['id'] . '" class="text-red-600 hover:underline">Reject</a>';
    } else {
      echo $row['cancellation_status'];
    }

    echo '</td>
      <td class="p-3">' . $row['cancellation_reason'] . '</td>
    </tr>';
  }

  echo '</tbody></table></div>';
}

echo '</body></html>';
?>
