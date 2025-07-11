<?php
session_start();
include 'includes/config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $phone    = $_POST['phone'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, password) VALUES (?, ?, ?, ?)");
  if ($stmt) {
    $stmt->bind_param("ssss", $name, $email, $phone, $password);
    $stmt->execute();
    $message = "✅ Registration successful. Please login.";
  } else {
    $message = "❌ Error creating account.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <form action="" method="POST" class="space-y-4 bg-white p-8 rounded-lg shadow w-96">
    <h1 class="text-3xl font-bold mb-4">📝 Create Account</h1>

    <?php if ($message) echo "<p class='text-green-600'>$message</p>"; ?>

    <input type="text" name="name" placeholder="Full Name" required class="w-full p-3 border rounded">
    <input type="email" name="email" placeholder="Email" required class="w-full p-3 border rounded">
    <input type="text" name="phone" placeholder="Phone" required class="w-full p-3 border rounded">
    <input type="password" name="password" placeholder="Password" required class="w-full p-3 border rounded">

    <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded hover:bg-blue-700">Register</button>

    <p class="text-sm text-gray-600">Already have an account? <a href="login.php" class="text-blue-600">Login here</a></p>
  </form>
</body>
</html>
