<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .order-row:hover {
      background-color: #f9fafb;
    }
    .status-pending {
      background-color: #fef3c7;
      color: #92400e;
    }
    .status-processing {
      background-color: #dbeafe;
      color: #1e40af;
    }
    .status-shipped {
      background-color: #e0f2fe;
      color: #0369a1;
    }
    .status-delivered {
      background-color: #dcfce7;
      color: #166534;
    }
    .status-cancelled {
      background-color: #fee2e2;
      color: #991b1b;
    }
  </style>
</head>
<body class="bg-gray-50">
  
  <div class="p-6 lg:p-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Order Management</h1>
        <p class="text-gray-600">View and manage customer orders</p>
      </div>
      <div class="flex space-x-2 mt-4 md:mt-0">
        <div class="relative">
          <select class="appearance-none bg-white border border-gray-300 rounded-md pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option>Filter by Status</option>
            <option>Pending</option>
            <option>Processing</option>
            <option>Shipped</option>
            <option>Delivered</option>
            <option>Cancelled</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <i class="fas fa-chevron-down text-xs"></i>
          </div>
        </div>
        <div class="relative">
          <input type="text" placeholder="Search orders..." class="bg-white border border-gray-300 rounded-md pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-48">
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <i class="fas fa-search"></i>
          </div>
        </div>
      </div>
    </div>

    <?php
    $result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
    
    if ($result->num_rows == 0): ?>
      <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">No orders found</h3>
        <p class="mt-1 text-gray-500">When orders are placed, they will appear here.</p>
      </div>
    <?php else: ?>
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cancel Status</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php while ($row = $result->fetch_assoc()): 
                $statusClass = 'status-' . strtolower(str_replace(' ', '-', $row['status']));
              ?>
              <tr class="order-row">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#<?php echo $row['id']; ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900"><?php echo $row['customer_name']; ?></div>
                  <div class="text-sm text-gray-500"><?php echo $row['phone']; ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900"><?php echo $row['payment_method']; ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">ETB <?php echo number_format($row['total_amount'], 2); ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                    <?php echo $row['status']; ?>
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></div>
                  <div class="text-xs text-gray-400"><?php echo date('g:i A', strtotime($row['created_at'])); ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <?php if ($row['cancellation_status'] == 'Requested'): ?>
                    <div class="text-sm text-yellow-600 font-medium">Pending Review</div>
                    <div class="text-xs text-gray-500 mt-1"><?php echo $row['cancellation_reason']; ?></div>
                  <?php else: ?>
                    <div class="text-sm text-gray-500"><?php echo $row['cancellation_status'] ?: '—'; ?></div>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex flex-col space-y-2">
                    <a href="view_order_items.php?order_id=<?php echo $row['id']; ?>" class="text-indigo-600 hover:text-indigo-900 inline-flex items-center">
                      <i class="fas fa-eye mr-1"></i> View
                    </a>
                    
                    <?php if ($row['status'] != 'Delivered' && $row['status'] != 'Cancelled'): ?>
                      <a href="mark_delivered.php?order_id=<?php echo $row['id']; ?>" class="text-green-600 hover:text-green-900 inline-flex items-center">
                        <i class="fas fa-check-circle mr-1"></i> Mark Delivered
                      </a>
                    <?php endif; ?>
                    
                    <?php if ($row['cancellation_status'] == 'Requested'): ?>
                      <div class="flex space-x-2">
                        <a href="approve_cancel.php?order_id=<?php echo $row['id']; ?>" class="text-green-600 hover:text-green-900 inline-flex items-center">
                          <i class="fas fa-check mr-1"></i> Approve
                        </a>
                        <a href="reject_cancel.php?order_id=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-900 inline-flex items-center">
                          <i class="fas fa-times mr-1"></i> Reject
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
              Previous
            </a>
            <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
              Next
            </a>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing <span class="font-medium">1</span> to <span class="font-medium">10</span> of <span class="font-medium">20</span> results
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                  <span class="sr-only">Previous</span>
                  <i class="fas fa-chevron-left"></i>
                </a>
                <a href="#" aria-current="page" class="z-10 bg-indigo-50 border-indigo-500 text-indigo-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                  1
                </a>
                <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                  2
                </a>
                <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                  3
                </a>
                <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                  <span class="sr-only">Next</span>
                  <i class="fas fa-chevron-right"></i>
                </a>
              </nav>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>