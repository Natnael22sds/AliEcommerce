<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ethio Imports</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow p-4 flex justify-between items-center">
  <?php if (isset($_SESSION['customer_logged_in'])): ?>
  <span class="text-gray-700">Hello, <?php echo $_SESSION['customer_name']; ?></span>
  <a href="logout.php" class="ml-4 text-red-600 hover:underline">Logout</a>
<?php else: ?>
  <a href="login.php" class="text-blue-600 hover:underline mr-3">Login</a>
  <a href="register.php" class="text-blue-600 hover:underline">Register</a>
<?php endif; ?>

<?php if (isset($_SESSION['customer_logged_in'])): ?>
  <a href="my_orders.php" class="text-blue-600 hover:underline mr-3">My Orders</a>
  <span class="text-gray-700">Hello, <?php echo $_SESSION['customer_name']; ?></span>
  <a href="logout.php" class="ml-4 text-red-600 hover:underline">Logout</a>
<?php else: ?>
  <a href="login.php" class="text-blue-600 hover:underline mr-3">Login</a>
  <a href="register.php" class="text-blue-600 hover:underline">Register</a>
<?php endif; ?>


  <a href="index.php" class="text-2xl font-bold text-blue-600">Ethio Imports</a>
  <div>
    <a href="cart.php" class="text-gray-700 hover:text-blue-600">🛒 Cart</a>
  </div>
</nav>

<div class="container mx-auto p-4">
