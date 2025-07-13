<?php
include 'includes/header.php';
?>

<main class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
  <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl text-center max-w-md w-full transform transition-all duration-300 hover:scale-[1.02]">
    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
      <svg class="h-12 w-12 text-green-600 animate-check" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
      </svg>
    </div>
    
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Order Confirmed!</h1>
    
    <p class="text-gray-600 text-lg mb-8">
      Thank you for your purchase! We've received your order #<?php echo rand(1000, 9999); ?> and will contact you shortly to arrange delivery.
    </p>
    
    <div class="space-y-4">
      <a href="my_orders.php" class="w-full flex items-center justify-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        View Your Orders
      </a>
      
      <a href="view.php" class="w-full flex items-center justify-center px-6 py-3 border border-gray-300 rounded-md shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Continue Shopping
      </a>
    </div>
    
    <div class="mt-8 pt-6 border-t border-gray-200">
      <p class="text-sm text-gray-500">
        Need help? <a href="contact.php" class="font-medium text-indigo-600 hover:text-indigo-500">Contact our support</a>
      </p>
    </div>
  </div>
</main>

<style>
  .animate-check {
    animation: checkmark 0.5s cubic-bezier(0.42, 0, 0.58, 1.5) both;
  }
  
  @keyframes checkmark {
    0% {
      transform: scale(0);
      opacity: 0;
    }
    80% {
      transform: scale(1.2);
    }
    100% {
      transform: scale(1);
      opacity: 1;
    }
  }
</style>

<?php include 'includes/footer.php'; ?>