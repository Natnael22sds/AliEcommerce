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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product | Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              50: '#f0f9ff',
              100: '#e0f2fe',
              200: '#bae6fd',
              300: '#7dd3fc',
              400: '#38bdf8',
              500: '#0ea5e9',
              600: '#0284c7',
              700: '#0369a1',
              800: '#075985',
              900: '#0c4a6e',
            }
          }
        }
      }
    }
  </script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
    }
    .file-input-label:hover {
      background-color: #f8fafc;
      border-color: #cbd5e1;
    }
    .file-input-label.drag-over {
      background-color: #f0f9ff;
      border-color: #7dd3fc;
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">
  <div class="flex">
    <!-- Sidebar would be included here in a full admin panel -->
    
    <div class="flex-1 p-6 md:p-8 max-w-6xl mx-auto">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Add New Product</h1>
          <p class="text-gray-600 mt-1">Fill in the details below to add a new product to your store</p>
        </div>
        <a href="manage_products.php" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
          <i class="fas fa-arrow-left mr-2"></i>
          Back to Products
        </a>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 md:p-8">
          <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" id="name" name="name" placeholder="e.g. Premium Wireless Headphones" required 
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
              </div>
              
              <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (ETB)</label>
                <div class="relative">
                  <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">ETB</span>
                  <input type="number" id="price" name="price" step="0.01" placeholder="0.00" required 
                    class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                </div>
              </div>
              
              <div>
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
                <input type="number" id="stock" name="stock" placeholder="Available items in stock" required 
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
              </div>
              
              <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <input type="text" id="category" name="category" placeholder="e.g. Electronics, Fashion" required 
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
              </div>
            </div>
            
            <div>
              <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
              <textarea id="description" name="description" rows="4" placeholder="Detailed product description..." required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition"></textarea>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Product Images</label>
              <p class="text-sm text-gray-500 mb-3">Upload multiple high-quality images of your product</p>
              
              <label for="images" id="file-input-label" class="file-input-label flex flex-col items-center justify-center w-full p-8 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                <div class="text-center">
                  <i class="fas fa-cloud-upload-alt text-3xl text-primary-500 mb-2"></i>
                  <p class="text-sm text-gray-600">
                    <span class="font-medium text-primary-600">Click to upload</span> or drag and drop
                  </p>
                  <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG (Max 5MB each)</p>
                </div>
                <input id="images" name="images[]" type="file" accept="image/*" multiple required class="hidden" />
              </label>
              
              <div id="file-preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 hidden">
                <!-- Preview images will appear here -->
              </div>
            </div>
            
            <div class="pt-2">
              <button type="submit" class="w-full md:w-auto px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                <i class="fas fa-plus-circle mr-2"></i> Add Product
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Drag and drop file upload with preview
    const fileInput = document.getElementById('images');
    const fileInputLabel = document.getElementById('file-input-label');
    const filePreview = document.getElementById('file-preview');
    
    // Handle drag over
    ['dragenter', 'dragover'].forEach(eventName => {
      fileInputLabel.addEventListener(eventName, (e) => {
        e.preventDefault();
        fileInputLabel.classList.add('drag-over');
      });
    });
    
    // Handle drag leave
    ['dragleave', 'drop'].forEach(eventName => {
      fileInputLabel.addEventListener(eventName, (e) => {
        e.preventDefault();
        fileInputLabel.classList.remove('drag-over');
      });
    });
    
    // Handle file selection
    fileInput.addEventListener('change', (e) => {
      const files = Array.from(e.target.files);
      updateFilePreview(files);
    });
    
    // Handle drop
    fileInputLabel.addEventListener('drop', (e) => {
      e.preventDefault();
      const files = Array.from(e.dataTransfer.files);
      fileInput.files = e.dataTransfer.files;
      updateFilePreview(files);
    });
    
    // Update file preview
    function updateFilePreview(files) {
      filePreview.innerHTML = '';
      
      if (files.length > 0) {
        filePreview.classList.remove('hidden');
        
        files.forEach((file, index) => {
          if (!file.type.startsWith('image/')) return;
          
          const reader = new FileReader();
          reader.onload = (e) => {
            const previewItem = document.createElement('div');
            previewItem.className = 'relative group';
            
            previewItem.innerHTML = `
              <img src="${e.target.result}" alt="Preview" class="w-full h-32 object-cover rounded-lg">
              <button type="button" class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity" data-index="${index}">
                <i class="fas fa-times text-xs"></i>
              </button>
            `;
            
            filePreview.appendChild(previewItem);
            
            // Add remove functionality
            previewItem.querySelector('button').addEventListener('click', (e) => {
              e.stopPropagation();
              removeFile(index);
            });
          };
          reader.readAsDataURL(file);
        });
      } else {
        filePreview.classList.add('hidden');
      }
    }
    
    // Remove file from selection
    function removeFile(index) {
      const dt = new DataTransfer();
      const files = Array.from(fileInput.files);
      
      files.splice(index, 1);
      
      files.forEach(file => dt.items.add(file));
      fileInput.files = dt.files;
      
      updateFilePreview(Array.from(fileInput.files));
    }
  </script>
</body>
</html>