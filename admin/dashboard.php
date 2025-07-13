<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .dashboard-card {
      transition: all 0.3s ease;
      border-left: 4px solid;
    }
    .dashboard-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- Sidebar Navigation -->
  <div class="flex">
    <div class="w-64 bg-gray-800 text-white min-h-screen p-4">
      <div class="flex items-center space-x-3 p-4 border-b border-gray-700">
        <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
          <i class="fas fa-user-shield"></i>
        </div>
        <div>
          <p class="font-medium"><?php echo $_SESSION['admin_username']; ?></p>
          <p class="text-xs text-gray-400">Administrator</p>
        </div>
      </div>
      
      <nav class="mt-6">
        <a href="#" class="block py-2.5 px-4 bg-gray-700 rounded-md mb-1">
          <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
        </a>
        <a href="manage_products.php" class="block py-2.5 px-4 hover:bg-gray-700 rounded-md mb-1 transition">
          <i class="fas fa-boxes mr-3"></i> Manage Products
        </a>
        <a href="orders.php" class="block py-2.5 px-4 hover:bg-gray-700 rounded-md mb-1 transition">
          <i class="fas fa-clipboard-list mr-3"></i> Current Orders
        </a>
        <a href="order_history.php" class="block py-2.5 px-4 hover:bg-gray-700 rounded-md mb-1 transition">
          <i class="fas fa-history mr-3"></i> Order History
        </a>
        <a href="customers.php" class="block py-2.5 px-4 hover:bg-gray-700 rounded-md mb-1 transition">
          <i class="fas fa-users mr-3"></i> Customer Management
        </a>
        <a href="logout.php" class="block py-2.5 px-4 text-red-400 hover:bg-gray-700 rounded-md mt-8 transition">
          <i class="fas fa-sign-out-alt mr-3"></i> Logout
        </a>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8">
      <h1 class="text-2xl font-bold text-gray-800 mb-8">Dashboard Overview</h1>
      
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="dashboard-card bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
          <div class="flex justify-between items-start">
            <div>
              <p class="text-sm font-medium text-gray-500">Total Products</p>
              <h3 class="text-2xl font-bold mt-1">245</h3>
            </div>
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
              <i class="fas fa-box-open"></i>
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-3"><span class="text-green-500">+12</span> from last month</p>
        </div>

        <div class="dashboard-card bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
          <div class="flex justify-between items-start">
            <div>
              <p class="text-sm font-medium text-gray-500">Pending Orders</p>
              <h3 class="text-2xl font-bold mt-1">18</h3>
            </div>
            <div class="p-3 rounded-full bg-green-100 text-green-600">
              <i class="fas fa-clipboard-check"></i>
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-3"><span class="text-red-500">-3</span> from yesterday</p>
        </div>

        <div class="dashboard-card bg-white p-6 rounded-lg shadow border-l-4 border-purple-500">
          <div class="flex justify-between items-start">
            <div>
              <p class="text-sm font-medium text-gray-500">Monthly Revenue</p>
              <h3 class="text-2xl font-bold mt-1">$12,489</h3>
            </div>
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
              <i class="fas fa-dollar-sign"></i>
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-3"><span class="text-green-500">+24%</span> from last month</p>
        </div>

        <div class="dashboard-card bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500">
          <div class="flex justify-between items-start">
            <div>
              <p class="text-sm font-medium text-gray-500">New Customers</p>
              <h3 class="text-2xl font-bold mt-1">32</h3>
            </div>
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
              <i class="fas fa-user-plus"></i>
            </div>
          </div>
          <p class="text-xs text-gray-500 mt-3"><span class="text-green-500">+5</span> from last week</p>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="bg-white p-6 rounded-lg shadow mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <a href="add_product.php" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-3">
              <i class="fas fa-plus"></i>
            </div>
            <span>Add New Product</span>
          </a>
          <a href="manage_inventory.php" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-3">
              <i class="fas fa-warehouse"></i>
            </div>
            <span>Manage Inventory</span>
          </a>
          <a href="process_orders.php" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-3">
              <i class="fas fa-truck"></i>
            </div>
            <span>Process Orders</span>
          </a>
          <a href="reports.php" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-3">
              <i class="fas fa-chart-bar"></i>
            </div>
            <span>View Reports</span>
          </a>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h2>
        <div class="space-y-4">
          <div class="flex items-start pb-4 border-b border-gray-100">
            <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
              <i class="fas fa-shopping-cart"></i>
            </div>
            <div>
              <p class="font-medium">New order received</p>
              <p class="text-sm text-gray-500">Order #1254 from John Doe</p>
              <p class="text-xs text-gray-400 mt-1">2 hours ago</p>
            </div>
          </div>
          <div class="flex items-start pb-4 border-b border-gray-100">
            <div class="p-2 rounded-full bg-green-100 text-green-600 mr-3">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <p class="font-medium">New customer registered</p>
              <p class="text-sm text-gray-500">Jane Smith (jane@example.com)</p>
              <p class="text-xs text-gray-400 mt-1">5 hours ago</p>
            </div>
          </div>
          <div class="flex items-start">
            <div class="p-2 rounded-full bg-yellow-100 text-yellow-600 mr-3">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
              <p class="font-medium">Low stock alert</p>
              <p class="text-sm text-gray-500">Product "Wireless Headphones" is running low</p>
              <p class="text-xs text-gray-400 mt-1">Yesterday</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>