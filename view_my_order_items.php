<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

$order_id = (int)$_GET['order_id'];

// Get order items
$stmt = $conn->prepare("
  SELECT p.name, p.image, oi.quantity, oi.price
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

// Get order summary
$order_stmt = $conn->prepare("
  SELECT total_amount, status, payment_method, created_at 
  FROM orders 
  WHERE id = ?
");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_stmt->bind_result($total_amount, $status, $payment_method, $created_at);
$order_stmt->fetch();
$order_stmt->close();
?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="mb-8">
    <div class="flex items-center">
      <a href="my_orders.php" class="mr-4 text-gray-500 hover:text-gray-700">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
      </a>
      <h1 class="text-3xl font-bold text-gray-900">Order #<?php echo $order_id; ?></h1>
    </div>
    <div class="mt-2 flex flex-wrap items-center text-sm text-gray-500">
      <span class="flex items-center mr-4">
        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <?php echo date('F j, Y \a\t g:i A', strtotime($created_at)); ?>
      </span>
      <span class="flex items-center mr-4">
        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
        </svg>
        <?php echo $payment_method; ?>
      </span>
      <span class="flex items-center">
        <?php 
          $status_color = match($status) {
            'Processing' => 'bg-blue-100 text-blue-800',
            'Shipped' => 'bg-purple-100 text-purple-800',
            'Delivered' => 'bg-green-100 text-green-800',
            'Cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
          };
        ?>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $status_color; ?>">
          <?php echo $status; ?>
        </span>
      </span>
    </div>
  </div>

  <div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 bg-gray-50">
      <h3 class="text-lg leading-6 font-medium text-gray-900">Order Items</h3>
    </div>
    
    <?php if ($result->num_rows == 0): ?>
      <div class="px-4 py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No items found</h3>
        <p class="mt-1 text-sm text-gray-500">This order doesn't contain any items.</p>
      </div>
    <?php else: ?>
      <ul class="divide-y divide-gray-200">
        <?php while ($item = $result->fetch_assoc()): 
          $subtotal = $item['price'] * $item['quantity'];
        ?>
          <li class="px-4 py-5 sm:px-6">
            <div class="flex items-center">
              <div class="flex-shrink-0 h-16 w-16 rounded-md overflow-hidden">
                <img src="assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="h-full w-full object-cover">
              </div>
              <div class="ml-4 flex-1">
                <div class="flex items-center justify-between">
                  <h4 class="text-sm font-medium text-gray-900"><?php echo $item['name']; ?></h4>
                  <p class="text-sm font-medium text-gray-900"><?php echo number_format($item['price'], 2); ?> ETB</p>
                </div>
                <div class="mt-2 flex justify-between">
                  <p class="text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
                  <p class="text-sm font-medium text-gray-900">Subtotal: <?php echo number_format($subtotal, 2); ?> ETB</p>
                </div>
              </div>
            </div>
          </li>
        <?php endwhile; ?>
        
        <!-- Order Summary -->
        <li class="px-4 py-5 sm:px-6 bg-gray-50">
          <div class="flex justify-between">
            <p class="text-base font-medium text-gray-900">Order Total</p>
            <p class="text-xl font-bold text-gray-900"><?php echo number_format($total_amount, 2); ?> ETB</p>
          </div>
        </li>
      </ul>
    <?php endif; ?>
  </div>

  <div class="mt-6">
    <a href="my_orders.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
      <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
      </svg>
      Back to Orders
    </a>
  </div>
</main>

<?php include 'includes/footer.php'; ?>