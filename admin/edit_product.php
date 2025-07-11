<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $description = $_POST['description'];
  $stock = $_POST['stock'];

  if (!empty($_FILES['image']['name'])) {
    $image = $_FILES['image']['name'];
    $target = "../assets/images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=?, stock=? WHERE id=?");
    $stmt->bind_param("sdssii", $name, $price, $description, $image, $stock, $id);
  } else {
    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, stock=? WHERE id=?");
    $stmt->bind_param("sdsii", $name, $price, $description, $stock, $id);
  }

  $stmt->execute();
  header("Location: manage_products.php");
  exit;
}

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <h1 class="text-3xl font-bold mb-6">✏️ Edit Product</h1>

  <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-lg shadow max-w-xl">
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required class="w-full p-3 border rounded">
    <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required class="w-full p-3 border rounded">
    <textarea name="description" rows="4" required class="w-full p-3 border rounded"><?php echo $product['description']; ?></textarea>
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required class="w-full p-3 border rounded">
    <input type="file" name="image" accept="image/*" class="w-full p-3 border rounded">
    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Update Product</button>
  </form>

  <a href="manage_products.php" class="block mt-4 text-blue-600">← Back to Products</a>
</body>
</html>
