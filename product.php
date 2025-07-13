<?php
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
  echo '<div class="container mx-auto px-4 py-8">
          <div class="bg-white rounded-lg shadow p-6 max-w-md mx-auto text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h2 class="text-xl font-bold text-gray-800 mt-4">Product Not Found</h2>
            <p class="text-gray-600 mt-2">The requested product could not be found.</p>
            <a href="view.php" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Browse Products</a>
          </div>
        </div>';
  include 'includes/footer.php';
  exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  echo '<div class="container mx-auto px-4 py-8">
          <div class="bg-white rounded-lg shadow p-6 max-w-md mx-auto text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h2 class="text-xl font-bold text-gray-800 mt-4">Product Not Found</h2>
            <p class="text-gray-600 mt-2">The requested product could not be found.</p>
            <a href="view.php" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Browse Products</a>
          </div>
        </div>';
  include 'includes/footer.php';
  exit;
}

$product = $result->fetch_assoc();
?>

<main class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
  <div class="max-w-6xl mx-auto">
    <!-- Breadcrumb Navigation -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <a href="view.php" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
            Home
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
            <a href="view.php" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 md:ml-2">Shop</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2"><?php echo htmlspecialchars($product['name']); ?></span>
          </div>
        </li>
      </ol>
    </nav>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <div class="md:flex">
        <!-- Product Image Gallery -->
        <div class="md:w-1/2 p-6">
          <?php
          $images = !empty($product['image']) ? explode(',', $product['image']) : ['default-product.jpg'];
          ?>
          <!-- Main Image Gallery -->
          <div class="relative rounded-lg overflow-hidden bg-gray-100 h-96">
            <img id="main-product-image"
                 src="assets/images/<?php echo htmlspecialchars(trim($images[0])); ?>"
                 class="absolute h-full w-full object-contain transition duration-300 hover:scale-105"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
          </div>

          <!-- Thumbnails -->
          <div class="flex mt-4 space-x-2">
            <?php foreach ($images as $img): ?>
              <?php $img = trim($img); ?>
              <img src="assets/images/<?php echo htmlspecialchars($img); ?>"
                   class="w-16 h-16 rounded border border-gray-200 bg-gray-100 object-cover cursor-pointer hover:ring-2 hover:ring-indigo-500 thumbnail-image"
                   data-image="assets/images/<?php echo htmlspecialchars($img); ?>"
                   alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Product Details -->
        <div class="md:w-1/2 p-6">
          <div class="flex justify-between items-start">
            <div>
              <span class="inline-block px-2 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 rounded-full mb-2">
                <?php echo ucfirst(htmlspecialchars($product['category'])); ?>
              </span>
              <h1 class="text-2xl md:text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($product['name']); ?></h1>
            </div>
            <button class="p-2 text-gray-400 hover:text-red-500">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </button>
          </div>

          <div class="mt-4 flex items-center">
            <div class="flex text-yellow-400">
              <?php for ($i = 0; $i < 5; $i++): ?>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              <?php endfor; ?>
            </div>
            <span class="text-gray-500 text-sm ml-2">(24 reviews)</span>
          </div>

          <div class="mt-6">
            <span class="text-3xl font-bold text-gray-900"><?php echo number_format($product['price'], 2); ?> ETB</span>
            <?php if ($product['stock'] > 0): ?>
              <span class="ml-2 text-sm text-green-600">In Stock (<?php echo $product['stock']; ?> available)</span>
            <?php else: ?>
              <span class="ml-2 text-sm text-red-600">Out of Stock</span>
            <?php endif; ?>
          </div>

          <div class="mt-6">
            <h3 class="text-sm font-medium text-gray-900">Description</h3>
            <div class="mt-2 text-gray-600">
              <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
          </div>

          <form action="cart.php" method="POST" class="mt-8">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <div class="mt-4">
              <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
              <div class="flex items-center">
                <button type="button" class="quantity-btn p-2 border rounded-l bg-gray-100 hover:bg-gray-200">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                  </svg>
                </button>
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                       class="w-16 px-3 py-2 border-t border-b text-center" required>
                <button type="button" class="quantity-btn p-2 border rounded-r bg-gray-100 hover:bg-gray-200">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </div>
            </div>

            <div class="mt-6 flex space-x-4">
              <button type="submit" name="add_to_cart" 
                      class="flex-1 bg-indigo-600 text-white py-3 px-6 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Add to Cart
              </button>
              <button type="button" 
                      class="flex-1 bg-gray-100 text-gray-800 py-3 px-6 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Buy Now
              </button>
            </div>
          </form>

          <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-medium text-gray-900">Product Details</h3>
            <div class="mt-4">
              <ul class="text-sm text-gray-600 space-y-2">
                <li class="flex">
                  <span class="w-24 text-gray-500">Category</span>
                  <span><?php echo ucfirst(htmlspecialchars($product['category'])); ?></span>
                </li>
                <li class="flex">
                  <span class="w-24 text-gray-500">Weight</span>
                  <span>0.5 kg</span>
                </li>
                <li class="flex">
                  <span class="w-24 text-gray-500">Dimensions</span>
                  <span>10 × 10 × 5 cm</span>
                </li>
                <li class="flex">
                  <span class="w-24 text-gray-500">SKU</span>
                  <span>ETH<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <div class="mt-12">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">You May Also Like</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $related_query = $conn->query("SELECT * FROM products WHERE category = '".$conn->real_escape_string($product['category'])."' AND id != ".$product['id']." LIMIT 4");
        while ($related = $related_query->fetch_assoc()):
        ?>
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
          <a href="product.php?id=<?php echo $related['id']; ?>" class="block">
            <div class="h-48 bg-gray-100 flex items-center justify-center p-4">
              <img src="assets/images/<?php echo htmlspecialchars(explode(',', $related['image'])[0]); ?>" 
                   alt="<?php echo htmlspecialchars($related['name']); ?>" 
                   class="max-h-full max-w-full object-contain">
            </div>
            <div class="p-4">
              <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($related['name']); ?></h3>
              <p class="mt-1 text-lg font-semibold text-indigo-600"><?php echo number_format($related['price'], 2); ?> ETB</p>
            </div>
          </a>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</main>

<script>
  // Quantity buttons functionality
  document.querySelectorAll('.quantity-btn').forEach(button => {
    button.addEventListener('click', function() {
      const input = this.parentNode.querySelector('input[type=number]');
      let value = parseInt(input.value);
      
      if (this.textContent.includes('-') && value > 1) {
        input.value = value - 1;
      } else if (this.textContent.includes('+') && value < parseInt(input.max)) {
        input.value = value + 1;
      }
    });
  });

  // Thumbnail click to change main product image
  document.querySelectorAll('.thumbnail-image').forEach(thumbnail => {
    thumbnail.addEventListener('click', function() {
      const mainImage = document.getElementById('main-product-image');
      mainImage.src = this.getAttribute('data-image');
      
      // Add active state to clicked thumbnail
      document.querySelectorAll('.thumbnail-image').forEach(img => {
        img.classList.remove('ring-2', 'ring-indigo-500');
      });
      this.classList.add('ring-2', 'ring-indigo-500');
    });
  });
</script>

<?php include 'includes/footer.php'; ?>