<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name        = $_POST['name'];
  $price       = $_POST['price'];
  $description = $_POST['description'];
  $stock       = $_POST['stock'];
  $category    = $_POST['category'];

  // Multiple image upload
  $imageNames = [];

  foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
    $originalName = basename($_FILES['images']['name'][$key]);

    // Optional: avoid name collisions
    $uniqueName = time() . '_' . $originalName;
    $targetPath = "../assets/images/" . $uniqueName;

    if (move_uploaded_file($_FILES['images']['tmp_name'][$key], $targetPath)) {
      $imageNames[] = $uniqueName;
    }
  }

  $allImages = implode(",", $imageNames); // comma-separated string

  $stmt = $conn->prepare("INSERT INTO products (name, price, description, image, stock, category) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sdssis", $name, $price, $description, $allImages, $stock, $category);
  $stmt->execute();

  header("Location: manage_products.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <title>Add Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <h1 class="text-3xl font-bold mb-6">➕ Add New Product</h1>

  <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-lg shadow max-w-xl">
    <input type="text" name="name" placeholder="Product Name" required class="w-full p-3 border rounded" />
    <input type="number" name="price" placeholder="Price (ETB)" step="0.01" required class="w-full p-3 border rounded" />
    <textarea name="description" placeholder="Description" rows="4" required class="w-full p-3 border rounded"></textarea>
    <input type="number" name="stock" placeholder="Stock Quantity" required class="w-full p-3 border rounded" />
    <input type="text" name="category" placeholder="Category (e.g. Electronics)" required class="w-full p-3 border rounded" />
    
    <!-- Changed name to images[] and added multiple -->
    <input type="file" name="images[]" accept="image/*" multiple required class="w-full p-3 border rounded" />

    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Add Product</button>
  </form>

  <a href="manage_products.php" class="block mt-4 text-blue-600">← Back to Products</a>
</body>
</html>
