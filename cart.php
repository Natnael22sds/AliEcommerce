<?php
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

   // Success notification with auto-dismiss
echo '<div id="cart-notification" class="fixed top-4 right-4 z-50 transition-opacity duration-500">
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-lg flex items-center animate-fade-in-up" role="alert">
          <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          <p>Item added to cart successfully!</p>
        </div>
      </div>
      <script>
        setTimeout(function() {
          const notif = document.getElementById("cart-notification");
          if (notif) {
            notif.style.opacity = "0";
            setTimeout(() => notif.remove(), 500); // remove after fade-out
          }
        }, 3000);
      </script>';

  }
}
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex flex-col md:flex-row gap-8">
    <!-- Cart Items Section -->
    <div class="md:w-2/3">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Your Shopping Cart</h1>
        <span class="text-gray-500"><?php echo !empty($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?> items</span>
      </div>

      <?php if (empty($_SESSION['cart'])): ?>
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
          <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
          <p class="mt-1 text-gray-500">Start adding some amazing products to your cart!</p>
          <div class="mt-6">
            <a href="view.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
              Continue Shopping
              <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
              </svg>
            </a>
          </div>
        </div>
      <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm divide-y divide-gray-200">
          <?php 
          $total = 0;
          foreach ($_SESSION['cart'] as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
          ?>
            <div class="p-4 sm:p-6 flex flex-col sm:flex-row">
              <div class="flex-shrink-0 mb-4 sm:mb-0">
                <img src="assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-24 h-24 rounded-lg object-cover">
              </div>
              
              <div class="flex-grow sm:ml-4">
                <div class="flex justify-between">
                  <h3 class="text-lg font-medium text-gray-900"><?php echo $item['name']; ?></h3>
                  <p class="text-lg font-medium text-gray-900"><?php echo number_format($item['price'], 2); ?> ETB</p>
                </div>
                
                <div class="mt-2 flex items-center justify-between">
                  <div class="flex items-center">
                    <form action="update_cart.php" method="POST" class="flex items-center">
                      <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                      <button type="submit" name="action" value="decrease" class="text-gray-500 hover:text-gray-700 p-1 rounded-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                        </svg>
                      </button>
                      <span class="mx-2 text-gray-700"><?php echo $item['quantity']; ?></span>
                      <button type="submit" name="action" value="increase" class="text-gray-500 hover:text-gray-700 p-1 rounded-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                      </button>
                    </form>
                  </div>
                  
                  <form action="remove_item.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <button type="submit" class="text-red-500 hover:text-red-700 flex items-center text-sm">
                      <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                      Remove
                    </button>
                  </form>
                </div>
                
                <div class="mt-4 flex justify-between items-center">
                  <p class="text-sm text-gray-500">Subtotal</p>
                  <p class="text-gray-900 font-medium"><?php echo number_format($subtotal, 2); ?> ETB</p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Order Summary Section -->
    <?php if (!empty($_SESSION['cart'])): ?>
    <div class="md:w-1/3">
      <div class="bg-white rounded-xl shadow-sm p-6 sticky top-4">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h2>
        
        <div class="space-y-4">
          <div class="flex justify-between">
            <span class="text-gray-600">Subtotal</span>
            <span class="text-gray-900"><?php echo number_format($total, 2); ?> ETB</span>
          </div>
          
          <div class="flex justify-between">
            <span class="text-gray-600">Shipping</span>
            <span class="text-gray-900">Free</span>
          </div>
          
          <div class="border-t border-gray-200 pt-4 flex justify-between">
            <span class="text-base font-medium text-gray-900">Total</span>
            <span class="text-base font-medium text-gray-900"><?php echo number_format($total, 2); ?> ETB</span>
          </div>
        </div>
        
        <div class="mt-6">
          <a href="checkout.php" class="w-full flex justify-center items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Proceed to Checkout
            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
          </a>
        </div>
        
        <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
          <p>
            or <a href="view.php" class="text-indigo-600 font-medium hover:text-indigo-500">Continue Shopping<span aria-hidden="true"> &rarr;</span></a>
          </p>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</main>

<style>
  .animate-fade-in-up {
    animation: fadeInUp 0.3s ease-out forwards;
  }
  
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<?php include 'includes/footer.php'; ?>