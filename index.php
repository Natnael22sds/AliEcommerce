<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ET Commerce - Premium Products in Ethiopia</title>
  <meta name="description" content="Shop premium products delivered to Ethiopia with fast shipping and easy payment options including Telebirr and CBE Birr">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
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
          },
          fontFamily: {
            sans: ['Poppins', 'sans-serif'],
          },
        }
      }
    }
  </script>
  <style>
    .gradient-bg {
      background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    }
    .product-card:hover .product-image {
      transform: scale(1.05);
    }
    .testimonial-card {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
    }
    .mobile-menu {
      transform: translateX(100%);
      transition: transform 0.3s ease-in-out;
    }
    .mobile-menu.active {
      transform: translateX(0);
    }
    .animate-float {
      animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

  <!-- Mobile Menu -->
  <div class="mobile-menu fixed inset-y-0 right-0 w-64 bg-white shadow-lg z-50 p-6 overflow-y-auto">
    <button id="mobile-menu-close" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
      <i class="fas fa-times text-xl"></i>
    </button>
    <div class="mt-8 space-y-6">
      <a href="#services" class="block text-gray-700 hover:text-indigo-600 transition font-medium py-2 border-b border-gray-100">Services</a>
      <a href="#products" class="block text-gray-700 hover:text-indigo-600 transition font-medium py-2 border-b border-gray-100">Products</a>
      <a href="#order" class="block text-gray-700 hover:text-indigo-600 transition font-medium py-2 border-b border-gray-100">How to Order</a>
      <a href="#contact" class="block text-gray-700 hover:text-indigo-600 transition font-medium py-2 border-b border-gray-100">Contact</a>
      <a href="view.php" class="block mt-6 w-full text-center bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition shadow-md">
        Shop Now <i class="fas fa-arrow-right ml-2"></i>
      </a>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="bg-white shadow-sm sticky top-0 z-40">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center">
          <a href="#" class="text-2xl font-bold text-indigo-600 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-2" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
            </svg>
            ET commerce
          </a>
        </div>
        
        <div class="hidden md:flex items-center space-x-8">
          <a href="#services" class="text-gray-700 hover:text-indigo-600 transition font-medium">Services</a>
          <a href="#products" class="text-gray-700 hover:text-indigo-600 transition font-medium">Products</a>
          <a href="#order" class="text-gray-700 hover:text-indigo-600 transition font-medium">How to Order</a>
          <a href="#contact" class="text-gray-700 hover:text-indigo-600 transition font-medium">Contact</a>
        </div>
        
        <div class="flex items-center space-x-4">
          <a href="#" class="p-2 text-gray-700 hover:text-indigo-600 transition">
            <i class="fas fa-search text-lg"></i>
          </a>
          <a href="#" class="p-2 text-gray-700 hover:text-indigo-600 transition relative">
            <i class="fas fa-shopping-cart text-lg"></i>
            <span class="absolute -top-1 -right-1 bg-indigo-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
          </a>
          <a href="view.php" class="hidden md:inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Shop Now
          </a>
          <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-gray-900 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="gradient-bg text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
      <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
        <div class="order-2 md:order-1">
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
            Premium products with <span class="text-indigo-200">affordable prices</span>
          </h1>
          <p class="text-xl text-indigo-100 mb-8">Direct from China to your doorstep in Ethiopia with secure local payments</p>
          
          <div class="flex flex-col sm:flex-row gap-4">
            <a href="view.php" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10 transition transform hover:-translate-y-1 shadow-lg">
              Buy now <i class="fas fa-shopping-bag ml-2"></i>
            </a>
            <a href="#products" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-700 bg-opacity-80 hover:bg-opacity-90 md:py-4 md:text-lg md:px-10 transition transform hover:-translate-y-1 shadow-lg">
              View Collection <i class="fas fa-chevron-down ml-2"></i>
            </a>
          </div>
          
          <div class="mt-8 flex flex-wrap items-center gap-4">
            <div class="flex items-center">
              <div class="flex -space-x-2">
                <img class="h-8 w-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                <img class="h-8 w-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                <img class="h-8 w-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/women/68.jpg" alt="">
              </div>
              <span class="ml-3 text-sm text-indigo-100">Join 5,000+ happy customers</span>
            </div>
          </div>
        </div>
        
        <div class="relative order-1 md:order-2">
          <div class="relative rounded-xl overflow-hidden shadow-2xl transform rotate-1 animate-float">
            <img src="assets/images/frontPic.png" alt="Premium products collection" class="w-full h-auto object-cover">
            <div class="absolute inset-0 bg-indigo-600 opacity-20"></div>
          </div>
          <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-lg shadow-lg hidden md:block">
            <div class="flex items-center">
              <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
                <i class="fas fa-gem text-xl"></i>
              </div>
              <div class="ml-3">
                <p class="font-bold text-gray-900">Premium Quality</p>
                <p class="text-sm text-gray-500">Authentic Products</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust Badges -->
  <div class="bg-white py-8 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 text-center">
        <div class="flex flex-col items-center p-4 hover:bg-gray-50 rounded-lg transition">
          <div class="text-indigo-600 text-3xl mb-2">
            <i class="fas fa-shield-alt"></i>
          </div>
          <p class="font-medium text-gray-900">Secure Payments</p>
          <p class="text-gray-500 text-sm mt-1">Telebirr & CBE Birr</p>
        </div>
        <div class="flex flex-col items-center p-4 hover:bg-gray-50 rounded-lg transition">
          <div class="text-indigo-600 text-3xl mb-2">
            <i class="fas fa-headset"></i>
          </div>
          <p class="font-medium text-gray-900">24/7 Support</p>
          <p class="text-gray-500 text-sm mt-1">WhatsApp & Telegram</p>
        </div>
        <div class="flex flex-col items-center p-4 hover:bg-gray-50 rounded-lg transition">
          <div class="text-indigo-600 text-3xl mb-2">
            <i class="fas fa-undo"></i>
          </div>
          <p class="font-medium text-gray-900">Easy Returns</p>
          <p class="text-gray-500 text-sm mt-1">14-day guarantee</p>
        </div>
        <div class="flex flex-col items-center p-4 hover:bg-gray-50 rounded-lg transition">
          <div class="text-indigo-600 text-3xl mb-2">
            <i class="fas fa-check-circle"></i>
          </div>
          <p class="font-medium text-gray-900">Quality Guaranteed</p>
          <p class="text-gray-500 text-sm mt-1">Authentic products</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Services -->
  <section id="services" class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Why Choose Us</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">The Best Way to Shop Products</h2>
        <p class="text-lg text-gray-600">We've simplified the process of importing premium products from China so you can shop with confidence.</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
        <div class="bg-gray-50 p-6 md:p-8 rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-100">
          <div class="w-12 h-12 md:w-14 md:h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 mb-4 md:mb-6">
            <i class="fas fa-gem text-xl md:text-2xl"></i>
          </div>
          <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Authentic Products</h3>
          <p class="text-gray-600">Direct from China's top manufacturers with quality certification and warranty protection.</p>
        </div>
        
        <div class="bg-gray-50 p-6 md:p-8 rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-100">
          <div class="w-12 h-12 md:w-14 md:h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 mb-4 md:mb-6">
            <i class="fas fa-money-bill-wave text-xl md:text-2xl"></i>
          </div>
          <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Local Payments</h3>
          <p class="text-gray-600">Pay with Telebirr, CBE Birr, or cash on delivery - no international cards needed.</p>
        </div>
        
        <div class="bg-gray-50 p-6 md:p-8 rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-100">
          <div class="w-12 h-12 md:w-14 md:h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 mb-4 md:mb-6">
            <i class="fas fa-truck-fast text-xl md:text-2xl"></i>
          </div>
          <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Fast Shipping</h3>
          <p class="text-gray-600">Average delivery in 1-2 days to major cities, 3-5 days to other regions.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Products -->
  <section id="products" class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Trending Now</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Featured Collection</h2>
        <p class="text-lg text-gray-600">Our customers' favorite products this week</p>
      </div>
      
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Product 1 -->
        <div class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
          <div class="relative overflow-hidden h-60">
            <img src="assets/images/magnetic.png" alt="Magnetic Eyelash" class="product-image w-full h-full object-cover transition duration-500">
            <div class="absolute top-3 right-3">
              <button class="w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-gray-700 hover:text-indigo-600 transition">
                <i class="far fa-heart"></i>
              </button>
            </div>
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
              <span class="inline-block px-2 py-1 text-xs font-medium rounded bg-indigo-600 text-white">Bestseller</span>
            </div>
          </div>
          <div class="p-5">
            <div class="flex items-center mb-2">
              <div class="flex text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
              <span class="text-gray-500 text-xs ml-2">(128 reviews)</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-1">Magnetic Eyelash</h3>
            <p class="text-gray-500 text-sm mb-3">Elegant eyelash for women</p>
            <div class="flex items-center justify-between">
              <span class="font-bold text-gray-900">600 ETB</span>
              <button class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition group-hover:scale-110">
                <i class="fas fa-shopping-cart"></i>
              </button>
            </div>
          </div>
        </div>
        
        <!-- Product 2 -->
        <div class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
          <div class="relative overflow-hidden h-60">
            <img src="https://images.unsplash.com/photo-1602173574767-37ac01994b2a?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Golden Bracelets" class="product-image w-full h-full object-cover transition duration-500">
            <div class="absolute top-3 right-3">
              <button class="w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-gray-700 hover:text-indigo-600 transition">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="p-5">
            <div class="flex items-center mb-2">
              <div class="flex text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
              <span class="text-gray-500 text-xs ml-2">(96 reviews)</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-1">Golden Bracelets</h3>
            <p class="text-gray-500 text-sm mb-3">With no fading</p>
            <div class="flex items-center justify-between">
              <span class="font-bold text-gray-900">230 ETB</span>
              <button class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition group-hover:scale-110">
                <i class="fas fa-shopping-cart"></i>
              </button>
            </div>
          </div>
        </div>
        
        <!-- Product 3 -->
        <div class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
          <div class="relative overflow-hidden h-60">
            <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Rings Collection" class="product-image w-full h-full object-cover transition duration-500">
            <div class="absolute top-3 right-3">
              <button class="w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-gray-700 hover:text-indigo-600 transition">
                <i class="far fa-heart"></i>
              </button>
            </div>
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
              <span class="inline-block px-2 py-1 text-xs font-medium rounded bg-red-500 text-white">-20%</span>
            </div>
          </div>
          <div class="p-5">
            <div class="flex items-center mb-2">
              <div class="flex text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <span class="text-gray-500 text-xs ml-2">(215 reviews)</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-1">Rings Collection</h3>
            <p class="text-gray-500 text-sm mb-3">Beautiful rings for every occasion</p>
            <div class="flex items-center justify-between">
              <div>
                <span class="font-bold text-gray-900">960 ETB</span>
                <span class="text-gray-500 text-xs line-through ml-2">1,200 ETB</span>
              </div>
              <button class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition group-hover:scale-110">
                <i class="fas fa-shopping-cart"></i>
              </button>
            </div>
          </div>
        </div>
        
        <!-- Product 4 -->
        <div class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
          <div class="relative overflow-hidden h-60">
            <img src="assets/images/bottle.png" alt="Aromatherapy Humidifier" class="product-image w-full h-full object-cover transition duration-500">
            <div class="absolute top-3 right-3">
              <button class="w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-gray-700 hover:text-indigo-600 transition">
                <i class="far fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="p-5">
            <div class="flex items-center mb-2">
              <div class="flex text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <span class="text-gray-500 text-xs ml-2">(342 reviews)</span>
            </div>
            <h3 class="font-bold text-gray-900 mb-1">Aromatherapy Humidifier</h3>
            <p class="text-gray-500 text-sm mb-3">With essential oils</p>
            <div class="flex items-center justify-between">
              <span class="font-bold text-gray-900">1,750 ETB</span>
              <button class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition group-hover:scale-110">
                <i class="fas fa-shopping-cart"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="text-center mt-12">
        <a href="view.php" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition transform hover:-translate-y-1 md:py-4 md:text-lg md:px-10">
          View All Products
          <i class="fas fa-arrow-right ml-2"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- How to Order -->
  <section id="order" class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16">
          <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Easy Steps</span>
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How to Order</h2>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">Getting your favorite products has never been easier</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
          <div class="relative">
            <div class="absolute -left-1 top-0 h-full w-0.5 bg-gray-200 md:h-0.5 md:w-full md:-top-1 md:left-0"></div>
            <div class="relative z-10 flex flex-col items-center text-center p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition">
              <div class="w-14 h-14 bg-indigo-600 rounded-full flex items-center justify-center text-white text-xl font-bold mb-4 shadow-md">1</div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Browse & Select</h3>
              <p class="text-gray-600">Choose from our collection or send us links from AliExpress.</p>
            </div>
          </div>
          
          <div class="relative">
            <div class="absolute -left-1 top-0 h-full w-0.5 bg-gray-200 md:h-0.5 md:w-full md:-top-1 md:left-0"></div>
            <div class="relative z-10 flex flex-col items-center text-center p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition">
              <div class="w-14 h-14 bg-indigo-600 rounded-full flex items-center justify-center text-white text-xl font-bold mb-4 shadow-md">2</div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Checkout</h3>
              <p class="text-gray-600">Select your preferred payment method - Telebirr, CBE Birr, or cash.</p>
            </div>
          </div>
          
          <div class="relative">
            <div class="absolute -left-1 top-0 h-full w-0.5 bg-gray-200 md:h-0.5 md:w-full md:-top-1 md:left-0"></div>
            <div class="relative z-10 flex flex-col items-center text-center p-6 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition">
              <div class="w-14 h-14 bg-indigo-600 rounded-full flex items-center justify-center text-white text-xl font-bold mb-4 shadow-md">3</div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Receive Delivery</h3>
              <p class="text-gray-600">We handle everything. Track your order to your doorstep.</p>
            </div>
          </div>
        </div>
        
        <div class="mt-16 bg-indigo-50 rounded-xl p-8 lg:p-12 border border-indigo-100">
          <div class="max-w-3xl mx-auto text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Need Help Ordering?</h3>
            <p class="text-gray-600 mb-6">Our team is available on WhatsApp and Telegram to assist you with any questions or custom orders.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
              <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-500 hover:bg-green-600 transition shadow-md">
                <i class="fab fa-whatsapp mr-2 text-lg"></i> WhatsApp Us
              </a>
              <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-md">
                <i class="fab fa-telegram mr-2 text-lg"></i> Telegram
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Happy Customers</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Our Customers Say</h2>
        <p class="text-lg text-gray-600">Don't just take our word for it - hear from our satisfied customers</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
          <div class="flex items-center mb-4">
            <div class="flex text-yellow-400 text-sm mr-3">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <span class="text-gray-500 text-sm">2 days ago</span>
          </div>
          <p class="text-gray-700 mb-4">"The magnetic eyelashes are amazing! Better quality than I expected and arrived so quickly. Will definitely order again!"</p>
          <div class="flex items-center">
            <img class="h-10 w-10 rounded-full mr-3" src="https://randomuser.me/api/portraits/women/32.jpg" alt="">
            <div>
              <h4 class="font-bold text-gray-900">Selam T.</h4>
              <p class="text-gray-500 text-sm">Addis Ababa</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
          <div class="flex items-center mb-4">
            <div class="flex text-yellow-400 text-sm mr-3">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <span class="text-gray-500 text-sm">1 week ago</span>
          </div>
          <p class="text-gray-700 mb-4">"I was skeptical about ordering jewelry online, but the golden bracelets are beautiful and exactly as pictured. The Telebirr payment was so convenient."</p>
          <div class="flex items-center">
            <img class="h-10 w-10 rounded-full mr-3" src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
            <div>
              <h4 class="font-bold text-gray-900">Alem G.</h4>
              <p class="text-gray-500 text-sm">Bahir Dar</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
          <div class="flex items-center mb-4">
            <div class="flex text-yellow-400 text-sm mr-3">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <span class="text-gray-500 text-sm">3 days ago</span>
          </div>
          <p class="text-gray-700 mb-4">"The humidifier works perfectly and makes my room smell amazing with the essential oils. Delivery was faster than I expected!"</p>
          <div class="flex items-center">
            <img class="h-10 w-10 rounded-full mr-3" src="https://randomuser.me/api/portraits/men/75.jpg" alt="">
            <div>
              <h4 class="font-bold text-gray-900">Michael K.</h4>
              <p class="text-gray-500 text-sm">Hawassa</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16 md:py-24 bg-gray-900 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Shop With Us?</h2>
      <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">Join thousands of satisfied customers enjoying hassle-free shopping with local payment options.</p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="view.php" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-md shadow-sm text-gray-900 bg-white hover:bg-gray-100 transition transform hover:-translate-y-1 md:py-4 md:text-lg md:px-10">
          Browse Products <i class="fas fa-chevron-right ml-2"></i>
        </a>
        <a href="#contact" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition transform hover:-translate-y-1 md:py-4 md:text-lg md:px-10">
          Contact Us <i class="fas fa-envelope ml-2"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Get in Touch</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Contact Us</h2>
            <p class="text-lg text-gray-600 mb-8">Have questions or need help with an order? Our team is available to assist you via multiple channels.</p>
            
            <div class="space-y-6">
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-indigo-100 p-3 rounded-lg text-indigo-600">
                  <i class="fas fa-phone-alt"></i>
                </div>
                <div class="ml-4">
                  <h4 class="font-bold text-gray-900">Phone Support</h4>
                  <p class="text-gray-600">+251 912 345 678</p>
                  <p class="text-sm text-gray-500">Mon-Sat, 8am-8pm</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-indigo-100 p-3 rounded-lg text-indigo-600">
                  <i class="fas fa-envelope"></i>
                </div>
                <div class="ml-4">
                  <h4 class="font-bold text-gray-900">Email</h4>
                  <p class="text-gray-600">mitikunathan@gmail.com</p>
                  <p class="text-sm text-gray-500">Response within 24 hours</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-indigo-100 p-3 rounded-lg text-indigo-600">
                  <i class="fab fa-telegram"></i>
                </div>
                <div class="ml-4">
                  <h4 class="font-bold text-gray-900">Social Media</h4>
                  <div class="flex space-x-4 mt-2">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:bg-indigo-600 hover:text-white transition">
                      <i class="fab fa-telegram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:bg-pink-600 hover:text-white transition">
                      <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:bg-blue-500 hover:text-white transition">
                      <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-700 hover:bg-red-500 hover:text-white transition">
                      <i class="fab fa-tiktok"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="bg-gray-50 p-8 md:p-10 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Send us a message</h3>
            <form class="space-y-4">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                <input type="text" id="name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
              </div>
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" id="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
              </div>
              <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" id="phone" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
              </div>
              <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                <textarea id="message" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
              </div>
              <button type="submit" class="w-full bg-indigo-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-md">
                Send Message <i class="fas fa-paper-plane ml-2"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16">
          <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-600 mb-4">Help Center</span>
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
          <p class="text-lg text-gray-600">Find answers to common questions about our products and services</p>
        </div>
        
        <div id="faq" class="space-y-4">
          <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <button class="w-full flex justify-between items-center text-left">
              <h3 class="font-bold text-gray-900">What payment methods do you accept?</h3>
              <i class="fas fa-chevron-down text-indigo-600 ml-4"></i>
            </button>
            <div class="mt-3 text-gray-600 hidden">
              <p>We accept Telebirr, CBE Birr, and cash on delivery. All payments are processed securely through local payment gateways.</p>
            </div>
          </div>
          
          <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <button class="w-full flex justify-between items-center text-left">
              <h3 class="font-bold text-gray-900">How long does delivery take?</h3>
              <i class="fas fa-chevron-down text-indigo-600 ml-4"></i>
            </button>
            <div class="mt-3 text-gray-600 hidden">
              <p>Delivery typically takes 1-2 business days in Addis Ababa and 3-5 business days to other major cities in Ethiopia.</p>
            </div>
          </div>
          
          <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <button class="w-full flex justify-between items-center text-left">
              <h3 class="font-bold text-gray-900">Can I return a product if I'm not satisfied?</h3>
              <i class="fas fa-chevron-down text-indigo-600 ml-4"></i>
            </button>
            <div class="mt-3 text-gray-600 hidden">
              <p>Yes, we offer a 14-day return policy for most products. The item must be unused and in its original packaging.</p>
            </div>
          </div>
          
          <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <button class="w-full flex justify-between items-center text-left">
              <h3 class="font-bold text-gray-900">Do you offer wholesale prices?</h3>
              <i class="fas fa-chevron-down text-indigo-600 ml-4"></i>
            </button>
            <div class="mt-3 text-gray-600 hidden">
              <p>Yes, we offer special wholesale pricing for bulk orders. Please contact our sales team via WhatsApp or Telegram for wholesale inquiries.</p>
            </div>
          </div>
        </div>
        
        <div class="text-center mt-12">
          <p class="text-gray-600 mb-4">Still have questions?</p>
          <a href="#contact" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition">
            Contact Our Support Team <i class="fas fa-headset ml-2"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-400">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid md:grid-cols-4 gap-8">
        <div>
          <a href="#" class="text-2xl font-bold text-white flex items-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-2" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
            </svg>
            ET commerce
          </a>
          <p class="mb-4">Your trusted import service in Ethiopia bringing quality products from China.</p>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-telegram"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-tiktok"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h4 class="text-white font-bold text-lg mb-4">Quick Links</h4>
          <ul class="space-y-2">
            <li><a href="#" class="hover:text-white transition">Home</a></li>
            <li><a href="#products" class="hover:text-white transition">Products</a></li>
            <li><a href="#services" class="hover:text-white transition">Services</a></li>
            <li><a href="#order" class="hover:text-white transition">How to Order</a></li>
            <li><a href="#contact" class="hover:text-white transition">Contact</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-white font-bold text-lg mb-4">Customer Service</h4>
          <ul class="space-y-2">
            <li><a href="#" class="hover:text-white transition">FAQs</a></li>
            <li><a href="#" class="hover:text-white transition">Shipping Policy</a></li>
            <li><a href="#" class="hover:text-white transition">Returns & Refunds</a></li>
            <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
            <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-white font-bold text-lg mb-4">Newsletter</h4>
          <p class="mb-4">Subscribe to get updates on new products and special offers.</p>
          <form class="flex">
            <input type="email" placeholder="Your email" class="px-4 py-2 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-gray-900 w-full">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg hover:bg-indigo-700 transition">
              <i class="fas fa-paper-plane"></i>
            </button>
          </form>
          <div class="mt-4 flex flex-wrap gap-2">
            <img src="assets/images/telebirr.png" alt="Telebirr" class="h-8">
            <img src="assets/images/cbe_birr_light.png" alt="CBE Birr" class="h-8">
            <img src="assets/images/cod.png" alt="Cash on Delivery" class="h-8">
          </div>
        </div>
      </div>
      
      <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
        <p>&copy; 2025 ET Commerce. All rights reserved.</p>
        <div class="flex space-x-6 mt-4 md:mt-0">
          <a href="#" class="text-gray-400 hover:text-white transition text-sm">Privacy Policy</a>
          <a href="#" class="text-gray-400 hover:text-white transition text-sm">Terms of Service</a>
          <a href="#" class="text-gray-400 hover:text-white transition text-sm">Shipping Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <button id="back-to-top" class="fixed bottom-8 right-8 bg-indigo-600 text-white p-3 rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-indigo-700">
    <i class="fas fa-arrow-up"></i>
  </button>

  <script>
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    mobileMenuButton.addEventListener('click', () => {
      mobileMenu.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
    
    mobileMenuClose.addEventListener('click', () => {
      mobileMenu.classList.remove('active');
      document.body.style.overflow = '';
    });
    
    // Close mobile menu when clicking on a link
    document.querySelectorAll('.mobile-menu a').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
      });
    });
    
    // Back to top button
    const backToTopButton = document.getElementById('back-to-top');
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTopButton.classList.remove('opacity-0', 'invisible');
        backToTopButton.classList.add('opacity-100', 'visible');
      } else {
        backToTopButton.classList.remove('opacity-100', 'visible');
        backToTopButton.classList.add('opacity-0', 'invisible');
      }
    });
    
    backToTopButton.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // FAQ accordion
    document.querySelectorAll('#faq button').forEach(button => {
      button.addEventListener('click', () => {
        const content = button.nextElementSibling;
        const icon = button.querySelector('i');
        
        content.classList.toggle('hidden');
        icon.classList.toggle('fa-chevron-down');
        icon.classList.toggle('fa-chevron-up');
      });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          targetElement.scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
</body>
</html>