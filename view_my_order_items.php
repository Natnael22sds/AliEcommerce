<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

$order_id = (int)$_GET['order_id'];

$stmt = $conn->prepare("
  SELECT p.name, oi.quantity, oi.price
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Order #<?php echo $order_id; ?> Items</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-3xl font-bold mb-6">📦 Items in Order #<?php echo $order_id; ?></h1>

<?php
if ($result->num_rows == 0) {
  echo '<p class="text-gray-600">No items found.</p>';
} else {
  echo '<table class="w-full table-auto bg-white shadow rounded-lg">
    <thead class="bg-gray-200">
      <tr>
        <th class="p-3 text-left">Product</th>
        <th class="p-3 text-center">Quantity</th>
        <th class="p-3 text-center">Price (ETB)</th>
      </tr>
    </thead>
    <tbody>';

  while ($item = $result->fetch_assoc()) {
    echo '
    <tr class="border-b">
      <td class="p-3">'.$item['name'].'</td>
      <td class="p-3 text-center">'.$item['quantity'].'</td>
      <td class="p-3 text-center">'.number_format($item['price'],2).'</td>
    </tr>';
  }

  echo '</tbody></table>';
}
?>

<a href="my_orders.php" class="block mt-6 bg-blue-600 text-white px-4 py-2 rounded w-fit hover:bg-blue-700">← Back to Orders</a>

</body>
</html>
