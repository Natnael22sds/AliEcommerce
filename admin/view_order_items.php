<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

// Validate order_id
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
  header("Location: orders.php?error=invalid_order");
  exit;
}

$order_id = (int)$_GET['order_id'];

// Get order items
$stmt = $conn->prepare("
  SELECT p.id, p.name, p.image, oi.quantity, oi.price
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();

// Get order summary
$order_stmt = $conn->prepare("
  SELECT o.total_amount, o.status, o.payment_method, o.created_at, 
         o.customer_name, o.phone, o.address, 
         o.cancellation_status, o.cancellation_reason
  FROM orders o
  WHERE o.id = ?
");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_stmt->bind_result($total_amount, $status, $payment_method, $created_at, 
                        $customer_name, $phone, $address, 
                        $cancellation_status, $cancellation_reason);
$order_stmt->fetch();
$order_stmt->close();

// Status color mapping
$status_colors = [
  'Pending' => 'bg-yellow-100 text-yellow-800',
  'Processing' => 'bg-blue-100 text-blue-800',
  'Shipped' => 'bg-indigo-100 text-indigo-800',
  'Delivered' => 'bg-green-100 text-green-800',
  'Cancelled' => 'bg-red-100 text-red-800'
];
$status_color = $status_colors[$status] ?? 'bg-gray-100 text-gray-800';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order #<?php echo $order_id; ?> Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
  
  <div class="p-6 lg:p-8">
    <div class="flex items-center mb-6">
      <a href="orders.php" class="mr-4 text-gray-600 hover:text-gray-900">
        <i class="fas fa-arrow-left"></i>
      </a>
      <h1 class="text-2xl font-bold text-gray-800">Order #<?php echo $order_id; ?></h1>
      <span class="ml-4 px-3 py-1 rounded-full text-xs font-medium <?php echo $status_color; ?>">
        <?php echo $status; ?>
      </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
      <!-- Order Summary -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h2>
        <div class="space-y-3">
          <div class="flex justify-between">
            <span class="text-gray-600">Order Date:</span>
            <span class="font-medium"><?php echo date('F j, Y \a\t g:i A', strtotime($created_at)); ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Payment Method:</span>
            <span class="font-medium"><?php echo $payment_method; ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Order Status:</span>
            <span class="font-medium <?php echo $status_color; ?> px-2 py-1 rounded-full text-xs">
              <?php echo $status; ?>
            </span>
          </div>
          <?php if ($cancellation_status): ?>
          <div class="flex justify-between">
            <span class="text-gray-600">Cancel Status:</span>
            <span class="font-medium"><?php echo $cancellation_status; ?></span>
          </div>
          <?php endif; ?>
          <div class="pt-3 border-t border-gray-200 flex justify-between">
            <span class="text-gray-600 font-medium">Total Amount:</span>
            <span class="text-lg font-bold">ETB <?php echo number_format($total_amount, 2); ?></span>
          </div>
        </div>
      </div>

      <!-- Customer Information -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h2>
        <div class="space-y-3">
          <div>
            <p class="font-medium"><?php echo $customer_name; ?></p>
          </div>
          <div>
            <p class="text-gray-600">Phone: <?php echo $phone; ?></p>
          </div>
          <div>
            <p class="text-gray-600">Delivery Address:</p>
            <p class="text-gray-800"><?php echo nl2br($address); ?></p>
          </div>
        </div>
      </div>

      <!-- Order Actions -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Actions</h2>
        <div class="space-y-3">
          <?php if ($status == 'Pending' || $status == 'Processing'): ?>
          <a href="mark_shipped.php?order_id=<?php echo $order_id; ?>" 
             class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-colors">
            <i class="fas fa-truck mr-2"></i> Mark as Shipped
          </a>
          <?php endif; ?>
          
          <?php if ($status == 'Shipped'): ?>
          <a href="mark_delivered.php?order_id=<?php echo $order_id; ?>" 
             class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-colors">
            <i class="fas fa-check-circle mr-2"></i> Mark as Delivered
          </a>
          <?php endif; ?>
          
          <?php if ($cancellation_status == 'Requested'): ?>
          <div class="grid grid-cols-2 gap-3">
            <a href="approve_cancel.php?order_id=<?php echo $order_id; ?>" 
               class="text-center bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition-colors">
              <i class="fas fa-check mr-2"></i> Approve Cancel
            </a>
            <a href="reject_cancel.php?order_id=<?php echo $order_id; ?>" 
               class="text-center bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition-colors">
              <i class="fas fa-times mr-2"></i> Reject Cancel
            </a>
          </div>
          <p class="text-sm text-gray-600 mt-2">
            <span class="font-medium">Reason:</span> <?php echo $cancellation_reason; ?>
          </p>
          <?php endif; ?>
          
          <a href="orders.php" 
             class="block w-full text-center bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Orders
          </a>
        </div>
      </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">Order Items</h2>
      </div>
      
      <?php if ($items_result->num_rows == 0): ?>
        <div class="p-8 text-center text-gray-500">
          <i class="fas fa-box-open text-3xl mb-2"></i>
          <p>No items found in this order</p>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php 
              $subtotal = 0;
              while ($item = $items_result->fetch_assoc()): 
                $item_subtotal = $item['price'] * $item['quantity'];
                $subtotal += $item_subtotal;
              ?>
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <img class="h-10 w-10 rounded-md object-cover" src="../assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900"><?php echo $item['name']; ?></div>
                      <div class="text-sm text-gray-500">SKU: <?php echo $item['sku'] ?? 'N/A'; ?></div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  ETB <?php echo number_format($item['price'], 2); ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  <?php echo $item['quantity']; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ETB <?php echo number_format($item_subtotal, 2); ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <a href="../product.php?id=<?php echo $item['id']; ?>" class="text-indigo-600 hover:text-indigo-900" target="_blank">
                    <i class="fas fa-external-link-alt mr-1"></i> View Product
                  </a>
                </td>
              </tr>
              <?php endwhile; ?>
              <tr class="bg-gray-50">
                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                  Subtotal
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  ETB <?php echo number_format($subtotal, 2); ?>
                </td>
                <td></td>
              </tr>
              <tr class="bg-gray-50">
                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                  Shipping
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  Free
                </td>
                <td></td>
              </tr>
              <tr class="bg-gray-100">
                <td colspan="3" class="px-6 py-4 text-right text-lg font-bold text-gray-900">
                  Total
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-gray-900">
                  ETB <?php echo number_format($total_amount, 2); ?>
                </td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>