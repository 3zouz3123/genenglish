<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $mobile = $_POST['mobile'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (first_name,last_name,mobile,username,email,password) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $first_name,$last_name,$mobile,$username,$email,$hashed);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
<style>
/* الوضع الداكن الافتراضي */
body {
  background-color: #000;
  color: white;
  transition: background-color 0.5s, color 0.5s;
}

/* الوضع الفاتح */
body.light-mode {
  background-color: #fff;
  color: #000;
}

/* البطاقات والكروسات تتأثر */
body.light-mode .bg-gray-900 {
  background-color: #ddd !important;
  color: #000;
}

/* خلي bg-black زي الأبيض */
body.light-mode .bg-black {
  background-color: #fff !important;
  color: #000 !important;
}
</style>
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
  <h2 class="text-2xl font-bold mb-6">Create Account</h2>

  <?php if (!empty($error)): ?>
    <p class="text-red-500 mb-4"><?php echo $error; ?></p>
  <?php endif; ?>

  <input type="text" name="first_name" placeholder="First Name" required class="w-full mb-4 p-2 text-black rounded">
  <input type="text" name="last_name" placeholder="Last Name" required class="w-full mb-4 p-2 text-black rounded">
  <input type="text" name="mobile" placeholder="Mobile Number" required class="w-full mb-4 p-2 text-black rounded">
  <input type="text" name="username" placeholder="Username" required class="w-full mb-4 p-2 text-black rounded">
  <input type="email" name="email" placeholder="Email" required class="w-full mb-4 p-2 text-black rounded">
  <input type="password" name="password" placeholder="Password" required class="w-full mb-4 p-2 text-black rounded">
  <input type="password" name="confirm_password" placeholder="Confirm Password" required class="w-full mb-4 p-2 text-black rounded">

  <button type="submit" class="w-full bg-blue-600 py-2 rounded hover:bg-blue-700">Sign Up</button>

  <p class="mt-4 text-gray-400 text-center">
    Already have an account?
    <a href="Login.php" class="text-blue-400 hover:underline">Login</a>
  </p>
</form>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'light') {
    document.body.classList.add('light-mode');
  }
});
</script>
</body>
</html>
