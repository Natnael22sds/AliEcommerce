<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

echo '<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">';

echo '<h1 class="text-3xl font-bold mb-6">📦 Manage Products</h1>';
echo '<a href="add_product.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mb-4 inline-block">➕ Add New Product</a>';

echo '<div class="overflow-x-auto">
<table class="w-full table-auto bg-white shadow rounded-lg">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3 text-left">Image</th>
      <th class="p-3 text-left">Name</th>
      <th class="p-3">Price</th>
      <th class="p-3">Stock</th>
      <th class="p-3">Action</th>
    </tr>
  </thead>
  <tbody>';

while ($row = $result->fetch_assoc()) {
  echo '
  <tr class="border-b">
    <td class="p-3"><img src="../assets/images/'.$row['image'].'" class="w-16 h-16 object-cover rounded"></td>
    <td class="p-3">'.$row['name'].'</td>
    <td class="p-3 text-center">'.number_format($row['price'],2).'</td>
    <td class="p-3 text-center">'.$row['stock'].'</td>
    <td class="p-3 text-center">
      <a href="edit_product.php?id='.$row['id'].'" class="text-blue-600 hover:underline">Edit</a> |
      <a href="delete_product.php?id='.$row['id'].'" class="text-red-600 hover:underline" onclick="return confirm(\'Are you sure?\')">Delete</a>
    </td>
  </tr>';
}

echo '</tbody></table></div>';
echo '</body></html>';
?>
