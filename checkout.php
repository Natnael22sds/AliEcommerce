<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

if (empty($_SESSION['cart'])) {
  echo '<p class="text-gray-600">Your cart is empty. <a href="index.php" class="text-blue-600">Go shop now</a></p>';
  include 'includes/footer.php';
  exit;
}
?>

<h1 class="text-3xl font-bold mb-6">📝 Checkout</h1>

<form action="place_order.php" method="POST" class="space-y-4 bg-white p-6 rounded-lg shadow max-w-lg mx-auto">

  <label class="block">
    <span class="text-gray-700">Full Name</span>
    <input type="text" name="customer_name" required class="w-full mt-1 p-3 border rounded">
  </label>

  <label class="block">
    <span class="text-gray-700">Phone Number</span>
    <input type="text" name="phone" required class="w-full mt-1 p-3 border rounded">
  </label>

  <label class="block">
    <span class="text-gray-700">Delivery Address</span>
    <textarea name="address" rows="3" required class="w-full mt-1 p-3 border rounded"></textarea>
  </label>

  <label class="block">
    <span class="text-gray-700">Payment Method</span>
    <select name="payment_method" class="w-full mt-1 p-3 border rounded" required>
      <option value="Cash on Delivery">Cash on Delivery</option>
      <option value="Telebirr">Telebirr</option>
      <option value="CBE Birr">CBE Birr</option>
    </select>
  </label>

  <button type="submit" class="bg-green-600 text-white w-full py-3 rounded hover:bg-green-700">✅ Place Order</button>

</form>

<?php include 'includes/footer.php'; ?>
