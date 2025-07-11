<?php
include 'includes/config.php';
include 'includes/header.php';

$result = $conn->query("SELECT * FROM products");

echo '<h1 class="text-3xl font-bold mb-6">Available Products</h1>';
echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-6">';

while ($row = $result->fetch_assoc()) {
  echo '
  <div class="bg-white p-4 rounded-lg shadow hover:scale-105 transition">
    <img src="assets/images/'.$row['image'].'" class="h-48 w-full object-cover rounded" alt="">
    <h2 class="text-xl font-semibold mt-3">'.$row['name'].'</h2>
    <p class="text-gray-600 mt-1">'.number_format($row['price'],2).' ETB</p>
    <a href="product.php?id='.$row['id'].'" class="block mt-4 bg-blue-600 text-white py-2 rounded text-center hover:bg-blue-700">View Details</a>
  </div>
  ';
}
echo '</div>';

include 'includes/footer.php';
?>
