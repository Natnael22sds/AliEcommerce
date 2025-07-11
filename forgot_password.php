<?php
session_start();
include 'includes/config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $phone        = $_POST['phone'];
  $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("SELECT * FROM customers WHERE phone = ?");
  $stmt->bind_param("s", $phone);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $update = $conn->prepare("UPDATE customers SET password = ? WHERE phone = ?");
    $update->bind_param("ss", $new_password, $phone);
    $update->execute();
    $message = "✅ Password updated! You can now login.";
  } else {
    $message = "❌ No account found with this phone.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<form action="" method="POST" class="space-y-4 bg-white p-8 rounded-lg shadow w-96">
  <h1 class="text-2xl font-bold mb-4">🔒 Reset Password</h1>

  <?php if ($message) echo "<p class='text-green-600'>$message</p>"; ?>

  <input type="text" name="phone" placeholder="Your Phone Number" required class="w-full p-3 border rounded">
  <input type="password" name="new_password" placeholder="New Password" required class="w-full p-3 border rounded">
  <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded hover:bg-blue-700">Reset Password</button>

  <a href="login.php" class="block text-center text-blue-600 mt-2">← Back to Login</a>
</form>

</body>
</html>
