<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

// Add item to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $product_id = (int)$_POST['product_id'];
  $quantity = (int)$_POST['quantity'];

  // Fetch product details
  $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();

    $item = [
      'id'       => $product['id'],
      'name'     => $product['name'],
      'price'    => $product['price'],
      'image'    => $product['image'],
      'quantity' => $quantity
    ];

    $_SESSION['cart'][$product_id] = $item;

    echo '<p class="text-green-600">✔️ Added to cart!</p>';
  }
}

// Display cart
echo '<h1 class="text-3xl font-bold mb-6">🛒 Your Cart</h1>';

if (empty($_SESSION['cart'])) {
  echo '<p class="text-gray-600">Your cart is empty.</p>';
} else {
  echo '<div class="space-y-4">';

  $total = 0;
  foreach ($_SESSION['cart'] as $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;

    echo '
    <div class="flex items-center bg-white p-4 rounded-lg shadow">
      <img src="assets/images/'.$item['image'].'" class="w-24 h-24 object-cover rounded mr-4">
      <div class="flex-1">
        <h2 class="text-xl font-semibold">'.$item['name'].'</h2>
        <p class="text-gray-600">'.number_format($item['price'],2).' ETB × '.$item['quantity'].'</p>
        <p class="text-gray-700 font-semibold mt-1">Subtotal: '.number_format($subtotal,2).' ETB</p>
      </div>
      <form action="remove_item.php" method="POST">
        <input type="hidden" name="product_id" value="'.$item['id'].'">
        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">❌ Remove</button>
      </form>
    </div>';
  }

  echo '
  <div class="mt-6 text-xl font-bold">Total: '.number_format($total,2).' ETB</div>
  <a href="checkout.php" class="mt-4 inline-block bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">Proceed to Checkout</a>
  </div>';
}

include 'includes/footer.php';
?>
