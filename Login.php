<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = $_POST['identifier']; 
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR mobile = ?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
<style>
body {
  background-color: #111827;
  color: #FFFFFF;
}
form {
  background-color: #1D3557;
  color: #FFFFFF;
  border: 1px solid rgba(255,255,255,0.08);
}
input,
textarea,
select {
  border: 1px solid #F5F5F7;
  background-color: #FFFFFF;
  color: #111827;
}
input:focus,
textarea:focus,
select:focus {
  border-color: #007AFF;
  outline: none;
  box-shadow: 0 0 0 2px rgba(0, 122, 255, 0.16);
}
button {
  background-color: #007AFF;
  color: #FFFFFF;
}
button:hover {
  background-color: #0066E6;
}
body.light-mode {
  background-color: #FFFFFF;
  color: #111827;
}
body.light-mode form {
  background-color: #F5F5F7;
  color: #111827;
  border-color: #E5E7EB;
}
a {
  color: #007AFF;
}
a:hover {
  color: #0066E6;
}
</style>
</head>
<body class="bg-black text-white flex justify-center items-center h-screen">
<form action="" method="POST" class="bg-gray-900 p-8 rounded-lg w-96">
  <h2 class="text-2xl font-bold mb-6">Login</h2>

  <?php if (!empty($error)): ?>
    <p class="text-red-500 mb-4"><?php echo $error; ?></p>
  <?php endif; ?>

  <input type="text" name="identifier" placeholder="Username or Mobile" required class="w-full mb-4 p-2 text-black rounded">
  <input type="password" name="password" placeholder="Password" required class="w-full mb-4 p-2 text-black rounded">

  <button type="submit" class="w-full bg-blue-600 py-2 rounded hover:bg-blue-700">Login</button>

  <p class="mt-4 text-gray-400 text-center">
    Don't have an account?
    <a href="Signup.php" class="text-blue-400 hover:underline">Sign Up</a>
  </p>
</form>
</body>
</html>
