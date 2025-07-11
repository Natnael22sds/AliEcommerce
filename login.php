<?php
session_start();
include 'includes/config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email    = $_POST['email'];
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
      header("Location: index.php");
      exit;
    } else {
      $error = "❌ Invalid password.";
    }
  } else {
    $error = "❌ No account found.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Customer Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <form action="" method="POST" class="space-y-4 bg-white p-8 rounded-lg shadow w-96">
    <h1 class="text-3xl font-bold mb-4">🔐 Login</h1>

    <?php if ($error) echo "<p class='text-red-500'>$error</p>"; ?>

    <input type="email" name="email" placeholder="Email" required class="w-full p-3 border rounded">
    <input type="password" name="password" placeholder="Password" required class="w-full p-3 border rounded">

    <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded hover:bg-blue-700">Login</button>

    <p class="text-sm text-gray-600">Don't have an account? <a href="register.php" class="text-blue-600">Register now</a></p>
    <p class="text-sm text-gray-600 mt-2">
      Forgot password? <a href="forgot_password.php" class="text-blue-600">Reset here</a>
    </p>
  </form>
</body>
</html>
