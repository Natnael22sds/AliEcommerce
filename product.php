<?php
include 'includes/config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
  echo '<p class="text-red-500">Product not found.</p>';
  include 'includes/footer.php';
  exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  echo '<p class="text-red-500">Product not found.</p>';
  include 'includes/footer.php';
  exit;
}

$row = $result->fetch_assoc();
?>

<div class="bg-white p-6 rounded-lg shadow max-w-2xl mx-auto">
  <img src="assets/images/<?php echo $row['image']; ?>" class="w-full h-64 object-cover rounded" alt="">
  <h1 class="text-3xl font-bold mt-4"><?php echo $row['name']; ?></h1>
  <p class="text-gray-600 mt-2 text-lg"><?php echo number_format($row['price'],2); ?> ETB</p>
  <p class="text-gray-700 mt-4"><?php echo $row['description']; ?></p>

  <form action="cart.php" method="POST" class="mt-6 space-y-4">
    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

    <div>
      <label class="block mb-2 text-gray-600">Quantity</label>
      <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>" required class="w-24 px-3 py-2 border rounded">
    </div>

    <button type="submit" name="add_to_cart"
      class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
      🛒 Add to Cart
    </button>
  </form>

  <a href="index.php" class="inline-block mt-6 text-blue-600 hover:underline">← Back to Shop</a>
</div>

<?php include 'includes/footer.php'; ?>
