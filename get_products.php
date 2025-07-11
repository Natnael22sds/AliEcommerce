<?php
include 'includes/config.php';

// Return JSON response
header('Content-Type: application/json');

// Fetch latest 5 active products (adjust limit as needed)
$result = $conn->query("SELECT id, name, price, description, image, stock FROM products ORDER BY id DESC LIMIT 5");

$products = [];

while ($row = $result->fetch_assoc()) {
  $products[] = [
    'id'          => $row['id'],
    'name'        => $row['name'],
    'price'       => $row['price'],
    'description' => $row['description'],
    'image_url'   => 'http://yourdomain.com/assets/images/' . $row['image'],
    'stock'       => $row['stock']
  ];
}

// Output JSON
echo json_encode($products, JSON_PRETTY_PRINT);
?>
