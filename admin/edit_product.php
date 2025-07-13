<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../includes/config.php';

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: manage_products.php?error=invalid_id");
  exit;
}

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (!$product) {
  header("Location: manage_products.php?error=product_not_found");
  exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $price = (float)$_POST['price'];
  $description = trim($_POST['description']);
  $stock = (int)$_POST['stock'];
  $category = trim($_POST['category']);

  // Validate inputs
  if (empty($name) || empty($description) || empty($category)) {
    $error = "Please fill in all required fields";
  } elseif ($price <= 0) {
    $error = "Price must be greater than 0";
  } elseif ($stock < 0) {
    $error = "Stock cannot be negative";
  } else {
    // Handle image upload if new image was provided
    $image = $product['image']; // Keep current image by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
      $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
      $file_type = mime_content_type($_FILES['image']['tmp_name']);
      
      if (!in_array($file_type, $allowed_types)) {
        $error = "Only JPG, PNG, and WEBP images are allowed";
      } else {
        // Delete old image if it exists
        if (!empty($product['image']) && file_exists("../assets/images/" . $product['image'])) {
          unlink("../assets/images/" . $product['image']);
        }
        
        // Generate unique filename
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid('product_') . '.' . $ext;
        $target = "../assets/images/" . $image;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
          $error = "Failed to upload image";
          $image = $product['image']; // Revert to old image
        }
      }
    }

    if (empty($error)) {
      $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=?, stock=?, category=? WHERE id=?");
      $stmt->bind_param("sdssisi", $name, $price, $description, $image, $stock, $category, $id);
      
      if ($stmt->execute()) {
        $success = "Product updated successfully!";
        // Refresh product data
        $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
      } else {
        $error = "Error updating product: " . $conn->error;
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .file-upload {
      border: 2px dashed #d1d5db;
      transition: all 0.3s ease;
    }
    .file-upload:hover {
      border-color: #6366f1;
    }
    .file-upload.dragover {
      border-color: #6366f1;
      background-color: #f0f9ff;
    }
    .preview-image {
      max-height: 200px;
      object-fit: contain;
    }
  </style>
</head>
<body class="bg-gray-50">
  
  <div class="p-6 lg:p-8">
    <div class="flex items-center mb-6">
      <a href="manage_products.php" class="mr-4 text-gray-600 hover:text-gray-900">
        <i class="fas fa-arrow-left"></i>
      </a>
      <h1 class="text-2xl font-bold text-gray-800">Edit Product</h1>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
      <div class="flex items-center">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
          </svg>
        </div>
        <div class="ml-3">
          <p class="text-sm text-red-700"><?php echo $error; ?></p>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
      <div class="flex items-center">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
        </div>
        <div class="ml-3">
          <p class="text-sm text-green-700"><?php echo $success; ?></p>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow overflow-hidden">
      <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo htmlspecialchars($product['name']); ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          </div>

          <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (ETB) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" required 
                   value="<?php echo htmlspecialchars($product['price']); ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          </div>

          <div>
            <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity *</label>
            <input type="number" id="stock" name="stock" min="0" required 
                   value="<?php echo htmlspecialchars($product['stock']); ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          </div>

          <div>
            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
            <input type="text" id="category" name="category" required 
                   value="<?php echo htmlspecialchars($product['category'] ?? ''); ?>"
                   class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          </div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
          <textarea id="description" name="description" rows="4" required
                    class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
          
          <?php if (!empty($product['image'])): ?>
          <div class="mb-4">
            <p class="text-sm text-gray-500 mb-2">Current Image:</p>
            <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="Current Product Image" 
                 class="preview-image rounded-md border max-w-xs">
          </div>
          <?php endif; ?>
          
          <div id="file-upload-container" class="file-upload relative rounded-lg p-4 text-center cursor-pointer">
            <input type="file" id="image" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            <div id="upload-content" class="space-y-2">
              <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
              <p class="text-sm text-gray-600">Drag & drop new image or click to browse</p>
              <p class="text-xs text-gray-500">Supports JPG, PNG, WEBP (Max 5MB)</p>
            </div>
            <img id="image-preview" src="#" alt="Preview" class="preview-image hidden mx-auto mt-2">
          </div>
        </div>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
        <a href="manage_products.php" class="mr-4 inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
          Cancel
        </a>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
          <i class="fas fa-save mr-2"></i> Update Product
        </button>
      </div>
    </form>
  </div>

  <script>
    // Image preview and drag/drop functionality
    const fileUpload = document.getElementById('file-upload-container');
    const fileInput = document.getElementById('image');
    const uploadContent = document.getElementById('upload-content');
    const imagePreview = document.getElementById('image-preview');

    // Handle drag/drop events
    ['dragenter', 'dragover'].forEach(eventName => {
      fileUpload.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
      fileUpload.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
      e.preventDefault();
      e.stopPropagation();
      fileUpload.classList.add('dragover');
    }

    function unhighlight(e) {
      e.preventDefault();
      e.stopPropagation();
      fileUpload.classList.remove('dragover');
    }

    // Handle file selection
    fileInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
          imagePreview.src = event.target.result;
          imagePreview.classList.remove('hidden');
          uploadContent.classList.add('hidden');
        }
        reader.readAsDataURL(file);
      }
    });

    // Reset preview if needed
    function resetFileInput() {
      fileInput.value = '';
      imagePreview.src = '#';
      imagePreview.classList.add('hidden');
      uploadContent.classList.remove('hidden');
    }
  </script>
</body>
</html>