<?php
session_start();
include 'includes/config.php';

// Redirect if not logged in
if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

$customer_id = $_SESSION['customer_id'];

$result = $conn->query("SELECT * FROM orders WHERE customer_id = '$customer_id' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-3xl font-bold mb-6">📋 My Orders</h1>

<?php
if ($result->num_rows == 0) {
  echo '<p class="text-gray-600">You haven’t placed any orders yet.</p>';
} else {
  echo '<div class="overflow-x-auto">
        <table class="w-full table-auto bg-white shadow rounded-lg">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-3 text-left">Order ID</th>
              <th class="p-3">Total (ETB)</th>
              <th class="p-3">Payment</th>
              <th class="p-3">Status</th>
              <th class="p-3">Date</th>
              <th class="p-3">Actions</th>
            </tr>
          </thead>
          <tbody>';

  while ($row = $result->fetch_assoc()) {
    echo '
    <tr class="border-b">
      <td class="p-3">#'.$row['id'].'</td>
      <td class="p-3 text-center">'.number_format($row['total_amount'],2).'</td>
      <td class="p-3 text-center">'.$row['payment_method'].'</td>
      <td class="p-3 text-center">'.$row['status'].'</td>
      <td class="p-3 text-center">'.date('Y-m-d H:i', strtotime($row['created_at'])).'</td>
      <td class="p-3 text-center">
        <a href="view_my_order_items.php?order_id='.$row['id'].'" class="text-blue-600 hover:underline">View</a>';

    // Add Request Cancel option conditionally
    if ($row['status'] != 'Delivered' && $row['cancellation_status'] == 'None') {
      echo ' | <a href="request_cancel.php?order_id='.$row['id'].'" class="text-red-600 hover:underline">Request Cancel</a>';
    } elseif ($row['cancellation_status'] != 'None') {
      echo '<br><span class="text-yellow-600 text-sm">('.$row['cancellation_status'].')</span>';
    }

    echo '</td></tr>';
  }

  echo '</tbody></table></div>';
}
?>

<a href="index.php" class="block mt-6 bg-blue-600 text-white px-4 py-2 rounded w-fit hover:bg-blue-700">← Back to Shop</a>

</body>
</html>
