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

  // Image upload
  $image = $_FILES['image']['name'];
  $target = "../assets/images/" . basename($image);
  move_uploaded_file($_FILES['image']['tmp_name'], $target);

  $stmt = $conn->prepare("INSERT INTO products (name, price, description, image, stock) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sdssi", $name, $price, $description, $image, $stock);
  $stmt->execute();

  header("Location: manage_products.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <h1 class="text-3xl font-bold mb-6">➕ Add New Product</h1>

  <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-lg shadow max-w-xl">
    <input type="text" name="name" placeholder="Product Name" required class="w-full p-3 border rounded">
    <input type="number" name="price" placeholder="Price (ETB)" step="0.01" required class="w-full p-3 border rounded">
    <textarea name="description" placeholder="Description" rows="4" required class="w-full p-3 border rounded"></textarea>
    <input type="number" name="stock" placeholder="Stock Quantity" required class="w-full p-3 border rounded">
    <input type="file" name="image" accept="image/*" required class="w-full p-3 border rounded">
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Add Product</button>
  </form>

  <a href="manage_products.php" class="block mt-4 text-blue-600">← Back to Products</a>
</body>
</html>
