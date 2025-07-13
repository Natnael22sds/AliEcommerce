<?php
include 'includes/config.php';
include 'includes/header.php';

// Redirect if cart is empty or not logged in
if (!isset($_SESSION['customer_logged_in']) || empty($_SESSION['cart'])) {
  header("Location: view.php");
  exit;
}

// Fetch logged-in customer info
$customer_id = $_SESSION['customer_id'];
$stmt = $conn->prepare("SELECT name, phone FROM customers WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$stmt->bind_result($fullname, $phone);
$stmt->fetch();
$stmt->close();

// Calculate cart total
$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
  $cart_total += $item['price'] * $item['quantity'];
}
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex flex-col lg:flex-row gap-8">
    <!-- Checkout Form Section -->
    <div class="lg:w-2/3">
      <div class="mb-8">
        <div class="flex items-center mb-2">
          <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
          <span class="ml-2 bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full"><?php echo count($_SESSION['cart']); ?> items</span>
        </div>
        <div class="flex items-center text-sm text-gray-500">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
          </svg>
          <?php echo htmlspecialchars($fullname); ?>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm p-6 sm:p-8 mb-8">
        <h2 class="text-lg font-medium text-gray-900 mb-6">Contact & Delivery Information</h2>
        
        <form action="place_order.php" method="POST" class="space-y-6">
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
              <div class="relative">
                <input type="text" value="<?php echo htmlspecialchars($fullname); ?>" disabled class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
              <div class="relative">
                <input type="text" value="<?php echo htmlspecialchars($phone); ?>" disabled class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Delivery Address</label>
              <textarea id="address" name="address" rows="3" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter your full delivery address"></textarea>
            </div>
          </div>

          <div class="pt-6 border-t border-gray-200">
            <h2 class="text-lg font-medium text-gray-900 mb-6">Payment Method</h2>
            
            <div class="space-y-4">
              <div class="flex items-center">
                <input id="cash-on-delivery" name="payment_method" type="radio" value="Cash on Delivery" checked class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="cash-on-delivery" class="ml-3 block text-sm font-medium text-gray-700">
                  <span>Cash on Delivery</span>
                  <p class="text-gray-500 text-xs mt-1">Pay with cash when your order is delivered</p>
                </label>
              </div>

              <div class="flex items-center">
                <input id="telebirr" name="payment_method" type="radio" value="Telebirr" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="telebirr" class="ml-3 block text-sm font-medium text-gray-700">
                  <span>Telebirr</span>
                  <p class="text-gray-500 text-xs mt-1">Pay using Telebirr mobile payment</p>
                </label>
              </div>

              <div class="flex items-center">
                <input id="cbe-birr" name="payment_method" type="radio" value="CBE Birr" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="cbe-birr" class="ml-3 block text-sm font-medium text-gray-700">
                  <span>CBE Birr</span>
                  <p class="text-gray-500 text-xs mt-1">Pay using CBE Birr mobile banking</p>
                </label>
              </div>
            </div>
          </div>

          <div class="pt-6 border-t border-gray-200">
            <button type="submit" class="w-full flex justify-center items-center px-6 py-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
              Place Order
              <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Order Summary Section -->
    <div class="lg:w-1/3">
      <div class="bg-white rounded-xl shadow-sm p-6 sticky top-4">
        <h2 class="text-lg font-medium text-gray-900 mb-6">Order Summary</h2>
        
        <div class="space-y-4">
          <?php foreach ($_SESSION['cart'] as $item): ?>
            <div class="flex items-start">
              <div class="flex-shrink-0 h-16 w-16 rounded-md overflow-hidden">
                <img src="assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="h-full w-full object-cover">
              </div>
              <div class="ml-4 flex-1">
                <div class="flex items-center justify-between text-base font-medium text-gray-900">
                  <h3><?php echo $item['name']; ?></h3>
                  <p><?php echo number_format($item['price'], 2); ?> ETB</p>
                </div>
                <p class="mt-1 text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="border-t border-gray-200 mt-6 pt-6 space-y-3">
          <div class="flex justify-between text-base font-medium text-gray-900">
            <p>Subtotal</p>
            <p><?php echo number_format($cart_total, 2); ?> ETB</p>
          </div>
          <div class="flex justify-between text-base font-medium text-gray-900">
            <p>Delivery Fee</p>
            <p>Free</p>
          </div>
        </div>

        <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between text-lg font-bold text-gray-900">
          <p>Total</p>
          <p><?php echo number_format($cart_total, 2); ?> ETB</p>
        </div>

        <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
          <p>
            Need to make changes? <a href="cart.php" class="text-indigo-600 font-medium hover:text-indigo-500">Edit Cart</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>