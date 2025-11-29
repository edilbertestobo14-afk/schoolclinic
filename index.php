<?php
session_start();
include("db_connect.php");

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Query the database
  $sql = "SELECT * FROM login WHERE UserName = '$username' AND Password = '$password'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $_SESSION['username'] = $username;
   echo "<script>window.location.href='dashboard.php';</script>";

  } else {
    echo "<script>alert('Invalid username or password!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SchoolClinicPro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center bg-green-50">
  <div class="bg-white p-8 rounded-xl shadow-md w-96">
    <h1 class="text-2xl font-bold text-center text-green-700 mb-6">SchoolClinicPro</h1>

    <form method="POST" class="space-y-4">
      <!-- Username -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" name="username" required
          class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
      </div>

      <!-- Password -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" required
          class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
      </div>

      <!-- Login Button -->
      <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
        Login
      </button>
    </form>
  </div>
</body>
</html>
