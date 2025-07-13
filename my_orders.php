<?php
include 'includes/config.php';
include 'includes/header.php';

// Redirect if not logged in
if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

$customer_id = $_SESSION['customer_id'];
$result = $conn->query("SELECT * FROM orders WHERE customer_id = '$customer_id' ORDER BY id DESC");
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex flex-col">
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Order History</h1>
        <p class="mt-2 text-sm text-gray-500">View your past and current orders</p>
      </div>
      <a href="view.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        Continue Shopping
      </a>
    </div>

    <?php if ($result->num_rows == 0): ?>
      <div class="bg-white rounded-lg shadow-sm p-8 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">No orders yet</h3>
        <p class="mt-1 text-gray-500">Your order history will appear here once you make purchases.</p>
        <div class="mt-6">
          <a href="view.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Browse Products
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <ul class="divide-y divide-gray-200">
          <?php while ($row = $result->fetch_assoc()): 
            $status_color = match($row['status']) {
              'Processing' => 'bg-blue-100 text-blue-800',
              'Shipped' => 'bg-purple-100 text-purple-800',
              'Delivered' => 'bg-green-100 text-green-800',
              'Cancelled' => 'bg-red-100 text-red-800',
              default => 'bg-gray-100 text-gray-800'
            };
          ?>
            <li class="p-4 hover:bg-gray-50 transition-colors duration-150">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center">
                  <div class="min-w-0 flex-1 flex items-center">
                    <div class="flex-shrink-0">
                      <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 text-indigo-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-lg font-medium text-indigo-600">Order #<?php echo $row['id']; ?></div>
                      <div class="text-sm text-gray-500">
                        <?php echo date('F j, Y \a\t g:i A', strtotime($row['created_at'])); ?>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-4">
                  <div class="flex flex-col items-end">
                    <span class="text-lg font-semibold"><?php echo number_format($row['total_amount'], 2); ?> ETB</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $status_color; ?> mt-1">
                      <?php echo $row['status']; ?>
                    </span>
                    <?php if ($row['cancellation_status'] != 'None'): ?>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-1">
                        <?php echo $row['cancellation_status']; ?>
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              
              <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center text-sm text-gray-500">
                  <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                  <?php echo $row['payment_method']; ?>
                </div>
                
                <div class="mt-3 sm:mt-0 space-x-3">
                  <a href="view_my_order_items.php?order_id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    View Details
                  </a>
                  <?php if ($row['status'] != 'Delivered' && $row['cancellation_status'] == 'None'): ?>
                    <a href="request_cancel.php?order_id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                      Request Cancel
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include 'includes/footer.php'; ?>