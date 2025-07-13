<?php
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

// Fetch categories for the dropdown
$categories_result = $conn->query("SELECT DISTINCT category FROM products");

// Check if a category is selected
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch products based on selection
if (!empty($selected_category)) {
  $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
  $stmt->bind_param("s", $selected_category);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query("SELECT * FROM products");
}
?>

<main class="container mx-auto px-4 py-12 sm:px-6 lg:px-8">
  <!-- Hero Section -->
  <div class="text-center mb-16">
    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Discover Our Collection</h1>
    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Curated selection of premium products at unbeatable prices</p>
  </div>

  <!-- Filter Section -->
  <div class="bg-white rounded-xl shadow-sm p-6 mb-12">
    <div class="flex flex-col md:flex-row justify-between items-center">
      <div class="w-full md:w-auto mb-4 md:mb-0">
        <form method="GET" action="" class="flex flex-col sm:flex-row items-center gap-4">
          <div class="relative w-full sm:w-64">
            <label class="sr-only">Filter by category</label>
            <div class="relative">
              <select name="category" onchange="this.form.submit()" 
                      class="appearance-none w-full pl-4 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white text-gray-700">
                <option value="">All Categories</option>
                <?php while($cat = $categories_result->fetch_assoc()): ?>
                  <option value="<?php echo $cat['category']; ?>" <?php if($selected_category == $cat['category']) echo 'selected'; ?>>
                    <?php echo ucfirst($cat['category']); ?>
                  </option>
                <?php endwhile; ?>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
          </div>
          
          <?php if(!empty($selected_category)): ?>
            <a href="view.php" class="flex items-center text-indigo-600 hover:text-indigo-800 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
              </svg>
              Reset filters
            </a>
          <?php endif; ?>
        </form>
      </div>
      
      <div class="text-gray-500 font-medium">
        <span class="text-indigo-600"><?php echo $result->num_rows; ?></span> products found
      </div>
    </div>
  </div>

  <!-- Product Grid -->
  <?php if ($result->num_rows == 0): ?>
    <div class="text-center py-16 bg-white rounded-xl shadow-sm">
      <div class="max-w-md mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-6 text-2xl font-medium text-gray-900">No matching products</h3>
        <p class="mt-2 text-gray-500">We couldn't find any products matching your criteria.</p>
        <div class="mt-8">
          <a href="view.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Browse all products
          </a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
      
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="group bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
          <!-- Product Image -->
          <div class="relative aspect-square overflow-hidden">
                  <?php
            $images = explode(',', $row['image']);
            $first_image = trim($images[0]);
          ?>
          <img src="assets/images/<?php echo htmlspecialchars($first_image); ?>" 
              class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-105" 
              alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <!-- Wishlist Button -->
            <button class="absolute top-4 right-4 p-2 bg-white/90 backdrop-blur-sm rounded-full shadow-sm hover:bg-white transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700 hover:text-red-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </button>
            
            <!-- Category Badge -->
            <div class="absolute bottom-4 left-4">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                <?php echo ucfirst($row['category']); ?>
              </span>
            </div>
          </div>
          
          <!-- Product Details -->
          <div class="p-5">
            <div class="flex justify-between items-start">
              <h3 class="text-lg font-semibold text-gray-900 line-clamp-2">
                <a href="product.php?id=<?php echo $row['id']; ?>" class="hover:text-indigo-600 transition">
                  <?php echo htmlspecialchars($row['name']); ?>
                </a>
              </h3>
              <p class="text-lg font-bold text-gray-900 ml-4 whitespace-nowrap">
                <?php echo number_format($row['price'], 2); ?> ETB
              </p>
            </div>
            
            <!-- Rating -->
            <div class="mt-3 flex items-center">
              <div class="flex">
                <?php for ($i = 0; $i < 5; $i++): ?>
                  <svg class="h-4 w-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                <?php endfor; ?>
              </div>
              <span class="text-gray-500 text-sm ml-2">(24 reviews)</span>
            </div>
            
            <!-- Add to Cart Button -->
            <div class="mt-6">
              <a href="product.php?id=<?php echo $row['id']; ?>" 
                 class="flex items-center justify-center w-full px-4 py-2.5 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-all duration-200 transform hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                View Details
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>