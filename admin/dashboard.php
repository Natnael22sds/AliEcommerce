<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <h1 class="text-3xl font-bold mb-6">📊 Welcome <?php echo $_SESSION['admin_username']; ?></h1>
  <a href="manage_products.php" class="block mb-3 bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 w-fit">📦 Manage Products</a>
  <a href="orders.php" class="block mb-3 bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 w-fit">📋 View Orders</a>
  <a href="logout.php" class="block bg-red-600 text-white px-6 py-3 rounded hover:bg-red-700 w-fit">🚪 Logout</a>
</body>
</html>
