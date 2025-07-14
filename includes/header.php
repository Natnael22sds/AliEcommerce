<?php
session_start();
if (!isset($_SESSION['customer_logged_in'])) {
  header("Location: login.php");
  exit;
}

require 'config.php';

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ethio Imports</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .gradient-text {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    .cart-badge {
      top: -8px;
      right: -8px;
    }
    .nav-link {
      position: relative;
    }
    .nav-link:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -2px;
      left: 0;
      background-color: #4f46e5;
      transition: width 0.3s ease;
    }
    .nav-link:hover:after {
      width: 100%;
    }
    .mobile-menu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-out;
    }
    .mobile-menu.open {
      max-height: 500px;
      transition: max-height 0.5s ease-in;
    }
  </style>
</head>
<body class="bg-gray-50">

<!-- Modern Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-16">
      <!-- Logo -->
      <a href="index.php" class="flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
        </svg>
        <span class="ml-2 text-xl sm:text-2xl font-bold gradient-text">ET commerce</span>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center space-x-6 lg:space-x-8">
        <?php if (isset($_SESSION['customer_logged_in'])): ?>
          <a href="my_orders.php" class="nav-link text-gray-700 hover:text-indigo-600 transition text-sm lg:text-base">
            <i class="fas fa-box-open mr-1"></i> My Orders
          </a>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700 text-sm lg:text-base">
              <i class="fas fa-user-circle mr-1"></i> <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
            </span>
            <a href="logout.php" class="nav-link text-red-500 hover:text-red-700 transition text-sm lg:text-base">
              <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
          </div>
        <?php else: ?>
          <a href="login.php" class="nav-link text-gray-700 hover:text-indigo-600 transition text-sm lg:text-base">
            <i class="fas fa-sign-in-alt mr-1"></i> Login
          </a>
          <a href="register.php" class="nav-link text-gray-700 hover:text-indigo-600 transition text-sm lg:text-base">
            <i class="fas fa-user-plus mr-1"></i> Register
          </a>
        <?php endif; ?>

        <!-- Cart with badge -->
        <a href="cart.php" class="relative text-gray-700 hover:text-indigo-600 transition ml-2">
          <i class="fas fa-shopping-cart text-xl"></i>
          <span class="cart-badge absolute inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-white bg-red-500 rounded-full">
            <?php echo $cart_count; ?>
          </span>

        </a>
      </nav>

      <!-- Mobile menu button and cart -->
      <div class="flex items-center md:hidden space-x-4">
        <a href="cart.php" class="relative text-gray-700">
          <i class="fas fa-shopping-cart text-xl"></i>
          <span class="cart-badge absolute inline-flex items-center justify-center w-5 h-5 text-xs font-bold leading-none text-white bg-red-500 rounded-full">
            3
          </span>
        </a>
        <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
          <i class="fas fa-bars text-2xl"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="mobile-menu bg-white shadow-lg md:hidden">
    <div class="container mx-auto px-4 py-2 space-y-3">
      <?php if (isset($_SESSION['customer_logged_in'])): ?>
        <a href="my_orders.php" class="block py-2 px-2 text-gray-700 hover:bg-gray-100 rounded transition">
          <i class="fas fa-box-open mr-3 w-5 text-center"></i> My Orders
        </a>
        <div class="border-t border-gray-200 pt-2">
          <div class="flex items-center py-2 px-2 text-gray-700">
            <i class="fas fa-user-circle mr-3 w-5 text-center"></i>
            <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
          </div>
          <a href="logout.php" class="block py-2 px-2 text-red-500 hover:bg-red-50 rounded transition">
            <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i> Logout
          </a>
        </div>
      <?php else: ?>
        <a href="login.php" class="block py-2 px-2 text-gray-700 hover:bg-gray-100 rounded transition">
          <i class="fas fa-sign-in-alt mr-3 w-5 text-center"></i> Login
        </a>
        <a href="register.php" class="block py-2 px-2 text-gray-700 hover:bg-gray-100 rounded transition">
          <i class="fas fa-user-plus mr-3 w-5 text-center"></i> Register
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>

<script>
  // Toggle mobile menu with smooth animation
  const mobileMenuButton = document.getElementById('mobile-menu-button');
  const mobileMenu = document.getElementById('mobile-menu');

  mobileMenuButton.addEventListener('click', function(event) {
  event.stopPropagation();  // <-- prevent it from bubbling up to the document
  mobileMenu.classList.toggle('open');

  // Toggle hamburger icon
  const icon = mobileMenuButton.querySelector('i');
  if (mobileMenu.classList.contains('open')) {
    icon.classList.remove('fa-bars');
    icon.classList.add('fa-times');
  } else {
    icon.classList.remove('fa-times');
    icon.classList.add('fa-bars');
  }
});


  // Close menu when clicking outside
  document.addEventListener('click', function(event) {
    if (!mobileMenu.contains(event.target) && event.target !== mobileMenuButton) {
      mobileMenu.classList.remove('open');
      const icon = mobileMenuButton.querySelector('i');
      icon.classList.remove('fa-times');
      icon.classList.add('fa-bars');
    }
  });
</script>
