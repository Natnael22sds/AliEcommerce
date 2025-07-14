<?php
session_start();
include 'includes/config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email    = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $customer = $result->fetch_assoc();
    if (password_verify($password, $customer['password'])) {
      $_SESSION['customer_logged_in'] = true;
      $_SESSION['customer_name'] = $customer['name'];
      $_SESSION['customer_id']   = $customer['id'];
      header("Location: view.php");
      exit;
    } else {
      $error = "Invalid email or password";
    }
  } else {
    $error = "Invalid email or password";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Your Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    .auth-card {
      backdrop-filter: blur(16px);
      background: rgba(255, 255, 255, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .input-field:focus {
      box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-4">
  <div class="w-full max-w-md">
    <div class="auth-card rounded-xl shadow-lg overflow-hidden">
      <!-- Header -->
      <div class="px-8 py-10 text-center bg-white">
        <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-user text-indigo-600 text-xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Welcome back</h1>
        <p class="mt-1 text-gray-500">Sign in to your account</p>
      </div>

      <!-- Error message -->
      <?php if ($error): ?>
      <div class="bg-red-50 px-6 py-3 mx-6 mt-2 rounded-lg flex items-center">
        <svg class="h-5 w-5 text-red-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        <span class="text-sm text-red-700"><?php echo $error; ?></span>
      </div>
      <?php endif; ?>

      <!-- Login form -->
      <form action="" method="POST" class="px-8 py-6">
        <div class="space-y-5">
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400"></i>
              </div>
              <input 
                type="email" 
                id="email" 
                name="email" 
                required 
                placeholder="your@email.com"
                class="input-field block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:border-indigo-500 transition-colors duration-200"
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
              >
            </div>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
              </div>
              <input 
                type="password" 
                id="password" 
                name="password" 
                required 
                placeholder="••••••••"
                class="input-field block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:border-indigo-500 transition-colors duration-200"
              >
              <button type="button" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600" onclick="togglePassword()">
                <i class="far fa-eye-slash" id="toggleIcon"></i>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
              <label for="remember-me" class="ml-2 block text-sm text-gray-600">Remember me</label>
            </div>
            <a href="forgot_password.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Forgot password?</a>
          </div>

          <button type="submit" class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
            Sign in
          </button>
        </div>
      </form>

      <!-- Footer -->
      <div class="px-8 py-5 text-center border-t border-gray-100">
        <p class="text-sm text-gray-600">
          Don't have an account? 
          <a href="register.php" class="font-medium text-indigo-600 hover:text-indigo-500">Sign up</a>
        </p>
      </div>
    </div>

    <div class="mt-6 text-center">
      <a href="index.php" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
        <i class="fas fa-chevron-left mr-1 text-xs"></i>
        Back to home
      </a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const password = document.getElementById('password');
      const icon = document.getElementById('toggleIcon');
      if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      } else {
        password.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      }
    }
  </script>
</body>
</html>