<?php
session_start();
include '../includes/config.php';

if (isset($_SESSION['admin_logged_in'])) {
  header("Location: dashboard.php");
  exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = hash('sha256', $_POST['password']);

  $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username=? AND password=?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "❌ Invalid credentials.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <form action="" method="POST" class="space-y-4 bg-white p-8 rounded-lg shadow w-96">
    <h1 class="text-3xl font-bold mb-4">🔐 Admin Login</h1>

    <?php if ($error) echo "<p class='text-red-500'>$error</p>"; ?>

    <input type="text" name="username" placeholder="Username" required class="w-full p-3 border rounded">
    <input type="password" name="password" placeholder="Password" required class="w-full p-3 border rounded">
    <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded hover:bg-blue-700">Login</button>
  </form>
</body>
</html>
